<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Beneficia;
use App\Models\Currency;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBeneficiaryController extends Controller
{
    public function storeBusiness(Request $request, string $id): RedirectResponse
    {
        return $this->storeForAccount($request, User::findOrFail($id), 'business');
    }

    public function storePersonal(Request $request, string $id): RedirectResponse
    {
        return $this->storeForAccount($request, Personal::findOrFail($id), 'personal');
    }

    private function storeForAccount(Request $request, User|Personal $account, string $accountType): RedirectResponse
    {
        $request->merge([
            'country' => strtoupper(trim((string) $request->input('country'))),
            'currency' => strtoupper(trim((string) $request->input('currency'))),
        ]);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['individual', 'corporate'])],
            'account_name' => ['required', 'string', 'max:200'],
            'account_number' => ['required', 'string', 'max:100'],
            'bank' => ['required', 'string', 'max:150'],
            'country' => ['required', 'string', 'min:2', 'max:3'],
            'currency' => [
                'required',
                'string',
                Rule::exists('currencies', 'code')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'transfer_method' => ['required', Rule::in(['bank', 'mobile'])],
            'first_names' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'bank_code' => ['nullable', 'string', 'max:40'],
            'sort_code' => ['nullable', 'string', 'max:40'],
            'swift_bic' => ['nullable', 'string', 'max:20'],
            'alias' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'default_reference' => ['nullable', 'string', 'max:255'],
            'unverified_acknowledged' => ['accepted'],
        ]);

        $beneficiary = DB::transaction(function () use ($validated, $account, $accountType, $request) {
            $beneficiary = Beneficia::create([
                'user_id' => $accountType === 'business' ? $account->id : null,
                'personal_id' => $accountType === 'personal' ? $account->id : null,
                'bank' => $validated['bank'],
                'account_number' => $validated['account_number'],
                'account_name' => $validated['account_name'],
                'beneficiary_name' => $validated['account_name'],
                'first_names' => $validated['first_names'] ?? null,
                'last_name' => $validated['last_name'] ?? null,
                'type' => $validated['type'],
                'country' => $validated['country'],
                'currency' => $validated['currency'],
                'transfer_method' => $validated['transfer_method'],
                'bank_code' => $validated['bank_code'] ?? null,
                'sort_code' => $validated['sort_code'] ?? null,
                'swift_bic' => $validated['swift_bic'] ?? null,
                'alias' => $validated['alias'] ?? $validated['account_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'default_reference' => $validated['default_reference'] ?? null,
                'recipient_id' => (string) Str::uuid(),
                'account_id' => (string) Str::uuid(),
                'unique_reference' => strtoupper(Str::random(7)),
                'customer_reference' => strtoupper(Str::random(7)),
                'mode' => 'live',
                'provider' => 'manual',
            ]);

            $admin = Auth::guard('admin')->user();
            if ($admin) {
                AdminActivityLog::create([
                    'admin_id' => $admin->id,
                    'activity' => "Added manual, unverified beneficiary {$beneficiary->id} for {$accountType} account #{$account->id}",
                    'ip_address' => $request->ip() ?? 'unknown',
                    'device' => $request->userAgent() ?? 'Unknown device',
                ]);
            }

            return $beneficiary;
        });

        return back()->with('success', 'Manual beneficiary added. Account ownership has not been validated.');
    }
}
