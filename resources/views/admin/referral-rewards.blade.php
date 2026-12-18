@include('admin.head')

<style>
    .referral-hero {
        background: linear-gradient(135deg, #0c1630, #123b9f 58%, #0891b2);
        color: #fff;
        border: 0;
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(20, 33, 61, .14);
    }
    .referral-hero .card-body { padding: 28px; }
    .referral-hero h1 { font-size: 1.75rem; font-weight: 800; margin: 10px 0 8px; }
    .referral-hero p { color: rgba(255,255,255,.78); margin: 0; }
    .referral-card { border: 0; border-radius: 22px; box-shadow: 0 14px 36px rgba(20,33,61,.08); }
    .referral-card .card-header { background: #fff; border-bottom: 1px solid #edf1f7; padding: 20px 22px; }
    .referral-card .card-body { padding: 22px; }
    .referral-account { font-weight: 700; color: #17233c; }
    .referral-meta { color: #718096; font-size: 12px; }
    .referral-amount { color: #173b70; font-size: 18px; font-weight: 800; }
    .referral-status { display: inline-flex; padding: 7px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .referral-status.pending { background: #fff4d6; color: #9a6700; }
    .referral-status.approved { background: #dff7e8; color: #18753c; }
    .referral-status.rejected { background: #fde4e4; color: #b42318; }
</style>

<div class="app-main__outer">
    <div class="app-main__inner">
        <div class="card referral-hero mb-4">
            <div class="card-body">
                <span class="badge bg-white text-primary">Referral management</span>
                <h1>Referral Rewards</h1>
                <p>Review qualifying referrals, choose the referrer wallet, and approve or reject each reward.</p>
            </div>
        </div>

        <div class="card referral-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="mb-1">Referral reward queue</h5>
                    <small class="text-muted">Rewards are not added to any wallet until an admin approves them.</small>
                </div>
                <div class="btn-group">
                    @foreach(['pending', 'approved', 'rejected'] as $option)
                        <a href="{{ route('admin.referral-rewards.index', ['status' => $option]) }}"
                           class="btn btn-sm {{ $status === $option ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ ucfirst($option) }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="card-body">
                @forelse($rewards as $reward)
                    @php
                        $referrer = $reward->referrerAccount;
                        $referred = $reward->referredAccount;
                        $referrerName = $referrer
                            ? ($referrer->business_name ?? trim(($referrer->firstname ?? '') . ' ' . ($referrer->lastname ?? '')))
                            : 'Unknown referrer';
                        $referredName = $referred
                            ? ($referred->business_name ?? trim(($referred->firstname ?? '') . ' ' . ($referred->lastname ?? '')))
                            : 'Unknown referred account';
                    @endphp
                    <div class="border rounded-4 p-3 mb-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-lg-3">
                                <div class="referral-account">{{ $referrerName }}</div>
                                <div class="referral-meta">{{ ucfirst($reward->referrer_type) }} referrer · #{{ $reward->referrer_id }}</div>
                                <div class="referral-meta">{{ $referrer?->email ?? 'Email unavailable' }}</div>
                            </div>
                            <div class="col-lg-3">
                                <div class="referral-account">Referred: {{ $referredName }}</div>
                                <div class="referral-meta">{{ ucfirst($reward->referred_type) }} · #{{ $reward->referred_id }}</div>
                                <div class="referral-meta">Trigger transaction: {{ $reward->trigger_transaction_id ?: 'N/A' }}</div>
                            </div>
                            <div class="col-lg-2">
                                <div class="referral-amount">{{ number_format($reward->reward_amount, 2) }} {{ $reward->reward_currency }}</div>
                                <div class="referral-meta">Reward amount</div>
                            </div>
                            <div class="col-lg-2">
                                <span class="referral-status {{ $reward->status }}">{{ ucfirst($reward->status) }}</span>
                                <div class="referral-meta mt-1">{{ $reward->created_at?->format('M d, Y h:i A') }}</div>
                            </div>
                            <div class="col-lg-2 text-lg-end">
                                @if($reward->status === 'pending')
                                    <form method="POST" action="{{ route('admin.referral-rewards.approve', $reward->id) }}">
                                        @csrf
                                        <label class="form-label small text-muted">Destination wallet</label>
                                        <select name="reward_balance_id" class="form-select form-select-sm mb-2" required>
                                            <option value="">Select wallet</option>
                                            @foreach($reward->walletOptions as $wallet)
                                                <option value="{{ $wallet->id }}">{{ $wallet->name }} · {{ $wallet->currency }}</option>
                                            @endforeach
                                        </select>
                                        @if($reward->walletOptions->isEmpty())
                                            <small class="text-danger d-block mb-2">No unlocked wallet in {{ $reward->reward_currency }}.</small>
                                        @endif
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="submit" class="btn btn-success btn-sm" {{ $reward->walletOptions->isEmpty() ? 'disabled' : '' }}>Approve</button>
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                formaction="{{ route('admin.referral-rewards.reject', $reward->id) }}">Reject</button>
                                        </div>
                                    </form>
                                @elseif($reward->rewardBalance)
                                    <div class="referral-meta">Credited to {{ $reward->rewardBalance->name }}</div>
                                    <div class="referral-meta">Transaction #{{ $reward->reward_transaction_history_id }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">No {{ $status }} referral rewards found.</div>
                @endforelse

                @if($rewards->hasPages())
                    <div class="mt-3">{{ $rewards->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.footer')
