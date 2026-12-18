<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Models\ReferralReward;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReferralRewardController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }

        $rewards = ReferralReward::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $rewards->getCollection()->transform(function (ReferralReward $reward) {
            $reward->referrerAccount = $reward->referrer();
            $reward->referredAccount = $reward->referred();
            $reward->walletOptions = $this->walletOptionsFor($reward);
            return $reward;
        });

        return view('admin.referral-rewards', compact('rewards', 'status'));
    }

    public function approve(Request $request, int $id)
    {
        $validated = $request->validate([
            'reward_balance_id' => 'required|string|exists:balances,id',
        ]);

        try {
            DB::transaction(function () use ($id, $validated) {
                $reward = ReferralReward::lockForUpdate()->findOrFail($id);
                if ($reward->status !== 'pending') {
                    throw new \RuntimeException('This referral reward has already been reviewed.');
                }

                $balanceColumn = $reward->referrer_type === 'business' ? 'user_id' : 'personal_id';
                $balance = Balance::lockForUpdate()
                    ->whereKey($validated['reward_balance_id'])
                    ->where($balanceColumn, $reward->referrer_id)
                    ->where('mode', 'live')
                    ->where('is_locked', false)
                    ->where('currency', $reward->reward_currency)
                    ->first();

                if (!$balance) {
                    throw new \RuntimeException('Select an unlocked live wallet in the reward currency that belongs to the referrer.');
                }

                $balance->amount = round((float) $balance->amount + (float) $reward->reward_amount, 2);
                $balance->save();

                $transaction = TransactionHistory::create([
                    $balanceColumn => $reward->referrer_id,
                    'balance_id' => $balance->id,
                    'amount' => $reward->reward_amount,
                    'currency' => $reward->reward_currency,
                    'status' => 'success',
                    'type' => 'credit',
                    'method' => 'credit',
                    'payment_provider' => 'referral_reward',
                    'transaction_type' => 'referral_reward',
                    'reference' => 'referral-' . Str::uuid(),
                    'sender' => 'Referral Reward',
                    'recipient_account_name' => $balance->name,
                    'mode' => 'live',
                ]);

                $reward->reward_balance_id = $balance->id;
                $reward->reward_transaction_history_id = $transaction->id;
                $reward->status = 'approved';
                $reward->reviewed_by_admin_id = Auth::guard('admin')->id();
                $reward->reviewed_at = now();
                $reward->save();
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Referral reward approved and added to the referrer wallet.');
    }

    public function reject(int $id)
    {
        $reward = ReferralReward::findOrFail($id);
        if ($reward->status !== 'pending') {
            return back()->with('error', 'This referral reward has already been reviewed.');
        }

        $reward->status = 'rejected';
        $reward->reviewed_by_admin_id = Auth::guard('admin')->id();
        $reward->reviewed_at = now();
        $reward->save();

        return back()->with('success', 'Referral reward rejected.');
    }

    private function walletOptionsFor(ReferralReward $reward)
    {
        $balanceColumn = $reward->referrer_type === 'business' ? 'user_id' : 'personal_id';

        return Balance::where($balanceColumn, $reward->referrer_id)
            ->where('mode', 'live')
            ->where('is_locked', false)
            ->where('currency', $reward->reward_currency)
            ->orderBy('name')
            ->get(['id', 'name', 'currency']);
    }
}
