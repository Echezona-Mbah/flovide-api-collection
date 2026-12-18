@if(session('success'))
    <div class="alert alert-success mt-3 mb-0">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger mt-3 mb-0">{{ $errors->first() }}</div>
@endif
<details class="manual-beneficiary-details" @if($errors->any()) open @endif>
    <summary class="btn btn-sm btn-outline-primary d-inline-flex align-items-center">
        <i class="fa-solid fa-user-plus me-1"></i> Add beneficiary manually
    </summary>
    <form method="POST" action="{{ $manualBeneficiaryRoute }}" class="manual-beneficiary-form mt-3 p-3 rounded-3 border bg-light">
        @csrf
        <div class="alert alert-warning py-2 mb-3">
            <strong>Not validated:</strong> This entry skips account-name/account-number verification. Confirm the details with the account holder before saving. The payment provider may still reject a transfer.
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Recipient type</label>
                <select name="type" class="form-select" required>
                    <option value="individual" @selected(old('type', 'individual') === 'individual')>Individual</option>
                    <option value="corporate" @selected(old('type') === 'corporate')>Corporate</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Account holder / recipient name</label>
                <input type="text" name="account_name" class="form-control" value="{{ old('account_name') }}" maxlength="200" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Bank name</label>
                <input type="text" name="bank" class="form-control" value="{{ old('bank') }}" maxlength="150" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Account number / IBAN / mobile number</label>
                <input type="text" name="account_number" class="form-control" value="{{ old('account_number') }}" maxlength="100" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Country code</label>
                <input type="text" name="country" class="form-control text-uppercase" value="{{ old('country') }}" placeholder="e.g. CA or NG" minlength="2" maxlength="3" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Currency</label>
                <select name="currency" class="form-select" required>
                    <option value="">Select currency</option>
                    @foreach($currencies as $currency)
                        <option value="{{ $currency->code }}" @selected(old('currency') === $currency->code)>{{ $currency->code }} - {{ $currency->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Transfer method</label>
                <select name="transfer_method" class="form-select" required>
                    <option value="bank" @selected(old('transfer_method', 'bank') === 'bank')>Bank</option>
                    <option value="mobile" @selected(old('transfer_method') === 'mobile')>Mobile money</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Bank code (optional)</label>
                <input type="text" name="bank_code" class="form-control" value="{{ old('bank_code') }}" maxlength="40">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sort code (optional)</label>
                <input type="text" name="sort_code" class="form-control" value="{{ old('sort_code') }}" maxlength="40">
            </div>
            <div class="col-md-4">
                <label class="form-label">SWIFT / BIC (optional)</label>
                <input type="text" name="swift_bic" class="form-control" value="{{ old('swift_bic') }}" maxlength="20">
            </div>
            <div class="col-md-4">
                <label class="form-label">First name (optional)</label>
                <input type="text" name="first_names" class="form-control" value="{{ old('first_names') }}" maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Last name (optional)</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email (optional)</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" maxlength="255">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone (optional)</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="30">
            </div>
            <div class="col-md-4">
                <label class="form-label">Alias / label (optional)</label>
                <input type="text" name="alias" class="form-control" value="{{ old('alias') }}" maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Default reference (optional)</label>
                <input type="text" name="default_reference" class="form-control" value="{{ old('default_reference') }}" maxlength="255">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" name="unverified_acknowledged" value="1" class="form-check-input" id="manual-beneficiary-unverified" required @checked(old('unverified_acknowledged'))>
                    <label class="form-check-label" for="manual-beneficiary-unverified">
                        I confirm these details were supplied/confirmed manually and understand the account has not been validated.
                    </label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save unverified beneficiary
                </button>
            </div>
        </div>
    </form>
</details>
