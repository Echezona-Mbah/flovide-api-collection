@include('admin.head')

<style>
    :root {
        --ink: #14213d;
        --ink-soft: #5b6475;
        --paper: #ffffff;
        --paper-soft: #f6f8fc;
        --line: #e7ecf3;
        --blue: #1d4ed8;
        --blue-deep: #0f2c73;
        --cyan: #0ea5e9;
        --green: #16a34a;
        --red: #dc2626;
        --amber: #d97706;
        --purple: #7c3aed;
        --shadow: 0 18px 45px rgba(20, 33, 61, 0.08);
    }

    .business-page { padding-bottom: 32px; }

    .business-hero {
        border: 0;
        border-radius: 32px;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(255,255,255,0.18), transparent 24%),
            radial-gradient(circle at bottom left, rgba(124,58,237,0.18), transparent 30%),
            linear-gradient(135deg, #1a0c30 0%, #4c1d95 52%, #7c3aed 100%);
        box-shadow: 0 26px 70px rgba(17, 24, 39, 0.18);
    }

    .business-hero .card-body { padding: 34px; }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: rgba(255,255,255,0.12);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .02em;
    }

    .hero-title {
        color: #fff;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        margin: 14px 0 10px;
    }

    .hero-copy {
        color: rgba(255,255,255,0.82);
        max-width: 760px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .hero-metric {
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 20px;
        padding: 16px 18px;
        color: #fff;
        height: 100%;
    }

    .hero-metric small { display: block; color: rgba(255,255,255,0.70); margin-bottom: 6px; }
    .hero-metric strong { font-size: 1.2rem; font-weight: 800; }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin: 24px 0;
    }

    .stat-box {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 24px;
        padding: 22px;
        box-shadow: var(--shadow);
    }

    .stat-icon {
        width: 54px; height: 54px;
        border-radius: 18px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .stat-blue { background: rgba(29, 78, 216, 0.12); color: var(--blue); }
    .stat-green { background: rgba(22, 163, 74, 0.12); color: var(--green); }
    .stat-red { background: rgba(220, 38, 38, 0.12); color: var(--red); }
    .stat-purple { background: rgba(124, 58, 237, 0.12); color: var(--purple); }

    .stat-label { font-size: 13px; color: var(--ink-soft); margin-bottom: 6px; }
    .stat-value { font-size: 26px; font-weight: 800; color: var(--ink); line-height: 1.1; }

    .directory-card, .notification-card {
        border: 0;
        border-radius: 28px;
        overflow: hidden;
        background: var(--paper);
        box-shadow: var(--shadow);
    }

    .directory-head, .notification-head {
        padding: 24px;
        border-bottom: 1px solid var(--line);
        background: linear-gradient(180deg, #ffffff, #f9fbff);
    }

    .directory-title, .notification-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .directory-subtitle, .notification-subtitle {
        color: var(--ink-soft);
        margin-bottom: 0;
        font-size: 13px;
    }

    .btn-brand, .btn-soft, .btn-action {
        border: 0;
        border-radius: 14px;
        font-weight: 700;
    }

    .btn-brand {
        background: linear-gradient(135deg, var(--purple), #5b21b6);
        color: #fff;
        padding: 11px 16px;
    }

    .btn-soft { background: #eef3fa; color: #334155; padding: 11px 16px; }
    .btn-action { padding: 8px 11px; }

    .btn-view { background: rgba(29, 78, 216, 0.12); color: var(--blue); }
    .btn-toggle { background: rgba(100, 116, 139, 0.12); color: #475569; }
    .btn-delete { background: rgba(220, 38, 38, 0.12); color: var(--red); }
    .btn-copy { background: rgba(124, 58, 237, 0.12); color: var(--purple); }

    .business-table thead th {
        background: #fbfcff;
        color: var(--ink-soft);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .05em;
        border-bottom: 1px solid var(--line);
        padding: 16px 18px;
        white-space: nowrap;
    }

    .business-table tbody td { padding: 18px; border-top: 1px solid #f1f5f9; vertical-align: middle; }
    .business-table tbody tr:hover { background: #fbfdff; }

    .merchant-cell { display: flex; align-items: center; gap: 12px; }

    .merchant-avatar {
        width: 46px; height: 46px;
        border-radius: 16px;
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 800;
        font-size: 15px;
        color: #fff;
        flex-shrink: 0;
    }

    .avatar-business { background: linear-gradient(135deg, #1d4ed8, #0f2c73); }
    .avatar-personal { background: linear-gradient(135deg, #0ea5e9, #0369a1); }

    .merchant-name { font-weight: 800; color: var(--ink); line-height: 1.2; }
    .merchant-meta { font-size: 12px; color: var(--ink-soft); margin-top: 3px; }

    .promo-code-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f6f4ff;
        border: 1px dashed #c4b5fd;
        border-radius: 12px;
        padding: 7px 12px;
        font-family: 'Courier New', monospace;
        font-weight: 800;
        letter-spacing: .05em;
        color: var(--purple);
        font-size: 13px;
    }

    .promo-code-pill button {
        border: 0; background: transparent; color: var(--purple);
        cursor: pointer; font-size: 12px;
    }

    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-active { background: rgba(22, 163, 74, 0.12); color: var(--green); }
    .status-inactive { background: rgba(220, 38, 38, 0.12); color: var(--red); }

    .owner-type-chip {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .owner-business { background: rgba(29, 78, 216, 0.10); color: var(--blue); }
    .owner-personal { background: rgba(14, 165, 233, 0.10); color: var(--cyan); }

    .actions { display: inline-flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; }
    .empty-row { padding: 48px 24px !important; text-align: center; color: var(--ink-soft); }

    .filter-bar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .filter-search { position: relative; display: flex; align-items: center; min-width: 280px; }

    .filter-search-icon {
        position: absolute; left: 16px;
        font-size: 13px; color: var(--ink-soft);
        pointer-events: none;
    }

    .filter-search-input {
        width: 100%; height: 46px;
        border: 1px solid var(--line);
        border-radius: 15px;
        background: #fbfcff;
        padding: 0 40px 0 40px;
        font-size: 14px;
        color: var(--ink);
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-search-input::placeholder { color: var(--ink-soft); }

    .filter-search-input:focus {
        outline: none;
        border-color: var(--purple);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08);
    }

    .filter-search-clear {
        position: absolute; right: 12px;
        width: 22px; height: 22px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: var(--ink-soft);
        font-size: 11px;
        background: #eef1f6;
        transition: all 0.2s ease;
    }

    .filter-search-clear:hover { background: var(--red); color: #fff; }

    .filter-select-wrap { position: relative; display: flex; align-items: center; }

    .filter-select {
        appearance: none;
        height: 46px;
        border: 1px solid var(--line);
        border-radius: 15px;
        background: #fbfcff;
        padding: 0 34px 0 16px;
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .filter-select:hover { border-color: var(--purple); background: #fff; }
    .filter-select:focus { outline: none; border-color: var(--purple); box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08); }

    .filter-select-icon { position: absolute; right: 14px; font-size: 10px; color: var(--ink-soft); pointer-events: none; }

    .filter-submit {
        display: inline-flex; align-items: center; gap: 8px;
        height: 46px; padding: 0 20px;
        border: 0; border-radius: 15px;
        background: linear-gradient(135deg, var(--purple), #5b21b6);
        color: #fff;
        font-size: 13.5px; font-weight: 700;
        box-shadow: 0 8px 18px rgba(124, 58, 237, 0.18);
        transition: opacity 0.2s ease, transform 0.15s ease;
    }

    .filter-submit:hover { opacity: 0.92; }
    .filter-submit:active { transform: scale(0.98); }

    .form-label-strong { color: var(--ink); font-weight: 700; }

    .form-control-pill {
        border-radius: 15px !important;
        border-color: #dbe3ee !important;
        height: 46px;
    }

    .form-control-pill:focus {
        border-color: var(--purple) !important;
        box-shadow: 0 0 0 0.18rem rgba(124, 58, 237, 0.10) !important;
    }

    @media (max-width: 767px) {
        .filter-search { min-width: 100%; }
        .filter-bar { width: 100%; }
        .filter-select-wrap, .filter-submit { flex: 1; }
    }
</style>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        @include('admin.header')
        @include('admin.ui-setting')

        <div class="app-main MainAnimation-appear">
            @include('admin.sidebar')

            <div class="app-main__outer">
                <div class="app-main__inner">
                    <div class="business-page">

                        <!-- Hero -->
                        <div class="card business-hero mb-4">
                            <div class="card-body">
                                <div class="row align-items-end g-4">
                                    <div class="col-lg-8">
                                        <div class="hero-tag">
                                            <i class="fa-solid fa-ticket"></i>
                                            Promo Code Management
                                        </div>
                                        <h1 class="hero-title">Promo Codes</h1>
                                        <p class="hero-copy">
                                            Generate referral promo codes for business and personal accounts, track redemptions, and manage code status from one place.
                                        </p>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <div class="hero-metric">
                                                    <small>Total Codes</small>
                                                    <strong>{{ $promoCodes->total() ?? $promoCodes->count() }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="hero-metric">
                                                    <small>Showing</small>
                                                    <strong>{{ $promoCodes->count() }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="hero-metric">
                                                    <small>Current Filter</small>
                                                    <strong>{{ $search ?: 'All promo codes' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="stats-row">
                            <div class="stat-box">
                                <div class="stat-icon stat-purple"><i class="fa-solid fa-ticket"></i></div>
                                <div class="stat-label">Total Promo Codes</div>
                                <div class="stat-value">{{ $promoCodes->total() ?? $promoCodes->count() }}</div>
                            </div>

                            <div class="stat-box">
                                <div class="stat-icon stat-green"><i class="fa-solid fa-circle-check"></i></div>
                                <div class="stat-label">Active Codes</div>
                                <div class="stat-value">{{ $promoCodes->where('status', 'active')->count() }}</div>
                            </div>

                            <div class="stat-box">
                                <div class="stat-icon stat-red"><i class="fa-solid fa-circle-xmark"></i></div>
                                <div class="stat-label">Inactive Codes</div>
                                <div class="stat-value">{{ $promoCodes->where('status', '!=', 'active')->count() }}</div>
                            </div>

                            <div class="stat-box">
                                <div class="stat-icon stat-blue"><i class="fa-solid fa-coins"></i></div>
                                <div class="stat-label">Total Redemptions</div>
                                <div class="stat-value">{{ $promoCodes->sum('redemption_count') }}</div>
                            </div>

                            <div class="stat-box">
                                <div class="stat-icon stat-red"><i class="fa-solid fa-hourglass-half"></i></div>
                                <div class="stat-label">Pending Reward Approvals</div>
                                <div class="stat-value">{{ $pendingRedemptions->total() }}</div>
                            </div>
                        </div>

                        @if(session('success'))
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: @json(session('success')),
                                        confirmButtonColor: '#7c3aed'
                                    });
                                });
                            </script>
                        @endif

                        @if ($errors->any())
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Something went wrong',
                                        text: @json($errors->first()),
                                        confirmButtonColor: '#dc2626'
                                    });
                                });
                            </script>
                        @endif

                        <!-- Generate Promo Code -->
                        <section class="mb-4">
                            <div class="card notification-card">
                                <div class="notification-head">
                                    <h5 class="notification-title"><i class="fa-solid fa-plus text-primary me-2" style="color: var(--purple) !important;"></i>Generate New Promo Code</h5>
                                    <p class="notification-subtitle">Create a promo code with a minimum transaction threshold and select the exact live wallet that will receive the reward.</p>
                                </div>
                                <div class="card-body p-4">
                                    <form method="POST" action="{{ route('admin.promocodes.store') }}" data-promo-wallet-form>
                                        @csrf

                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong">Owner Type</label>
                                                <select name="owner_type" class="form-select form-control-pill" data-promo-owner-type required>
                                                    <option value="">Select type</option>
                                                    <option value="business" {{ old('owner_type') === 'business' ? 'selected' : '' }}>Business</option>
                                                    <option value="personal" {{ old('owner_type') === 'personal' ? 'selected' : '' }}>Personal</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label form-label-strong">Owner Email</label>
                                                <input type="email" name="owner_email" value="{{ old('owner_email') }}"
                                                    class="form-control form-control-pill" data-promo-owner-email placeholder="owner@example.com" required>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong">Reward Type</label>
                                                <select name="reward_type" id="rewardType" class="form-select form-control-pill" required>
                                                    <option value="">Select</option>
                                                    <option value="percent" {{ old('reward_type') === 'percent' ? 'selected' : '' }}>Percent %</option>
                                                    <option value="fixed" {{ old('reward_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong">Reward Value</label>
                                                <input type="number" step="0.01" min="0" name="reward_value" id="rewardValue"
                                                    value="{{ old('reward_value') }}" class="form-control form-control-pill" placeholder="e.g. 10" required>
                                                <small class="text-muted" id="rewardHint"></small>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong">Minimum Transaction</label>
                                                <input type="number" step="0.01" min="0.01" name="minimum_spend_amount"
                                                    value="{{ old('minimum_spend_amount') }}" class="form-control form-control-pill"
                                                    placeholder="e.g. 100" required>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong">Threshold Currency</label>
                                                <select name="minimum_spend_currency" class="form-select form-control-pill" required>
                                                    <option value="">Select</option>
                                                    @foreach($currencies as $currency)
                                                        <option value="{{ $currency->code }}" {{ old('minimum_spend_currency') === $currency->code ? 'selected' : '' }}>
                                                            {{ $currency->code }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong">Reward Wallet</label>
                                                <select name="reward_balance_id" class="form-select form-control-pill" data-promo-wallet
                                                    data-selected="{{ old('reward_balance_id') }}" required>
                                                    <option value="">Enter the account email to load wallets</option>
                                                </select>
                                                <small class="text-muted">Reward is held here until admin approval.</small>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="submit" class="btn btn-brand w-100" style="height: 46px;" title="Generate">
                                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </section>

                        <!-- Create Public Promo Code -->
                        <section class="mb-4">
                            <div class="card notification-card">
                                <div class="notification-head">
                                    <h5 class="notification-title"><i class="fa-solid fa-globe text-primary me-2" style="color: var(--purple) !important;"></i>Create Public Promo Code</h5>
                                    <p class="notification-subtitle">Anyone can use this code. The transfer fee is waived automatically, and the reward is held in the redeemer's selected currency wallet until approved.</p>
                                </div>
                                <div class="card-body p-4">
                                    <form method="POST" action="{{ route('admin.promocodes.storePublic') }}">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="public_promo_code">Promo Code</label>
                                                <input type="text" name="promo_code" id="public_promo_code"
                                                    class="form-control form-control-pill text-uppercase"
                                                    placeholder="e.g. FREEFEE2026"
                                                    value="{{ strtoupper(old('promo_code', '')) }}"
                                                    style="letter-spacing: .05em; font-weight: 700;"
                                                    oninput="this.value = this.value.toUpperCase()" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong" for="public_reward_type">Reward Type</label>
                                                <select name="reward_type" id="public_reward_type" class="form-select form-control-pill" required>
                                                    <option value="">Select</option>
                                                    <option value="percent" {{ old('reward_type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                                    <option value="fixed" {{ old('reward_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong" for="public_reward_value">Reward Value</label>
                                                <input type="number" step="0.01" min="0.01" name="reward_value" id="public_reward_value"
                                                    class="form-control form-control-pill" placeholder="e.g. 10"
                                                    value="{{ old('reward_value', '') }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label form-label-strong" for="public_minimum_spend_amount">Minimum Transaction</label>
                                                <input type="number" step="0.01" min="0.01" name="minimum_spend_amount" id="public_minimum_spend_amount"
                                                    class="form-control form-control-pill" placeholder="e.g. 100"
                                                    value="{{ old('minimum_spend_amount', '') }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="public_minimum_spend_currency">Threshold Currency</label>
                                                <select name="minimum_spend_currency" id="public_minimum_spend_currency" class="form-select form-control-pill" required>
                                                    <option value="">Select</option>
                                                    @foreach($currencies as $currency)
                                                        <option value="{{ $currency->code }}" {{ old('minimum_spend_currency') === $currency->code ? 'selected' : '' }}>{{ $currency->code }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="public_reward_currency">Reward Currency</label>
                                                <select name="reward_currency" id="public_reward_currency" class="form-select form-control-pill" required>
                                                    <option value="">Select</option>
                                                    @foreach($currencies as $currency)
                                                        <option value="{{ $currency->code }}" {{ old('reward_currency') === $currency->code ? 'selected' : '' }}>{{ $currency->code }}</option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted">The redeemer must have an unlocked live wallet in this currency.</small>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="public_status">Status</label>
                                                <select name="status" id="public_status" class="form-select form-control-pill">
                                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 d-flex align-items-end">
                                                <button type="submit" class="btn btn-brand w-100 d-inline-flex align-items-center justify-content-center gap-2" style="height:46px;">
                                                    <i class="fa-solid fa-globe"></i>
                                                    <span>Create Public Code</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </section>

                        <!-- Create Custom Promo Code -->
                        <section class="mb-4">
                            <div class="card notification-card">
                                <div class="notification-head">
                                    <h5 class="notification-title"><i class="fa-solid fa-pen-to-square text-primary me-2" style="color: var(--purple) !important;"></i>Create Custom Promo Code</h5>
                                    <p class="notification-subtitle">Set the eligibility threshold, reward amount or percentage, and exact destination wallet.</p>
                                </div>
                                <div class="card-body p-4">
                                    <form method="POST" action="{{ route('admin.promocodes.storeCustom') }}" data-promo-wallet-form>
                                        @csrf

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label form-label-strong" for="custom_promo_code">Promo Code</label>
                                                <input type="text" name="promo_code" id="custom_promo_code"
                                                    class="form-control form-control-pill text-uppercase @error('promo_code') is-invalid @enderror"
                                                    placeholder="e.g. WELCOME2026"
                                                    value="{{ strtoupper(old('promo_code', '')) }}"
                                                    style="letter-spacing: 0.05em; font-weight: 700;"
                                                    oninput="this.value = this.value.toUpperCase()">
                                                @error('promo_code')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label form-label-strong" for="custom_owner_type">Owner Type</label>
                                                <select name="owner_type" id="custom_owner_type" class="form-select form-control-pill @error('owner_type') is-invalid @enderror" data-promo-owner-type>
                                                    <option value="">Select type</option>
                                                    <option value="business" {{ old('owner_type') === 'business' ? 'selected' : '' }}>Business</option>
                                                    <option value="personal" {{ old('owner_type') === 'personal' ? 'selected' : '' }}>Personal</option>
                                                </select>
                                                @error('owner_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label form-label-strong" for="custom_owner_email">Owner Email</label>
                                                <input type="email" name="owner_email" id="custom_owner_email"
                                                    class="form-control form-control-pill @error('owner_email') is-invalid @enderror"
                                                    data-promo-owner-email
                                                    placeholder="owner@example.com"
                                                    value="{{ old('owner_email', '') }}">
                                                @error('owner_email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_reward_type">Reward Type</label>
                                                <select name="reward_type" id="custom_reward_type" class="form-select form-control-pill @error('reward_type') is-invalid @enderror">
                                                    <option value="">Select</option>
                                                    <option value="percent" {{ old('reward_type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                                    <option value="fixed" {{ old('reward_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                </select>
                                                @error('reward_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_reward_value">Reward Value</label>
                                                <input type="number" step="0.01" min="0" name="reward_value" id="custom_reward_value"
                                                    class="form-control form-control-pill @error('reward_value') is-invalid @enderror"
                                                    placeholder="e.g. 15"
                                                    value="{{ old('reward_value', '') }}">
                                                @error('reward_value')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_minimum_spend_amount">Minimum Transaction</label>
                                                <input type="number" step="0.01" min="0.01" name="minimum_spend_amount" id="custom_minimum_spend_amount"
                                                    class="form-control form-control-pill @error('minimum_spend_amount') is-invalid @enderror"
                                                    placeholder="e.g. 100" value="{{ old('minimum_spend_amount', '') }}" required>
                                                @error('minimum_spend_amount')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_minimum_spend_currency">Threshold Currency</label>
                                                <select name="minimum_spend_currency" id="custom_minimum_spend_currency"
                                                    class="form-select form-control-pill @error('minimum_spend_currency') is-invalid @enderror" required>
                                                    <option value="">Select</option>
                                                    @foreach($currencies as $currency)
                                                        <option value="{{ $currency->code }}" {{ old('minimum_spend_currency') === $currency->code ? 'selected' : '' }}>
                                                            {{ $currency->code }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('minimum_spend_currency')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_reward_balance_id">Reward Wallet</label>
                                                <select name="reward_balance_id" id="custom_reward_balance_id"
                                                    class="form-select form-control-pill @error('reward_balance_id') is-invalid @enderror"
                                                    data-promo-wallet data-selected="{{ old('reward_balance_id') }}" required>
                                                    <option value="">Enter the account email to load wallets</option>
                                                </select>
                                                <small class="text-muted">Reward is held here until admin approval.</small>
                                                @error('reward_balance_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label form-label-strong" for="custom_status">Status</label>
                                                <select name="status" id="custom_status" class="form-select form-control-pill @error('status') is-invalid @enderror">
                                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3 d-flex align-items-end">
                                                <button type="submit" class="btn btn-brand w-100 d-inline-flex align-items-center justify-content-center gap-2" style="height: 46px;">
                                                    <i class="fa-solid fa-plus-circle"></i>
                                                    <span>Create Promo Code</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </section>

                        <div class="card directory-card mb-4">
                            <div class="directory-head">
                                <h5 class="directory-title">Pending Promo Rewards</h5>
                                <p class="directory-subtitle">Rewards are credited to the selected wallet but reserved from spending or withdrawal until approved. Only approve rewards for successful transfers.</p>
                            </div>
                            <div class="table-responsive">
                                <table class="table business-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Promo / Owner</th>
                                            <th>Qualifying Transfer</th>
                                            <th>Transfer Status</th>
                                            <th>Reward</th>
                                            <th>Destination Wallet</th>
                                            <th class="text-end">Review</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pendingRedemptions as $redemption)
                                            @php
                                                $owner = $redemption->owner;
                                                $redeemer = $redemption->redeemer;
                                                $ownerName = $redemption->promoCode?->is_public
                                                    ? 'Public promo code'
                                                    : ($owner
                                                    ? ($redemption->promoCode->owner_type === 'business'
                                                        ? ($owner->business_name ?? $owner->name ?? 'N/A')
                                                        : trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')))
                                                    : 'Unknown Owner');
                                                $redeemerName = $redeemer
                                                    ? ($redemption->redeemer_type === 'business'
                                                        ? ($redeemer->business_name ?? $redeemer->name ?? 'N/A')
                                                        : trim(($redeemer->firstname ?? '') . ' ' . ($redeemer->lastname ?? '')))
                                                    : 'Unknown redeemer';
                                                $transferStatus = strtolower((string) ($redemption->transaction->status ?? 'missing'));
                                                $transferSucceeded = $transferStatus === 'success';
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="merchant-name">{{ $redemption->promoCode->code ?? 'N/A' }}</div>
                                                    <div class="merchant-meta">{{ $ownerName }}</div>
                                                    <div class="merchant-meta">Used by {{ $redeemerName }} · {{ ucfirst($redemption->redeemer_type) }}</div>
                                                </td>
                                                <td>{{ number_format($redemption->transaction_amount, 2) }} {{ $redemption->transaction_currency }}</td>
                                                <td>
                                                    <span class="status-chip {{ $transferSucceeded ? 'status-active' : 'status-inactive' }}">
                                                        {{ ucfirst($transferStatus) }}
                                                    </span>
                                                </td>
                                                <td class="fw-bold">{{ number_format($redemption->reward_amount, 2) }} {{ $redemption->reward_currency }}</td>
                                                <td>{{ $redemption->rewardBalance->name ?? 'Wallet unavailable' }} · {{ $redemption->reward_currency }}</td>
                                                <td class="text-end">
                                                    <div class="actions">
                                                        @if($transferSucceeded)
                                                            <form method="POST" action="{{ route('admin.promocodes.redemptions.approve', $redemption->id) }}">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-secondary btn-sm" disabled>Await transfer success</button>
                                                        @endif
                                                        <form method="POST" action="{{ route('admin.promocodes.redemptions.reject', $redemption->id) }}" onsubmit="return confirm('Reject this reward and remove it from the wallet?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-danger btn-sm">Reject reward</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="empty-row">No promo rewards are waiting for review.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($pendingRedemptions->hasPages())
                                <div class="p-4 border-top">{{ $pendingRedemptions->links('pagination::bootstrap-5') }}</div>
                            @endif
                        </div>

                        <!-- Promo Code Table -->
                        <div class="card directory-card">
                            <div class="directory-head d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <h5 class="directory-title">Promo Codes</h5>
                                    <p class="directory-subtitle">All generated codes with owner, reward, and redemption details.</p>
                                </div>

                                <form method="GET" action="" class="filter-bar">
                                    <div class="filter-search">
                                        <i class="fa fa-magnifying-glass filter-search-icon"></i>
                                        <input
                                            type="text"
                                            name="search"
                                            value="{{ $search }}"
                                            class="filter-search-input"
                                            placeholder="Search promo code...">
                                        @if($search)
                                            <a href="{{ url()->current() }}?per_page={{ $perPage }}" class="filter-search-clear" title="Clear search">
                                                <i class="fa fa-xmark"></i>
                                            </a>
                                        @endif
                                    </div>

                                    <div class="filter-select-wrap">
                                        <select name="per_page" class="filter-select" onchange="this.form.submit()">
                                            @foreach($allowedPerPage as $option)
                                                <option value="{{ $option }}" {{ $perPage == $option ? 'selected' : '' }}>
                                                    {{ $option }} / page
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="fa fa-chevron-down filter-select-icon"></i>
                                    </div>

                                    <button type="submit" class="filter-submit">
                                        <i class="fa fa-magnifying-glass"></i>
                                        <span>Search</span>
                                    </button>
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table business-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th style="min-width:220px;">Owner</th>
                                            <th>Reward</th>
                                            <th>Minimum Spend</th>
                                            <th>Destination Wallet</th>
                                            <th class="d-none d-lg-table-cell">Redemptions</th>
                                            <th class="d-none d-lg-table-cell">Total Rewarded</th>
                                            <th>Status</th>
                                            <th class="d-none d-lg-table-cell">Created</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($promoCodes as $promo)
                                            @php
                                                $owner = $promo->owner;
                                                $ownerName = $promo->is_public
                                                    ? 'Anyone'
                                                    : ($owner
                                                    ? ($promo->owner_type === 'business'
                                                        ? ($owner->business_name ?? $owner->name ?? 'N/A')
                                                        : trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')))
                                                    : 'Unknown Owner');
                                                $ownerEmail = $promo->is_public ? 'Public promo code' : ($owner->email ?? 'N/A');
                                                $initials = strtoupper(substr($ownerName ?: 'N', 0, 2));
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="promo-code-pill">
                                                        <span>{{ $promo->code }}</span>
                                                        <button type="button" class="copyCode" data-code="{{ $promo->code }}" title="Copy code">
                                                            <i class="fa-regular fa-copy"></i>
                                                        </button>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="merchant-cell">
                                                        <div class="merchant-avatar {{ $promo->is_public ? 'avatar-personal' : ($promo->owner_type === 'business' ? 'avatar-business' : 'avatar-personal') }}">
                                                            {{ $initials }}
                                                        </div>
                                                        <div>
                                                            <div class="merchant-name">{{ $ownerName }}</div>
                                                            <div class="merchant-meta">
                                                                <span class="owner-type-chip {{ $promo->is_public ? 'owner-personal' : ($promo->owner_type === 'business' ? 'owner-business' : 'owner-personal') }}">
                                                                    {{ $promo->is_public ? 'Public' : ucfirst($promo->owner_type) }}
                                                                </span>
                                                                {{ $ownerEmail }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    @if($promo->reward_type === 'percent')
                                                        <span class="fw-bold" style="color: var(--purple);">{{ rtrim(rtrim(number_format($promo->reward_value, 2), '0'), '.') }}%</span>
                                                    @else
                                                        <span class="fw-bold" style="color: var(--purple);">{{ number_format($promo->reward_value, 2) }} {{ $promo->rewardBalance->currency ?? $promo->reward_currency ?? '' }} (fixed)</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if($promo->minimum_spend_amount)
                                                        ≥ {{ number_format($promo->minimum_spend_amount, 2) }} {{ $promo->minimum_spend_currency }}
                                                    @else
                                                        No minimum
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $promo->rewardBalance->name ?? ($promo->is_public ? 'Redeemer wallet' : 'Legacy wallet selection') }}
                                                    <div class="merchant-meta">{{ $promo->rewardBalance->currency ?? $promo->reward_currency ?? 'Selected at redemption' }}</div>
                                                </td>

                                                <td class="d-none d-lg-table-cell">
                                                    <span class="fw-bold">{{ $promo->redemption_count }}</span>
                                                </td>

                                                <td class="d-none d-lg-table-cell">
                                                    {{ number_format($promo->total_rewarded ?? 0, 2) }}
                                                </td>

                                                <td>
                                                    @if($promo->status === 'active')
                                                        <span class="status-chip status-active">Active</span>
                                                    @else
                                                        <span class="status-chip status-inactive">Inactive</span>
                                                    @endif
                                                </td>

                                                <td class="d-none d-lg-table-cell">
                                                    {{ $promo->created_at ? $promo->created_at->format('d M Y H:i') : 'N/A' }}
                                                </td>

                                                <td class="text-end">
                                                    <div class="actions">
                                                        <button
                                                            type="button"
                                                            class="btn btn-action btn-toggle editPromo"
                                                            data-id="{{ $promo->id }}"
                                                            data-code="{{ $promo->code }}"
                                                            data-code-type="{{ $promo->is_public ? 'public' : 'owner' }}"
                                                            data-owner-type="{{ $promo->owner_type }}"
                                                            data-owner-email="{{ $owner->email ?? '' }}"
                                                            data-reward-type="{{ $promo->reward_type }}"
                                                            data-reward-value="{{ $promo->reward_value }}"
                                                            data-minimum-spend="{{ $promo->minimum_spend_amount }}"
                                                            data-minimum-currency="{{ $promo->minimum_spend_currency }}"
                                                            data-reward-currency="{{ $promo->reward_currency ?? $promo->rewardBalance?->currency }}"
                                                            data-reward-balance-id="{{ $promo->reward_balance_id }}"
                                                            data-status="{{ $promo->status }}"
                                                            title="Edit promo code">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="btn btn-action btn-toggle toggleStatus"
                                                            data-id="{{ $promo->id }}"
                                                            data-code="{{ $promo->code }}"
                                                            title="{{ $promo->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                            @if($promo->status === 'active')
                                                                <i class="fa fa-ban"></i>
                                                            @else
                                                                <i class="fa fa-check"></i>
                                                            @endif
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="btn btn-action btn-delete deletePromo"
                                                            data-id="{{ $promo->id }}"
                                                            data-code="{{ $promo->code }}"
                                                            title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="empty-row">
                                                    No promo codes found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-4 border-top">
                                {{ $promoCodes->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        <div class="modal fade" id="editPromoModal" tabindex="-1" aria-labelledby="editPromoModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div>
                                            <h5 class="modal-title" id="editPromoModalLabel">Edit Promo Code</h5>
                                            <small class="text-white-50">Changes apply to future redemptions.</small>
                                        </div>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" id="editPromoForm">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_promo_code">Promo Code</label>
                                                    <input type="text" name="promo_code" id="edit_promo_code" class="form-control form-control-pill text-uppercase" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_code_type">Code Type</label>
                                                    <select name="code_type" id="edit_code_type" class="form-select form-control-pill" required>
                                                        <option value="owner">Owner-linked</option>
                                                        <option value="public">Public - anyone</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 edit-owner-field">
                                                    <label class="form-label form-label-strong" for="edit_owner_type">Owner Type</label>
                                                    <select name="owner_type" id="edit_owner_type" class="form-select form-control-pill">
                                                        <option value="business">Business</option>
                                                        <option value="personal">Personal</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 edit-owner-field">
                                                    <label class="form-label form-label-strong" for="edit_owner_email">Owner Email</label>
                                                    <input type="email" name="owner_email" id="edit_owner_email" class="form-control form-control-pill">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_reward_type">Reward Type</label>
                                                    <select name="reward_type" id="edit_reward_type" class="form-select form-control-pill" required>
                                                        <option value="percent">Percentage (%)</option>
                                                        <option value="fixed">Fixed Amount</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_reward_value">Reward Value</label>
                                                    <input type="number" step="0.01" min="0.01" name="reward_value" id="edit_reward_value" class="form-control form-control-pill" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_minimum_spend">Minimum Transaction</label>
                                                    <input type="number" step="0.01" min="0.01" name="minimum_spend_amount" id="edit_minimum_spend" class="form-control form-control-pill" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label form-label-strong" for="edit_minimum_currency">Threshold Currency</label>
                                                    <select name="minimum_spend_currency" id="edit_minimum_currency" class="form-select form-control-pill" required>
                                                        @foreach($currencies as $currency)
                                                            <option value="{{ $currency->code }}">{{ $currency->code }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4 edit-owner-field">
                                                    <label class="form-label form-label-strong" for="edit_reward_balance_id">Reward Wallet</label>
                                                    <select name="reward_balance_id" id="edit_reward_balance_id" class="form-select form-control-pill">
                                                        <option value="">Choose destination wallet</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 edit-public-field">
                                                    <label class="form-label form-label-strong" for="edit_reward_currency">Reward Currency</label>
                                                    <select name="reward_currency" id="edit_reward_currency" class="form-select form-control-pill">
                                                        @foreach($currencies as $currency)
                                                            <option value="{{ $currency->code }}">{{ $currency->code }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">Redeemer must have an unlocked live wallet in this currency.</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label form-label-strong" for="edit_status">Status</label>
                                                    <select name="status" id="edit_status" class="form-select form-control-pill" required>
                                                        <option value="active">Active</option>
                                                        <option value="inactive">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-brand"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@include('admin.footer')

<script>
document.addEventListener("DOMContentLoaded", function () {

    const walletOptionsUrl = @json(route('admin.promocodes.wallets'));
    const promoUpdateUrl = @json(route('admin.promocodes.update', ['id' => '__ID__']));
    const editPromoModalElement = document.getElementById('editPromoModal');
    if (editPromoModalElement && editPromoModalElement.parentElement !== document.body) {
        document.body.appendChild(editPromoModalElement);
    }
    const editPromoModal = editPromoModalElement
        ? bootstrap.Modal.getOrCreateInstance(editPromoModalElement)
        : null;
    const editPromoForm = document.getElementById('editPromoForm');
    const editCodeType = document.getElementById('edit_code_type');
    const editOwnerType = document.getElementById('edit_owner_type');
    const editOwnerEmail = document.getElementById('edit_owner_email');
    const editWallet = document.getElementById('edit_reward_balance_id');
    const editRewardCurrency = document.getElementById('edit_reward_currency');
    const editRewardType = document.getElementById('edit_reward_type');
    const editRewardValue = document.getElementById('edit_reward_value');
    let editSelectedWalletId = '';
    let editWalletRequest = 0;

    function setEditCodeType() {
        const isOwnerLinked = editCodeType?.value === 'owner';

        document.querySelectorAll('.edit-owner-field').forEach(field => {
            field.hidden = !isOwnerLinked;
        });
        document.querySelectorAll('.edit-public-field').forEach(field => {
            field.hidden = isOwnerLinked;
        });

        [editOwnerType, editOwnerEmail, editWallet].forEach(field => {
            if (field) {
                field.disabled = !isOwnerLinked;
                field.required = isOwnerLinked;
            }
        });

        if (editRewardCurrency) {
            editRewardCurrency.disabled = isOwnerLinked;
            editRewardCurrency.required = !isOwnerLinked;
        }

        if (isOwnerLinked) {
            loadEditWallets();
        }
    }

    async function loadEditWallets() {
        if (!editOwnerType || !editOwnerEmail || !editWallet || editCodeType?.value !== 'owner') {
            return;
        }

        const currentRequest = ++editWalletRequest;
        editWallet.innerHTML = '<option value="">Loading live wallets...</option>';
        editWallet.disabled = true;

        if (!editOwnerType.value || !editOwnerEmail.value) {
            editWallet.innerHTML = '<option value="">Enter the owner email to load wallets</option>';
            return;
        }

        const query = new URLSearchParams({
            owner_type: editOwnerType.value,
            owner_email: editOwnerEmail.value
        });

        try {
            const response = await fetch(`${walletOptionsUrl}?${query.toString()}`, {
                headers: { Accept: 'application/json' }
            });
            if (!response.ok) {
                throw new Error(`Wallet lookup failed (${response.status}).`);
            }

            const result = await response.json();
            if (currentRequest !== editWalletRequest) return;

            editWallet.innerHTML = '<option value="">Choose destination wallet</option>';
            const wallets = Array.isArray(result.wallets) ? result.wallets : [];
            wallets.forEach(wallet => {
                const option = document.createElement('option');
                option.value = wallet.id;
                option.textContent = wallet.label;
                editWallet.appendChild(option);
            });

            if (wallets.length === 0) {
                editWallet.innerHTML = '<option value="">No unlocked live wallets found</option>';
            } else if (editSelectedWalletId) {
                editWallet.value = editSelectedWalletId;
            }

            editWallet.disabled = wallets.length === 0;
        } catch (error) {
            if (currentRequest !== editWalletRequest) return;
            editWallet.innerHTML = '<option value="">Unable to load wallets; retry</option>';
            console.error(error);
        }
    }

    editCodeType?.addEventListener('change', setEditCodeType);
    editOwnerType?.addEventListener('change', () => {
        editSelectedWalletId = '';
        loadEditWallets();
    });
    editOwnerEmail?.addEventListener('change', () => {
        editSelectedWalletId = '';
        loadEditWallets();
    });
    editOwnerEmail?.addEventListener('blur', loadEditWallets);

    editRewardType?.addEventListener('change', () => {
        if (editRewardType.value === 'percent') {
            editRewardValue.setAttribute('max', '100');
        } else {
            editRewardValue.removeAttribute('max');
        }
    });

    document.querySelectorAll('.editPromo').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            editPromoForm.action = promoUpdateUrl.replace('__ID__', id);
            document.getElementById('edit_promo_code').value = this.dataset.code;
            editCodeType.value = this.dataset.codeType;
            editOwnerType.value = this.dataset.ownerType || 'business';
            editOwnerEmail.value = this.dataset.ownerEmail || '';
            editRewardType.value = this.dataset.rewardType;
            editRewardValue.value = this.dataset.rewardValue;
            document.getElementById('edit_minimum_spend').value = this.dataset.minimumSpend;
            document.getElementById('edit_minimum_currency').value = this.dataset.minimumCurrency;
            editRewardCurrency.value = this.dataset.rewardCurrency || '';
            document.getElementById('edit_status').value = this.dataset.status;
            editSelectedWalletId = this.dataset.rewardBalanceId || '';

            editRewardType.dispatchEvent(new Event('change'));
            setEditCodeType();
            editPromoModal?.show();
        });
    });

    document.querySelectorAll('[data-promo-wallet-form]').forEach(form => {
        const ownerType = form.querySelector('[data-promo-owner-type]');
        const ownerEmail = form.querySelector('[data-promo-owner-email]');
        const walletSelect = form.querySelector('[data-promo-wallet]');
        let requestNumber = 0;

        async function loadWallets() {
            const currentRequest = ++requestNumber;
            walletSelect.innerHTML = '<option value="">Loading live wallets...</option>';
            walletSelect.disabled = true;

            if (!ownerType.value || !ownerEmail.value) {
                walletSelect.innerHTML = '<option value="">Enter the account email to load wallets</option>';
                return;
            }

            const query = new URLSearchParams({
                owner_type: ownerType.value,
                owner_email: ownerEmail.value
            });

            try {
                const response = await fetch(`${walletOptionsUrl}?${query.toString()}`, {
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) {
                    throw new Error(`Wallet lookup failed (${response.status}).`);
                }

                const result = await response.json();
                if (currentRequest !== requestNumber) return;

                walletSelect.innerHTML = '';
                const wallets = Array.isArray(result.wallets) ? result.wallets : [];
                if (!wallets.length) {
                    walletSelect.innerHTML = '<option value="">No unlocked live wallets found</option>';
                } else {
                    walletSelect.innerHTML = '<option value="">Choose destination wallet</option>';
                    wallets.forEach(wallet => {
                        const option = document.createElement('option');
                        option.value = wallet.id;
                        option.textContent = wallet.label;
                        walletSelect.appendChild(option);
                    });
                    if (walletSelect.dataset.selected) {
                        walletSelect.value = walletSelect.dataset.selected;
                        delete walletSelect.dataset.selected;
                    }
                    walletSelect.disabled = false;
                }
            } catch (error) {
                if (currentRequest !== requestNumber) return;
                walletSelect.innerHTML = '<option value="">Unable to load wallets; retry</option>';
                console.error(error);
            }
        }

        ownerType.addEventListener('change', loadWallets);
        ownerEmail.addEventListener('change', loadWallets);
        ownerEmail.addEventListener('blur', loadWallets);
    });

    // ── Reward value hint (percent vs fixed) ──────────────────────────────
    const rewardType  = document.getElementById('rewardType');
    const rewardHint  = document.getElementById('rewardHint');
    const rewardValue = document.getElementById('rewardValue');

    function updateRewardHint() {
        if (rewardType.value === 'percent') {
            rewardHint.textContent = 'Enter a value between 0 and 100';
            rewardValue.setAttribute('max', '100');
        } else if (rewardType.value === 'fixed') {
            rewardHint.textContent = 'Fixed amount in the selected wallet currency';
            rewardValue.removeAttribute('max');
        } else {
            rewardHint.textContent = '';
            rewardValue.removeAttribute('max');
        }
    }

    rewardType?.addEventListener('change', updateRewardHint);
    updateRewardHint();

    // ── Copy promo code to clipboard ───────────────────────────────────────
    document.querySelectorAll('.copyCode').forEach(button => {
        button.addEventListener('click', function () {
            const code = this.dataset.code;
            navigator.clipboard.writeText(code).then(() => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: `"${code}" copied to clipboard`,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            });
        });
    });

    // ── Toggle status ──────────────────────────────────────────────────────
    document.querySelectorAll('.toggleStatus').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const code = this.dataset.code;

            Swal.fire({
                title: 'Change promo code status?',
                text: `This will activate or deactivate "${code}".`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#7c3aed'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/promo-codes/${id}/toggle`;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = "{{ csrf_token() }}";

                    form.appendChild(csrf);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

    // ── Delete promo code ────────────────────────────────────────────────
    document.querySelectorAll('.deletePromo').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const code = this.dataset.code;

            Swal.fire({
                title: 'Delete promo code?',
                text: `"${code}" will be permanently deleted. This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/promo-codes/${id}`;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = "{{ csrf_token() }}";

                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';

                    form.appendChild(csrf);
                    form.appendChild(method);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

});
</script>