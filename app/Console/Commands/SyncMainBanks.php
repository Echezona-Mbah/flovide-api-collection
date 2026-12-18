<?php

namespace App\Console\Commands;

use App\Models\Bank;
use App\Models\MainBank;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncMainBanks extends Command
{
    protected $signature = 'banks:sync-mainbanks {--currency= : only synchronize banks for this currency} {--provider= : only synchronize banks that have a row for this provider} {--dry-run}';

    protected $description = 'Create the main bank registry and Flovide codes from all provider bank lists';

    public function handle(): int
    {
        $currency = strtoupper((string) $this->option('currency'));
        $provider = strtolower((string) $this->option('provider'));

        $banks = Bank::query()
            ->whereNotNull('currency')
            ->where('currency', '!=', '')
            ->when($currency !== '', fn ($query) => $query->where('currency', $currency))
            ->orderBy('id')
            ->get();

        if ($banks->isEmpty()) {
            $message = $currency === ''
                ? 'No provider banks with a currency were found.'
                : "No provider banks found for {$currency}.";
            $this->error($message);

            return self::FAILURE;
        }

        $mainBanks = MainBank::all()->keyBy(fn (MainBank $bank) => $this->identityKey(
            $bank->currency,
            $bank->country_iso,
            $bank->type,
            $bank->normalized_name
        ));

        $groups = $banks->groupBy(fn (Bank $bank) => $this->identityKey(
            (string) $bank->currency,
            (string) $bank->country_iso,
            (string) ($bank->type ?: 'bank'),
            $this->normalizeName((string) $bank->name)
        ));

        $codeOwners = [];
        foreach ($groups as $identity => $group) {
            $mainBank = $mainBanks->get($identity);
            $preferredCode = $this->preferredCode($group, $mainBank);

            if ($preferredCode !== null) {
                $codeOwners[strtoupper((string) $group->first()->currency).'|'.$preferredCode][$identity] = true;
            }
        }

        $usedCodes = Bank::whereNotNull('flovide_code')
            ->pluck('flovide_code')
            ->merge(MainBank::whereNotNull('flovide_code')->pluck('flovide_code'))
            ->map(fn ($code) => (string) $code)
            ->unique()
            ->values()
            ->all();

        $numericCodes = array_filter($usedCodes, fn (string $code) => ctype_digit($code));
        $nextNumber = $numericCodes ? max(array_map('intval', $numericCodes)) + 1 : 1;
        $updates = [];
        $conflicts = [];

        foreach ($groups as $identity => $group) {
            if ($provider !== '' && ! $group->contains(
                fn (Bank $bank) => strtolower((string) $bank->provider) === $provider
            )) {
                continue;
            }

            $mainBank = $mainBanks->get($identity);
            $existingCode = $this->preferredCode($group, $mainBank);
            if ($existingCode !== null) {
                $codeOwnerCount = count(
                    $codeOwners[strtoupper((string) $group->first()->currency).'|'.$existingCode] ?? []
                );
                $codeIsUsedByAnotherMainBank = MainBank::where('currency', strtoupper((string) $group->first()->currency))
                    ->where('flovide_code', $existingCode)
                    ->when($mainBank, fn ($query) => $query->where('id', '!=', $mainBank->id))
                    ->exists();

                if ($codeOwnerCount > 1 && (! $mainBank || $codeIsUsedByAnotherMainBank)) {
                    $conflicts[] = [
                        $group->first()->currency,
                        $group->first()->name,
                        $existingCode,
                    ];

                    $existingCode = null;
                }
            }

            if ($existingCode !== null) {
                $code = $existingCode;
            } else {
                do {
                    $code = str_pad((string) $nextNumber++, 3, '0', STR_PAD_LEFT);
                } while (in_array($code, $usedCodes, true));

                $usedCodes[] = $code;
            }

            $updates[] = [
                'identity' => $identity,
                'main_bank' => $mainBank,
                'banks' => $group,
                'code' => $code,
                'name' => $group->first()->name,
                'country_iso' => strtoupper((string) $group->first()->country_iso),
                'currency' => strtoupper((string) $group->first()->currency),
                'type' => strtolower((string) ($group->first()->type ?: 'bank')),
                'normalized_name' => $this->normalizeName((string) $group->first()->name),
            ];
        }

        $this->table(
            ['Currency', 'Flovide code', 'Bank', 'Provider rows'],
            array_map(fn (array $update) => [
                $update['currency'],
                $update['code'],
                $update['name'],
                $update['banks']->count(),
            ], $updates)
        );

        if ($conflicts) {
            $this->warn('Duplicate Flovide codes across different banks were resolved by assigning a fresh code to one bank.');
            $this->table(['Currency', 'Bank', 'Previous shared code'], $conflicts);
        }

        if ($this->option('dry-run')) {
            $this->info(count($updates).' main bank records would be synchronized. No database changes made.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($updates): void {
            foreach ($updates as $update) {
                if (! $update['main_bank']) {
                    MainBank::create([
                        'name' => $update['name'],
                        'country_iso' => $update['country_iso'],
                        'currency' => $update['currency'],
                        'type' => $update['type'],
                        'normalized_name' => $update['normalized_name'],
                        'flovide_code' => $update['code'],
                    ]);
                }

                $update['banks']
                    ->filter(fn (Bank $bank) => (string) $bank->flovide_code !== $update['code'])
                    ->each(fn (Bank $bank) => Bank::whereKey($bank->getKey())
                        ->update(['flovide_code' => $update['code']]));
            }
        });

        $this->info(count($updates).' main bank records synchronized.');

        return self::SUCCESS;
    }

    private function identityKey(string $currency, string $countryIso, string $type, string $normalizedName): string
    {
        return implode('|', [
            strtoupper($currency),
            strtoupper($countryIso),
            strtolower($type ?: 'bank'),
            $normalizedName,
        ]);
    }

    private function normalizeName(string $name): string
    {
        $name = strtolower(str_replace('&', 'and', trim($name)));
        $name = preg_replace('/\b(plc|limited|ltd)\b/', ' ', $name);

        return preg_replace('/[^a-z0-9]+/', '', $name);
    }

    private function preferredCode($group, ?MainBank $mainBank): ?string
    {
        if ($mainBank && filled($mainBank->flovide_code)) {
            return (string) $mainBank->flovide_code;
        }

        $code = $group->sortBy('id')
            ->pluck('flovide_code')
            ->first(fn ($code) => filled($code));

        return $code === null ? null : (string) $code;
    }
}
