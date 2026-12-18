<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Models\Currency;
use App\Models\PromoCode;
use App\Models\PromoCodeRedemption;
use App\Models\TransactionHistory;
use App\Models\User;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PromoCodeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $allowedPerPage = [25, 50, 100, 250, 500];
        $perPage = (int) $request->input('per_page', 25);

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 25;
        }

        $query = PromoCode::query();

        if ($search) {
            $query->where('code', 'like', "%{$search}%");
        }

        $promoCodes = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $promoCodes->getCollection()->transform(function ($promo) {
            $promo->owner = $promo->ownerModel();
            $promo->redemption_count = PromoCodeRedemption::where('promo_code_id', $promo->id)->count();
            $promo->total_rewarded   = PromoCodeRedemption::where('promo_code_id', $promo->id)
                ->where('status', 'approved')
                ->sum('reward_amount');
            return $promo;
        });

        $pendingRedemptions = PromoCodeRedemption::with(['promoCode', 'transaction', 'rewardBalance'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(25, ['*'], 'rewards_page')
            ->withQueryString();

        $pendingRedemptions->getCollection()->transform(function ($redemption) {
            $redemption->owner = $redemption->promoCode?->ownerModel();
            $redemption->redeemer = $redemption->redeemerModel();
            return $redemption;
        });

        $currencies = Currency::where('is_active', true)->orderBy('code')->get(['code', 'name']);

        return view('admin.promocodes', compact(
            'promoCodes',
            'search',
            'perPage',
            'allowedPerPage',
            'pendingRedemptions',
            'currencies'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_type'   => 'required|in:business,personal',
            'owner_email'  => 'required|email',
            'reward_type'  => 'required|in:percent,fixed',
            'reward_value' => 'required|numeric|min:0.01',
            'minimum_spend_amount' => 'required|numeric|min:0.01',
            'minimum_spend_currency' => 'required|string|exists:currencies,code',
            'reward_balance_id' => 'required|string|exists:balances,id',
        ]);

        if ($validated['reward_type'] === 'percent' && $validated['reward_value'] > 100) {
            return back()->withErrors(['reward_value' => 'Percentage reward cannot exceed 100.']);
        }

        $ownerModel = $this->findOwner($validated['owner_type'], $validated['owner_email']);

        if (!$ownerModel) {
            return back()->withErrors(['owner_email' => 'No matching ' . $validated['owner_type'] . ' account found with that email.'])->withInput();
        }

        if (!$this->ownerHasRewardWallet($validated['owner_type'], $ownerModel->id, $validated['reward_balance_id'])) {
            return back()->withErrors(['reward_balance_id' => 'Select an unlocked live wallet that belongs to this account.'])->withInput();
        }

        do {
            $code = strtoupper(Str::random(8));
        } while (PromoCode::where('code', $code)->exists());

        $promo = PromoCode::create([
            'code'                => $code,
            'owner_type'          => $request->owner_type,
            'owner_id'            => $ownerModel->id,
            'reward_type'         => $validated['reward_type'],
            'reward_value'        => $validated['reward_value'],
            'minimum_spend_amount' => $validated['minimum_spend_amount'],
            'minimum_spend_currency' => strtoupper($validated['minimum_spend_currency']),
            'reward_balance_id'   => $validated['reward_balance_id'],
            'status'              => 'active',
            'created_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success', "Promo code {$code} generated for {$ownerModel->email}.");
    }

    public function storeCustom(Request $request)
    {
        $validated = $request->validate([
            'promo_code'   => 'required|string|min:3|max:32|regex:/^[A-Z0-9_\-]+$/|unique:promo_codes,code',
            'owner_type'   => 'required|in:business,personal',
            'owner_email'  => 'required|email',
            'reward_type'  => 'required|in:percent,fixed',
            'reward_value' => 'required|numeric|min:0.01',
            'minimum_spend_amount' => 'required|numeric|min:0.01',
            'minimum_spend_currency' => 'required|string|exists:currencies,code',
            'reward_balance_id' => 'required|string|exists:balances,id',
            'status'       => 'required|in:active,inactive',
        ], [
            'promo_code.unique' => 'That promo code already exists. Please choose a different one.',
            'promo_code.regex'  => 'The promo code may only contain uppercase letters, numbers, hyphens, and underscores.',
        ]);

        if ($validated['reward_type'] === 'percent' && $validated['reward_value'] > 100) {
            return back()->withErrors(['reward_value' => 'Percentage reward cannot exceed 100.'])->withInput();
        }

        $ownerModel = $this->findOwner($validated['owner_type'], $validated['owner_email']);

        if (!$ownerModel) {
            return back()
                ->withErrors(['owner_email' => 'No matching ' . $validated['owner_type'] . ' account found with that email.'])
                ->withInput();
        }

        if (!$this->ownerHasRewardWallet($validated['owner_type'], $ownerModel->id, $validated['reward_balance_id'])) {
            return back()->withErrors(['reward_balance_id' => 'Select an unlocked live wallet that belongs to this account.'])->withInput();
        }

        $code = strtoupper(trim($validated['promo_code']));

        PromoCode::create([
            'code' => $code,
            'owner_type' => $validated['owner_type'],
            'owner_id' => $ownerModel->id,
            'reward_type' => $validated['reward_type'],
            'reward_value' => $validated['reward_value'],
            'minimum_spend_amount' => $validated['minimum_spend_amount'],
            'minimum_spend_currency' => strtoupper($validated['minimum_spend_currency']),
            'reward_balance_id' => $validated['reward_balance_id'],
            'status' => $validated['status'],
            'created_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success', "Custom promo code {$code} created for {$ownerModel->email}.");
    }

    public function storePublic(Request $request)
    {
        $validated = $request->validate([
            'promo_code' => 'required|string|min:3|max:32|regex:/^[A-Z0-9_\-]+$/|unique:promo_codes,code',
            'reward_type' => 'required|in:percent,fixed',
            'reward_value' => 'required|numeric|min:0.01',
            'minimum_spend_amount' => 'required|numeric|min:0.01',
            'minimum_spend_currency' => 'required|string|exists:currencies,code',
            'reward_currency' => 'required|string|exists:currencies,code',
            'status' => 'required|in:active,inactive',
        ], [
            'promo_code.unique' => 'That promo code already exists. Please choose a different one.',
            'promo_code.regex' => 'The promo code may only contain uppercase letters, numbers, hyphens, and underscores.',
        ]);

        if ($validated['reward_type'] === 'percent' && $validated['reward_value'] > 100) {
            return back()->withErrors(['reward_value' => 'Percentage reward cannot exceed 100.'])->withInput();
        }

        PromoCode::create([
            'code' => strtoupper(trim($validated['promo_code'])),
            'owner_type' => null,
            'owner_id' => null,
            'is_public' => true,
            'reward_type' => $validated['reward_type'],
            'reward_value' => $validated['reward_value'],
            'minimum_spend_amount' => $validated['minimum_spend_amount'],
            'minimum_spend_currency' => strtoupper($validated['minimum_spend_currency']),
            'reward_balance_id' => null,
            'reward_currency' => strtoupper($validated['reward_currency']),
            'status' => $validated['status'],
            'created_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success', 'Public promo code created. Anyone can use it and the transfer fee will be waived.');
    }

    public function update(Request $request, $id)
    {
        $promo = PromoCode::findOrFail($id);

        $validated = $request->validate([
            'code_type' => 'required|in:public,owner',
            'promo_code' => [
                'required',
                'string',
                'min:3',
                'max:32',
                'regex:/^[A-Z0-9_\-]+$/',
                Rule::unique('promo_codes', 'code')->ignore($promo->id),
            ],
            'owner_type' => 'required_if:code_type,owner|in:business,personal',
            'owner_email' => 'required_if:code_type,owner|email',
            'reward_type' => 'required|in:percent,fixed',
            'reward_value' => 'required|numeric|min:0.01',
            'minimum_spend_amount' => 'required|numeric|min:0.01',
            'minimum_spend_currency' => 'required|string|exists:currencies,code',
            'reward_currency' => 'required_if:code_type,public|string|exists:currencies,code',
            'reward_balance_id' => 'required_if:code_type,owner|string|exists:balances,id',
            'status' => 'required|in:active,inactive',
        ], [
            'promo_code.unique' => 'That promo code already exists. Please choose a different one.',
            'promo_code.regex' => 'The promo code may only contain uppercase letters, numbers, hyphens, and underscores.',
        ]);

        if ($validated['reward_type'] === 'percent' && $validated['reward_value'] > 100) {
            return back()->withErrors(['reward_value' => 'Percentage reward cannot exceed 100.'])->withInput();
        }

        $isPublic = $validated['code_type'] === 'public';
        $ownerModel = null;

        if (!$isPublic) {
            $ownerModel = $this->findOwner($validated['owner_type'], $validated['owner_email']);

            if (!$ownerModel) {
                return back()
                    ->withErrors(['owner_email' => 'No matching ' . $validated['owner_type'] . ' account found with that email.'])
                    ->withInput();
            }

            if (!$this->ownerHasRewardWallet($validated['owner_type'], $ownerModel->id, $validated['reward_balance_id'])) {
                return back()
                    ->withErrors(['reward_balance_id' => 'Select an unlocked live wallet that belongs to this account.'])
                    ->withInput();
            }
        }

        $promo->update([
            'code' => strtoupper(trim($validated['promo_code'])),
            'owner_type' => $isPublic ? null : $validated['owner_type'],
            'owner_id' => $isPublic ? null : $ownerModel->id,
            'is_public' => $isPublic,
            'reward_type' => $validated['reward_type'],
            'reward_value' => $validated['reward_value'],
            'minimum_spend_amount' => $validated['minimum_spend_amount'],
            'minimum_spend_currency' => strtoupper($validated['minimum_spend_currency']),
            'reward_balance_id' => $isPublic ? null : $validated['reward_balance_id'],
            'reward_currency' => $isPublic ? strtoupper($validated['reward_currency']) : null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Promo code {$promo->code} updated successfully.");
    }

    public function toggleStatus($id)
    {
        $promo = PromoCode::findOrFail($id);
        $promo->status = $promo->status === 'active' ? 'inactive' : 'active';
        $promo->save();

        return back()->with('success', 'Promo code status updated.');
    }

    public function destroy($id)
    {
        $promo = PromoCode::findOrFail($id);
        if ($promo->redemptions()->exists()) {
            return back()->with('error', 'This promo code has redemption history and cannot be deleted. Deactivate it instead.');
        }

        $promo->delete();
        return back()->with('success', 'Promo code deleted.');
    }

    public function generateForOwner(Request $request, string $ownerType, $ownerId)
    {
        abort_unless(in_array($ownerType, ['business', 'personal'], true), 404);

        $validated = $request->validate([
            'reward_type'  => 'required|in:percent,fixed',
            'reward_value' => 'required|numeric|min:0.01',
            'minimum_spend_amount' => 'required|numeric|min:0.01',
            'minimum_spend_currency' => 'required|string|exists:currencies,code',
            'reward_balance_id' => 'required|string|exists:balances,id',
        ]);

        if ($validated['reward_type'] === 'percent' && $validated['reward_value'] > 100) {
            return back()->withErrors(['reward_value' => 'Percentage reward cannot exceed 100.']);
        }

        $ownerModel = $ownerType === 'business'
            ? User::find($ownerId)
            : Personal::find($ownerId);

        if (!$ownerModel) {
            return back()->with('error', 'Owner account not found.');
        }

        if (!$this->ownerHasRewardWallet($ownerType, $ownerModel->id, $validated['reward_balance_id'])) {
            return back()->withErrors(['reward_balance_id' => 'Select an unlocked live wallet that belongs to this account.'])->withInput();
        }

        do {
            $code = strtoupper(Str::random(8));
        } while (PromoCode::where('code', $code)->exists());

        PromoCode::create([
            'code'                => $code,
            'owner_type'          => $ownerType,
            'owner_id'            => $ownerModel->id,
            'reward_type'         => $validated['reward_type'],
            'reward_value'        => $validated['reward_value'],
            'minimum_spend_amount' => $validated['minimum_spend_amount'],
            'minimum_spend_currency' => strtoupper($validated['minimum_spend_currency']),
            'reward_balance_id'   => $validated['reward_balance_id'],
            'status'              => 'active',
            'created_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success', "Promo code {$code} generated successfully.");
    }

    public function walletOptions(Request $request)
    {
        $validated = $request->validate([
            'owner_type' => 'required|in:business,personal',
            'owner_email' => 'required|email',
        ]);

        $owner = $this->findOwner($validated['owner_type'], $validated['owner_email']);
        if (!$owner) {
            return response()->json(['wallets' => []]);
        }

        $ownerColumn = $validated['owner_type'] === 'business' ? 'user_id' : 'personal_id';
        $wallets = Balance::where($ownerColumn, $owner->id)
            ->where('mode', 'live')
            ->where('is_locked', false)
            ->orderBy('currency')
            ->orderBy('name')
            ->get(['id', 'name', 'currency', 'amount'])
            ->map(fn (Balance $balance) => [
                'id' => $balance->id,
                'label' => trim($balance->name . ' - ' . $balance->currency . ' wallet'),
                'currency' => $balance->currency,
            ]);

        return response()->json(['wallets' => $wallets]);
    }

    public function approveRedemption($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $redemption = PromoCodeRedemption::lockForUpdate()->findOrFail($id);
                if ($redemption->status !== 'pending') {
                    throw new \RuntimeException('This promo reward has already been reviewed.');
                }

                $transaction = TransactionHistory::lockForUpdate()
                    ->find($redemption->transaction_history_id);
                if (!$transaction || strtolower((string) $transaction->status) !== 'success') {
                    throw new \RuntimeException('The qualifying transfer must succeed before its reward can be approved.');
                }

                $balance = Balance::lockForUpdate()->find($redemption->reward_balance_id);
                if (!$balance || $balance->currency !== $redemption->reward_currency) {
                    throw new \RuntimeException('The selected reward wallet is no longer available.');
                }

                $rewardTransaction = TransactionHistory::lockForUpdate()
                    ->find($redemption->reward_transaction_history_id);
                if (!$rewardTransaction || $rewardTransaction->status !== 'pending') {
                    throw new \RuntimeException('The pending reward transaction could not be verified.');
                }

                $lockedAmount = (float) $balance->promo_locked_amount;
                $rewardAmount = (float) $redemption->reward_amount;
                if ($lockedAmount < $rewardAmount) {
                    Log::error('Promo reward wallet lock is below the pending redemption amount', [
                        'redemption_id' => $redemption->id,
                        'balance_id' => $balance->id,
                        'locked_amount' => $lockedAmount,
                        'reward_amount' => $rewardAmount,
                    ]);
                    throw new \RuntimeException('The pending reward hold is inconsistent. Contact support before approving it.');
                }

                $balance->promo_locked_amount = round($lockedAmount - $rewardAmount, 2);
                $balance->save();

                $redemption->status = 'approved';
                $redemption->reviewed_by_admin_id = Auth::guard('admin')->id();
                $redemption->reviewed_at = now();
                $redemption->save();

                $rewardTransaction->status = 'success';
                $rewardTransaction->save();
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Promo reward approved and released for withdrawal.');
    }

    public function rejectRedemption($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $redemption = PromoCodeRedemption::lockForUpdate()->findOrFail($id);
                if ($redemption->status !== 'pending') {
                    throw new \RuntimeException('This promo reward has already been reviewed.');
                }

                $balance = Balance::lockForUpdate()->find($redemption->reward_balance_id);
                $rewardAmount = (float) $redemption->reward_amount;

                if (!$balance
                    || (float) $balance->promo_locked_amount < $rewardAmount
                    || (float) $balance->amount < $rewardAmount) {
                    Log::error('Promo reward cannot be reversed because its wallet hold is inconsistent', [
                        'redemption_id' => $redemption->id,
                        'balance_id' => $redemption->reward_balance_id,
                    ]);
                    throw new \RuntimeException('The pending reward hold is inconsistent. Contact support before rejecting it.');
                }

                $rewardTransaction = TransactionHistory::lockForUpdate()
                    ->find($redemption->reward_transaction_history_id);
                if (!$rewardTransaction || $rewardTransaction->status !== 'pending') {
                    throw new \RuntimeException('The pending reward transaction could not be verified.');
                }

                $balance->amount = round((float) $balance->amount - $rewardAmount, 2);
                $balance->promo_locked_amount = round((float) $balance->promo_locked_amount - $rewardAmount, 2);
                $balance->save();

                $redemption->status = 'rejected';
                $redemption->reviewed_by_admin_id = Auth::guard('admin')->id();
                $redemption->reviewed_at = now();
                $redemption->save();

                $rewardTransaction->status = 'failed';
                $rewardTransaction->failure_reason = 'Promo reward rejected by admin';
                $rewardTransaction->save();
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Promo reward rejected and removed from the wallet.');
    }

    private function findOwner(string $ownerType, string $email)
    {
        return $ownerType === 'business'
            ? User::where('email', $email)->where('typeofuser', 'business')->first()
            : Personal::where('email', $email)->first();
    }

    private function ownerHasRewardWallet(string $ownerType, $ownerId, string $balanceId): bool
    {
        $ownerColumn = $ownerType === 'business' ? 'user_id' : 'personal_id';

        return Balance::whereKey($balanceId)
            ->where($ownerColumn, $ownerId)
            ->where('mode', 'live')
            ->where('is_locked', false)
            ->exists();
    }
}