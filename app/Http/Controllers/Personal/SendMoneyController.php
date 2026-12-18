<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Mail\TransactionSentMail;
use App\Models\Balance;
use App\Models\Beneficia;
use App\Models\ExchangeRate;
use App\Models\TransactionHistory;
use App\Traits\CurrencyHelper;
use App\Traits\SelectsBalanceId;
use Illuminate\Http\Request;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Services\PayazaService;
use App\Services\PivotService;
use App\Services\OrchardService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Notifications\GeneralNotification;
use App\Services\FirebaseNotificationService;
use App\Services\SwapprService;


class SendMoneyController extends Controller
{
        use CurrencyHelper;
    use SelectsBalanceId;

    
    protected $pivot;
    protected $payaza;
    protected $orchard;



    public function __construct(PivotService $pivot, PayazaService $payaza,OrchardService $orchard)
    {
        $this->pivot = $pivot;
        $this->payaza = $payaza;
        $this->orchard = $orchard;
    }
    
    public function index() 
    {
        $personalId = auth('personal-api')->id(); 
        $beneficiaries = Beneficia::where('personal_id', $personalId)->get();

        $balances = Balance::where('personal_id', $personalId)->get(); 
        foreach ($balances as $balance) {
            $balance->currency_meta = $this->getCountryCodeFromCurrency($balance->currency);
        }
        $balanceList = $balances;

        return view('business.send', compact('beneficiaries', 'balanceList'));
    }

    

    
  public function getUserTotalBalance(Request $request)
{
    $personalId = auth('personal-api')->id();
    $total = Balance::where('personal_id', $personalId)->sum('amount');

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'User total balance fetched successfully',
            'code' => 'TOTAL_BALANCE_FETCHED',
            'data' => [
                'personal_id' => $personalId,
                'total_balance' => $total
            ]
        ], 200);
    }

    return null;
}




public function getExchangeRate(Request $request)
{
    $from = $request->input('from_currency');
    $to = $request->input('to_currency');
    $amount = $request->input('amount', 1);

    $result = $this->getExchangeRateFromMap($amount,$from, $to);

    if (!$result) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid currency',
            'code' => 'INVALID_CURRENCY',
            'data' => null
        ], 400);
    }

    $rate = $result['rate'];
    $transfer_fee = $result['transfer_fee'];

    $formatted = sprintf(
        "%s %.2f = %s %s",
        strtoupper($from),
        (float) $amount,
        strtoupper($to),
        $rate
    );

    return response()->json([
        'success' => true,
        'message' => 'Exchange rate fetched',
        'code' => 'EXCHANGE_RATE_FETCHED',
        'data' => [
            'exchange_rate' => $formatted,
            'transfer_fee' => $transfer_fee
        ]
    ], 200);
}








    public function sendTransaction(Request $request)
    {
        $personal = auth('personal-api')->user();
        if (!$personal) {
            return response()->json(['success'=>false,'message'=>'Unauthorized','code'=>'UNAUTHORIZED','data'=>null],401);
        }

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'recipient_id' => 'required|uuid',
            'balance_id' => 'required',
            'payment_reference' => 'nullable|string',
            'transfer_fee' => 'nullable',
            'total_amount' => 'required|numeric',
            'exchange_rate' => 'required|string',
            'recipient_amount' => 'required|numeric',
            'account_number' => 'nullable|string',
            'account_name' => 'nullable|string',
            'bank' => 'nullable|string',
            'bank_code' => 'nullable|string',
            'transfer_method' => 'nullable|string',
            'interac_email'    => 'nullable|email',
            'interac_first_name' => 'nullable|string',
            'interac_last_name'  => 'nullable|string',
            'promo_code' => 'nullable|string|max:50',
            ...SwapprService::senderInformationValidationRules(),
        ]);

        $isApi = $request->expectsJson();


        // Check if personal account is locked
        if ($personal->is_locked) {

            Log::warning('[Send Transaction] Locked personal account attempted to send money', [
                'personal_id' => $personal->id,
                'email' => $personal->email ?? null,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'amount' => $request->amount ?? null,
                'balance_id' => $request->balance_id ?? null,
                'recipient_id' => $request->recipient_id ?? null,
                'timestamp' => now()->toDateTimeString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Your account is currently locked. You cannot send money at this time.',
                'code' => 'ACCOUNT_LOCKED',
                'data' => null
            ], 423);
        }

        // Blaaiz's Interac setup requires the sender's registered email.
        $sendingCurrencyCheck = strtoupper(explode(' ', $request->exchange_rate)[4] ?? '');
        $cadProvider = $sendingCurrencyCheck === 'CAD'
            ? app(\App\Services\ProviderRoutingService::class)->resolveForCurrency('CAD', 'bank')
            : null;

        if ($cadProvider?->key === 'blaaiz_interac' && $request->filled('interac_email')) {
            if (strtolower(trim($request->interac_email)) !== strtolower(trim($personal->email))) {
                return response()->json([
                    'success' => false,
                    'message' => 'For Interac transfers, please use your own registered email address (' . $personal->email . ').',
                    'code' => 'INTERAC_EMAIL_MISMATCH',
                    'data' => null
                ], 422);
            }
        }

        $promoCode = null;

        if ($request->filled('promo_code')) {
            $inputCode = strtoupper(trim($request->promo_code));

            $promoCode = PromoCode::where('code', $inputCode)
                ->where('status', 'active')
                ->where(function ($query) {
                    $query->where('is_public', true)
                        ->orWhere('owner_type', 'personal');
                })
                ->first();

            if (!$promoCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or inactive promo code.',
                    'code'    => 'PROMO_CODE_INVALID',
                    'data'    => null,
                ], 422);
            }

            if (!$promoCode->is_public && (string) $promoCode->owner_id === (string) $personal->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot use your own promo code.',
                    'code'    => 'PROMO_CODE_SELF_USE',
                    'data'    => null,
                ], 422);
            }
        }

        $sendingCurrency = strtoupper(explode(' ', $request->exchange_rate)[1] ?? 'NGN');
        $currency = strtoupper(explode(' ', $request->exchange_rate)[4] ?? 'NGN');
        $recipientAmount = (int) round((float) $request->recipient_amount, 0);

        $originalTransferFee = (float) $request->transfer_fee;
        $amount              = (float) $request->amount;
        $totalAmount         = (float) $request->total_amount;

        $promoRewardService = app(\App\Services\PromoCodeRewardService::class);
        if ($promoCode) {
            try {
                $promoPreview = $promoRewardService->previewReward(
                    $promoCode,
                    $amount,
                    $sendingCurrency,
                    'personal',
                    (string) $personal->id
                );
            } catch (\RuntimeException $exception) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                    'code' => 'PROMO_REWARD_UNAVAILABLE',
                    'data' => null,
                ], 422);
            }

            if (!$promoPreview['eligible']) {
                $threshold = number_format((float) $promoCode->minimum_spend_amount, 2);
                return response()->json([
                    'success' => false,
                    'message' => "This promo code requires a transfer of at least {$promoCode->minimum_spend_currency} {$threshold}.",
                    'code' => 'PROMO_MINIMUM_SPEND_NOT_MET',
                    'data' => null,
                ], 422);
            }
        }

        if ($promoCode) {
            $totalAmount = $amount;
        }

        $limit = \App\Models\Currency::where('code', $sendingCurrency)
            ->where('is_active', true)
            ->first();

        if ($limit) {
            if (!is_null($limit->min_amount) && $request->amount < $limit->min_amount) {
                return response()->json([
                    'success' => false,
                    'message' => "Minimum transfer for {$sendingCurrency} is {$limit->min_amount}",
                    'code' => 'AMOUNT_BELOW_MINIMUM',
                    'data' => null
                ], 422);
            }

            if (!is_null($limit->max_amount) && $request->amount > $limit->max_amount) {
                return response()->json([
                    'success' => false,
                    'message' => "Maximum transfer for {$sendingCurrency} is {$limit->max_amount}",
                    'code' => 'AMOUNT_ABOVE_MAXIMUM',
                    'data' => null
                ], 422);
            }
        }

        $balance = Balance::find($request->balance_id);
        if (!$balance) {
            return response()->json(['success'=>false,'message'=>'Invalid balance','code'=>'INVALID_BALANCE','data'=>null],422);
        }

        if ($balance->is_locked) {
            return response()->json(['success'=>false,'message'=>'This balance is locked and cannot be used for payouts.','code'=>'BALANCE_LOCKED','data'=>null],422);
        }

        if ($balance->availableAmount() < $totalAmount) {
            return response()->json(['success'=>false,'message'=>'Insufficient funds','code'=>'INSUFFICIENT_FUNDS','data'=>null],422);
        }

        $routing = app(\App\Services\ProviderRoutingService::class);
        $resolvedProvider = $routing->resolveForCurrency($currency, $request->transfer_method);
        if (!$resolvedProvider) {
            $msg = 'No payment provider available for this currency';
            return $isApi
                ? response()->json(['success' => false, 'message' => $msg, 'code' => 'PROVIDER_NOT_AVAILABLE', 'data' => null], 422)
                : back()->withInput()->with('error', $msg);
        }

        if ($resolvedProvider->key === 'ohentpay') {
            $ohentPay = app(\App\Services\OhentPayService::class);
            if (! $ohentPay->resolveBalanceId($currency, $balance->ohentpay_balance_id ?? null)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This balance is not linked to OhentPay',
                    'code' => 'OHENTPAY_BALANCE_MISSING',
                    'data' => null,
                ], 422);
            }

            $beneficiary = Beneficia::where('recipient_id', $request->recipient_id)
                ->where('personal_id', $personal->id)
                ->first();

            if (! $beneficiary) {
                return response()->json([
                    'success' => false,
                    'message' => 'Recipient not found',
                    'code' => 'RECIPIENT_NOT_FOUND',
                    'data' => null,
                ], 404);
            }

            $registration = $ohentPay->registerBeneficiary($beneficiary);
            if (! $registration['success']) {
                Log::error('[SendViaOhentPay] Personal recipient registration failed', [
                    'beneficiary_id' => $beneficiary->id,
                    'code' => $registration['code'] ?? null,
                    'status' => $registration['status'] ?? null,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => $registration['message'] ?? 'Failed to register recipient with OhentPay.',
                    'code' => $registration['code'] ?? 'OHENTPAY_RECIPIENT_REGISTRATION_FAILED',
                    'data' => null,
                ], 422);
            }
        }

        DB::beginTransaction();
        try {
            $balance->amount -= $totalAmount;
            $balance->save();

            $tx = TransactionHistory::create([
                'amount' => $request->amount,
                'total_amount' => $totalAmount,
                'currency' => $sendingCurrency,
                'balance_id' => $balance->id,
                'status' => 'pending',
                'type'  => 'withdrawal',
                'method' => 'withdrawal',
                'payment_provider' => 'wallect',
                'transfer_method'         => $request->transfer_method,
                'reference' => 'ref-' . Str::uuid(),
                'payment_reference'    => $request->payment_reference,
                'personal_id' => $personal->id,
                'sender_id' => $personal->id,
                'sender' => $personal->firstname,
                'recipient_account_number' => $request->account_number,
                'recipient_account_name' => $request->account_name 
                ?? trim(($request->interac_first_name ?? '') . ' ' . ($request->interac_last_name ?? '')) 
                ?: null,
                'bank_code' => $request->bank_code,
                'recipient_bank_name' => $request->bank,
                'recipient_country' => strtoupper(substr($currency,0,2)),
                'recipient_bank_currency' => $currency,
                'to_currency' => $currency,
                'fees' => $promoCode ? 0 : $request->transfer_fee,
                'exchange_rate' => strtoupper(explode(' ', $request->exchange_rate)[3] ?? null),
                'recipient_amount' => $recipientAmount,
                'interac_email'      => $request->interac_email      ?? null,
                'interac_first_name' => $request->interac_first_name ?? null,
                'interac_last_name'  => $request->interac_last_name  ?? null,
                'promo_code'       => $promoCode->code ?? null,
                'promo_code_id'    => $promoCode->id ?? null,
                'promo_fee_waived' => $promoCode ? $originalTransferFee : null,
            ]);

            if ($promoCode) {
                $promoRewardService->recordPendingReward(
                    $promoCode,
                    $tx,
                    'personal',
                    (string) $personal->id,
                    $amount,
                    $sendingCurrency
                );
            }

            // ── Route to provider (DB-driven) ─────────────────────────────────
             // ── Translate the beneficiary's bank to the live provider's code ──────────
            $beneficiary = Beneficia::where('recipient_id', $request->recipient_id)
                ->where('personal_id', $personal->id)              // personal controller: ->where('personal_id', $personal->id)
                ->first();

            $resolver    = app(\App\Services\BankCodeResolver::class);
            $codeWeHold  = $beneficiary?->flovide_bank_code ?: (string) $request->bank_code;
            $providerRow = $resolver->forProvider($resolvedProvider->key, $currency, $codeWeHold, $beneficiary?->provider);

            if (!$providerRow && $resolver->isLinked($currency)) {
                DB::rollBack();
                $msg = "This beneficiary's bank is not supported by the current provider for {$currency}.";

                return $isApi                              // personal controller: return the JSON response only
                    ? response()->json(['success' => false, 'message' => $msg, 'code' => 'BANK_NOT_SUPPORTED', 'data' => null], 422)
                    : back()->withInput()->with('error', $msg);
            }

            if ($providerRow) {
                $request->merge([
                    'bank_code' => $resolvedProvider->key === 'pivot'
                        ? ($providerRow->sort_code ?: $providerRow->bank_code)
                        : $providerRow->bank_code,
                ]);
            }

            switch ($resolvedProvider->key) {
                case 'pivot':
                    $response = $this->sendViaPivot($request, $currency, $sendingCurrency, $balance, $personal, $tx->id, $recipientAmount);
                    break;
                case 'app_mobile':
                    $response = $this->sendViaAppMobile($request, $currency, $sendingCurrency, $balance, $personal, $tx->id, $recipientAmount);
                    break;
                case 'payaza':
                    $response = $this->sendViaPayaza($request, $currency, $sendingCurrency, $balance, $personal, $tx->id, $recipientAmount);
                    break;
                case 'blaaiz_interac':
                    $response = $this->sendViaBlaaizInterac($request, $currency, $sendingCurrency, $balance, $tx->id, $personal, $recipientAmount);
                    break;
                case 'swappr':
                    $response = $this->sendViaSwappr($request, $currency, $tx->id, $recipientAmount);
                    break;
                case 'ohentpay':
                    $response = $this->sendViaOhentPay($request, $currency, $sendingCurrency, $balance, $tx->id, $personal, $recipientAmount);
                    break;
                default:
                    DB::rollBack();
                    $msg = 'Provider not implemented';
                    return $isApi
                        ? response()->json(['success' => false, 'message' => $msg, 'code' => 'PROVIDER_NOT_IMPLEMENTED', 'data' => null], 422)
                        : back()->withInput()->with('error', $msg);
            }

            DB::commit();
            return $response;

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success'=>false,'message'=>'Transaction failed','code'=>'TXN_FAILED','data'=>$e->getMessage()],500);
        }
    }


    // -------------------- Pivot Payment --------------------
    protected function sendViaPivot(Request $request, $currency ,$sendingCurrency, $balance, $personal,$txId,$recipientAmount)
    {
        $auth = $this->pivot->authenticate();
        if (isset($auth['error'])) {
            return response()->json([
                'success' => false,
                'message' => $auth['error'],
                'code' => 'FLOVIDE_AUTH_FAILED',
                'data' => $auth
            ], 500);
        }

        $token = $auth['tokenResponse']['accessToken'];
        $merchantTransactionId = 'TXN_' . substr(uniqid(), 0, 10);
        $bankType = strtolower($request->transfer_method ?? 'bank');

       $pivotUGXBankService   = env('PIVOT_UGX_BANK_SERVICE');
        $pivotUGXMobileService = env('PIVOT_UGX_MOBILE_SERVICE');
        $pivotKESBankService   = env('PIVOT_KES_BANK_SERVICE', 'KES_BANK_CODE');
        $pivotKESMobileService = env('PIVOT_KES_MOBILE_SERVICE', 'KES_MOBILE_CODE');

        if ($currency === 'UGX') {
            $serviceCode = $bankType === 'mobile' ? $pivotUGXMobileService : $pivotUGXBankService;
            $sortCode    = $bankType === 'mobile' ? env('PIVOT_UGX_MOBILE_SORT', '000000') : $request->bank_code;
        } elseif ($currency === 'KES') {
            $serviceCode = $bankType === 'mobile' ? $pivotKESMobileService : $pivotKESBankService;
            $sortCode    = $bankType === 'mobile' ? env('PIVOT_KES_MOBILE_SORT', '000000') : $request->bank_code;
        } else {
            $serviceCode = $bankType === 'mobile' ? 'DEFAULT_MOBILE' : 'DEFAULT_BANK';
            $sortCode    = $bankType === 'mobile' ? '013847' : $request->bank_code;
        }
        $payload = [
            "serviceCode" => $serviceCode,
            "msisdn" => $bankType === 'mobile' ? $request->account_number : '256755289333',
            "accountNumber" => $request->account_number,
            "merchantTransactionId" => $merchantTransactionId,
            "amount" =>$recipientAmount,
            "chargeAmount" => $request->transfer_fee ?? 0,
            "narration" => $request->reference ?? "Payment",
            "currencyCode" => $currency,
            "countryCode" => $currency === 'UGX' ? 'UG' : 'KE',
            "customerName" => $request->account_name,
            "extraData" => [
                "bankSortCode" => $sortCode,
                "amount" => $recipientAmount
            ]
        ];

        $payment = $this->pivot->postTransaction($token, $payload);

        if (($payment['statusCode'] ?? null) === '237') {
            // $balance->amount -= $request->total_amount;
            // $balance->save();
            $this->sendTransactionEmail($request, $balance, $transactionReference ?? null);
            // TransactionHistory::create([
            //     'amount' => $request->total_amount,
            //     'currency' => $sendingCurrency,
            //     'balance_id' => $balance->id,
            //     'order_id' => $payment['merchantTransactionId'] ?? 'N/A',
            //     'sender_id' => $personal->id,
            //     'sender' => $personal->name,
            //     'recipient_account_number' => $request->account_number,
            //     'recipient_account_name' => $request->account_name,
            //     'recipient_country' => $currency === 'UGX' ? 'UG' : 'KE',
            //     'status' => 'pending', 
            //     'method' => 'withdrawal',
            //     'payment_provider' => 'pivot',
            //     'reference' => 'ref-' . Str::uuid(),
            //     'personal_id' => $personal->id,
            // ]);

            TransactionHistory::where('id', $txId)->update([
                'status' => 'success',
                'payment_provider' => 'pivot',
                'order_id' => $payment['merchantTransactionId'] ?? 'N/A'
                ]);

            return response()->json([
                'success' => true,
                'message' => 'flovide transaction successful',
                'code' => 'FLOVIDE_SUCCESS',
                'data' => $this->txData($txId)
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $payment['statusDescription'] ?? 'flovide payment failed',
            'code' => 'FLOVIDE_FAILED',
            'data' =>  $this->txData($txId)
        ], 422);
    }


    // -------------------- Payaza Payment --------------------
    protected function sendViaPayaza(Request $request, $currency, $sendingCurrency, $balance, $personal,$txId,$recipientAmount)
    {
        $transactionReference = "TXN_" . time();
        $accountReference = $this->payaza->getAccountReference($currency);

        if (!$accountReference) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve account reference from flovide',
                'code' => 'FLOVIDE_ACCOUNT_REF_FAILED',
                'data' => null
            ], 500);
        }

        $bankType = strtolower($request->transfer_method ?? 'bank');

        $transactionTypes = [
            'NGN' => 'nuban',
            'GHS' => $bankType === 'mobile' ? 'mobile_money' : 'ghipps',
            'UGX' => 'mobile_money',
            'TZS' => $bankType === 'mobile' ? 'mobile_money' : 'tiss',
            'KES' => $bankType === 'mobile' ? 'mobile_money' : 'kepss',
            'XOF' => $bankType === 'mobile' ? 'mobile_money' : 'wave',
            'XAF' => 'mobile_money',
            'ZAR' => 'RTC',
        ];

        $payload = [
            "transaction_type" => $transactionTypes[$currency] ?? ($bankType === 'mobile' ? 'mobile_money' : 'nuban'),
            "service_payload" => [
                "payout_amount" => $recipientAmount,
                "transaction_pin" => env('PAYAZA_MERCHANT_PIN'),
                "account_reference" => $accountReference,
                "currency" => $currency,
                "country" => strtoupper(substr($currency,0,2)),
                "payout_beneficiaries" => [[
                    "credit_amount" => $recipientAmount,
                    "account_number" => $request->account_number,
                    "account_name" => $request->account_name,
                    "bank_code" => $request->bank_code ?? null,
                    "narration" => $request->reference ?? "Payment",
                    "transaction_reference" => $transactionReference,
                    "sender" => [
                        "sender_name" => $personal->name,
                        "sender_id" => $personal->id,
                        "sender_phone_number" => $personal->phone ?? null
                    ]
                ]]
            ]
        ];

        $response = $this->payaza->initiatePayout($payload);

        if (($response['statusCode'] ?? null) === '200' || ($response['success'] ?? false)) {
            // $balance->amount -= $request->total_amount;
            // $balance->save();
            // $this->sendTransactionEmail($request, $balance, $transactionReference ?? null);

            TransactionHistory::where('id', $txId)->update([
                'status' => 'pending',
                'payment_provider' => 'payaza',
                'order_id' => $transactionReference
                ]);

            return response()->json([
                'success' => true,
                'message' => 'flovide transaction successful',
                'code' => 'FLOVIDE_SUCCESS',
                'data' => $this->txData($txId)
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $response['statusDescription'] ?? 'flovide transaction failed',
            'code' => 'FLOVIDE_FAILED',
            'data' =>  $this->txData($txId)
        ], 422);
    }


    // -------------------- AppMobile Payment --------------------
    protected function sendViaAppMobile(Request $request, $currency,$sendingCurrency, $balance, $personal,$txId,$recipientAmount)
    {
        $exttrid = uniqid('APPM_');
        $bankCode = $request->bank_code;
        $network = in_array($bankCode, ["MTN","VOD","AIR","VIS","MAS"]) ? $bankCode : "BNK";

        $payload = [
            "customer_number" => $request->account_number,
            "amount" => number_format($recipientAmount, 2, '.', ''),
            "exttrid" => $exttrid,
            "reference" => $request->reference ?? "Wallet Payment",
            "nw" => $network,
            "bank_code" => $bankCode,
            "trans_type" => "MTC",
            "callback_url" => route('transactionHistory'),
            "service_id" => env('ORCHARD_SERVICE_ID'),
            "ts" => now()->utc()->format('Y-m-d H:i:s')
        ];

        $response = $this->orchard->sendPayment($payload);

        if (($response['status'] ?? null) === 'SUCCESS' || ($response['success'] ?? false)) {
        
                TransactionHistory::where('id', $txId)->update([
                    'status' => 'pending',
                    'payment_provider' => 'appmobile'
                ]);

            return response()->json([
                'success' => true,
                'message' => 'AppMobile transaction successful',
                'code' => 'APPMOBILE_SUCCESS',
                'data' =>  $this->txData($txId)
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => $response['message'] ?? 'AppMobile transaction failed',
            'code' => 'APPMOBILE_FAILED',
            'data' =>  $this->txData($txId)
        ], 422);
    }

    protected function sendViaSwappr(Request $request, string $currency, string $txId, $recipientAmount)
    {
        $isApi = $request->expectsJson();
        $transaction = TransactionHistory::findOrFail($txId);
        $currency = strtoupper($currency);
        $recipientAmount = (float) ($request->recipient_amount ?? $recipientAmount);

        $recipient = $currency === 'CAD'
            ? [
                'email' => $request->interac_email,
                'first_name' => $request->interac_first_name,
                'last_name' => $request->interac_last_name,
            ]
            : [
                'account_number' => $request->account_number,
                'bank_code' => $request->bank_code,
            ];

        if ($currency === 'CAD' && $request->filled('interac_email')) {
            $payload = [
                'amount_minor' => number_format((float) $recipientAmount * 100, 0, '.', ''),
                'currency' => $currency,
                'method' => 'interac',
                'recipient' => $recipient,
                'merchant_reference' => $transaction->reference,
            ];
        } elseif ($currency === 'NGN') {
            $payload = [
                'amount_minor' => number_format((float) $recipientAmount * 100, 0, '.', ''),
                'currency' => $currency,
                'recipient' => $recipient,
                'sender' => SwapprService::senderInformationFromConfig(),
                'merchant_reference' => $transaction->reference,
            ];
        } else {
            return response()->json([
                'success' => false,
                'message' => "Swappr payouts are not configured for {$currency}.",
                'code' => 'SWAPPR_CURRENCY_UNSUPPORTED',
                'data' => $this->txData($txId),
            ], 422);
        }

        if ($request->filled('sender')) {
            $payload['sender'] = $request->input('sender');
        }

        $transaction->update(['recipient_amount' => $recipientAmount]);
        $beneficiary = Beneficia::where('recipient_id', $transaction->recipient_id)
            ->where('personal_id', $transaction->personal_id)
            ->where('mode', $transaction->mode ?: 'live')
            ->first();

        if ($beneficiary?->swappr_beneficiary_id) {
            $payload['beneficiary_id'] = $beneficiary->swappr_beneficiary_id;
            unset($payload['recipient']);
        }

        $response = app(\App\Services\SwapprService::class)->submitPayout($transaction, $payload, $beneficiary);

        if ($response['success']) {
            return $isApi
                ? response()->json([
                    'success' => true,
                    'message' => $response['message'],
                    'code' => 'SWAPPR_PAYOUT_SUBMITTED',
                    'data' => $this->txData($txId),
                ], 200)
                : redirect()->route('transactionHistory')->with('success', $response['message']);
        }

        if ($response['uncertain'] ?? false) {
            return $isApi
                ? response()->json([
                    'success' => true,
                    'message' => $response['message'],
                    'code' => 'SWAPPR_PAYOUT_PENDING_CONFIRMATION',
                    'data' => $this->txData($txId),
                ], 202)
                : redirect()->route('transactionHistory')->with('success', $response['message']);
        }

        return $isApi
            ? response()->json([
                'success' => false,
                'message' => $response['message'],
                'code' => 'SWAPPR_PAYOUT_FAILED',
                'data' => $this->txData($txId),
            ], 422)
            : back()->with('error', $response['message']);
    }


        protected function sendViaBlaaizInterac(Request $request, $currency, $sendingCurrency, $balance, $txId, $personal,$recipientAmount)
    {
        $isApi = $request->expectsJson();

        Log::info('[Blaaiz Interac] Initiating payout', [
            'amount'       => $recipientAmount,
            'email'        => $request->interac_email,
            'first_name'   => $request->interac_first_name,
            'last_name'    => $request->interac_last_name,
            'currency'     => $currency,
            'tx_id'        => $txId,
            'actor_id'     => $personal->id,
        ]);

        $blaaiz     = app(\App\Services\BlaaizService::class);  // ← ADD THIS
        $customerId = "019ec763-8348-73d5-9bdb-c85b22c6333b";
        $cadWallet = "61c1135d-b5ce-49c8-add9-0717af84e392";

        $payload = [
            'wallet_id'          => $cadWallet,
            'customer_id'        => $customerId,
            'method'             => 'interac',
            'from_currency_id'   => 'CAD',
            'to_currency_id'     => 'CAD',
            'from_amount'        => $recipientAmount,
            'email'              => $request->interac_email,
            'interac_first_name' => $request->interac_first_name,
            'interac_last_name'  => $request->interac_last_name,
        ];

        Log::info('[Blaaiz Interac] Sending payout payload', $payload);

        $response = $blaaiz->payout($payload);

        Log::info('[Blaaiz Interac] Payout response', [
            'success' => $response['success'],
            'status'  => $response['status'],
            'data'    => $response['data'],
        ]);

        if ($response['success']) {
            $transaction = $response['data']['transaction'] ?? [];

            TransactionHistory::where('id', $txId)->update([
                'status'            => 'pending',
                'payment_provider'  => 'blaaiz_interac',
                'order_id'          => $transaction['id']        ?? null,
                'reference' => $transaction['reference'] ?? null,
            ]);

            Log::info('[Blaaiz Interac] Transaction updated', ['tx_id' => $txId]);

            return $isApi
                ? response()->json([
                    'success' => true,
                    'message' => 'Interac payout initiated successfully.',
                    'code'    => 'FLOVIDE_INTERAC_SUCCESS',
                    'data'    => $this->txData($txId),
                ], 200)
                : redirect()->route('transactionHistory')->with('success', 'Interac payout sent successfully!');
        }

        $errorMsg = $response['data']['message']
            ?? $response['data']['error_description']
            ?? 'Blaaiz Interac payout failed.';

        Log::warning('[Blaaiz Interac] Payout failed', [
            'error' => $errorMsg,
            'tx_id' => $txId,
        ]);

        return $isApi
            ? response()->json([
                'success' => false,
                'message' => $errorMsg,
                'code'    => 'FLOVIDE_INTERAC_FAILED',
                'data'    => $this->txData($txId),
            ], 422)
            : back()->with('error', $errorMsg);
    }


    protected function sendViaOhentPay(Request $request, $currency, $sendingCurrency, $balance, $txId, $personal, $recipientAmount)
    {
        $isApi = $request->expectsJson();
        $ohentPay = app(\App\Services\OhentPayService::class);

        $beneficiary = Beneficia::where('recipient_id', $request->recipient_id)
            ->where('personal_id', $personal->id)
            ->first();

        if (! $beneficiary) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found',
                'code' => 'RECIPIENT_NOT_FOUND',
                'data' => null,
            ], 404);
        }

        $registration = app(\App\Services\OhentPayService::class)->registerBeneficiary($beneficiary);

        if (! $registration['success']) {
            Log::error('[SendViaOhentPay] Personal recipient registration failed', [
                'beneficiary_id' => $beneficiary->id,
                'code' => $registration['code'] ?? null,
                'status' => $registration['status'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => $registration['message'] ?? 'Failed to register recipient with OhentPay.',
                'code' => $registration['code'] ?? 'OHENTPAY_RECIPIENT_REGISTRATION_FAILED',
                'data' => null
            ], 422);
        }

        $ohentPayRecipientId = $registration['recipient_id'];

        $ohentPayBalanceId = $ohentPay->resolveBalanceId($currency, $balance->ohentpay_balance_id ?? null);

        if (!$ohentPayBalanceId) {
            return response()->json([
                'success' => false,
                'message' => 'This balance is not linked to OhentPay',
                'code' => 'OHENTPAY_BALANCE_MISSING',
                'data' => null
            ], 422);
        }

        $response = $ohentPay->createTransaction([
            'transaction_type' => 'payment',
            'amount'            => (int) round($request->amount * 100),
            'to_amount'         => (int) round($recipientAmount * 100),
            'balance_id'        => $ohentPayBalanceId,
            'recipient_id'      => $ohentPayRecipientId,
            'order_id'          => 'TXN_' . substr(uniqid(), 0, 10),
            'reference'         => $request->reference ?? 'Payment',
        ]);

        Log::info('[SendViaOhentPay] Personal createTransaction response', ['response' => $response]);

        if ($response['success']) {
            TransactionHistory::where('id', $txId)->update([
                'status' => 'pending',
                'payment_provider' => 'ohentpay',
                'order_id' => data_get($response, 'data.order_id'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'flovide transaction successful',
                'code' => 'FLOVIDE_SUCCESS',
                'data' => $this->txData($txId)
            ], 200);
        }

        $errorMessage = data_get($response, 'data.message', 'OhentPay transaction failed');

        return response()->json([
            'success' => false,
            'message' => $errorMessage,
            'code' => 'FLOVIDE_FAILED',
            'data' => $this->txData($txId)
        ], 422);
    }

    protected function sendTransactionEmail(Request $request, $balance, $reference = null)
    {
     $user = auth('personal-api')->user();

        $rateParts = preg_split('/\s+/', trim((string) $request->exchange_rate));
        $sendingCurrency = strtoupper($rateParts[1] ?? 'NGN');
        $recipientCurrency = strtoupper($rateParts[4] ?? 'NGN');

        $data = [
            'name' => $user->business_name ?? $user->name,
            'amount_sent' => number_format((float) $request->amount, 2),
            'recipient_amount' => number_format((float) $request->recipient_amount, 2),
            'fee' => number_format((float) ($request->transfer_fee ?? 0), 2),
            'total_amount' => number_format((float) $request->total_amount, 2),
            'current_balance' => number_format((float) $balance->amount, 2),
            'sending_currency' => $sendingCurrency,
            'recipient_currency' => $recipientCurrency,
            'reference' => $reference ?? ($request->reference ?? 'N/A'),
        ];

        Mail::to($user->email)->send(new TransactionSentMail($data));
    }


        private function txData(string $txId): array
    {
        $tx = TransactionHistory::findOrFail($txId);

        return [
            'id' => (string) $tx->id,
            'reference' => $tx->reference,
            'order_id' => $tx->order_id,
            'status' => $tx->status,
            'method' => $tx->method,
            'type'  => $tx->type,
            'amount' => (float) $tx->amount,
            'total_amount' => (float) $tx->total_amount,
            'fees' => (float) ($tx->fees ?? 0),
            'currency' => $tx->currency,
            'to_currency' => $tx->to_currency,
            'recipient_amount' => (float) ($tx->recipient_amount ?? 0),
            'payment_provider' => 'Flovide',
            'recipient_account_name' => $tx->recipient_account_name,
            'recipient_account_number' => $tx->recipient_account_number,
            'interac_email'      => $tx->interac_email      ?? null,
            'interac_first_name' => $tx->interac_first_name ?? null,
            'interac_last_name'  => $tx->interac_last_name  ?? null,
            'created_at' => optional($tx->created_at)->toIso8601String(),
        ];
    }


// public function exchangeSubmit(Request $request)
// {
//     $request->validate([
//         'from_currency' => 'required|string',
//         'to_currency' => 'required|string',
//         'amount' => 'required|numeric|min:1',
//     ]);

//     $user = auth('personal-api')->user();

//     $from = strtoupper($request->from_currency);
//     $to = strtoupper($request->to_currency);
//     $amount = (float) $request->amount;

//     if ($from === $to) {
//         return $request->expectsJson()
//             ? response()->json([
//                 'success' => false,
//                 'message' => 'From and To currency cannot be the same.',
//                 'code' => 'SAME_CURRENCY',
//                 'data' => null
//             ], 422)
//             : back()->withErrors(['amount' => 'From and To currency cannot be the same.']);
//     }

//     $fromBalance = Balance::where('personal_id', $user->id)->where('currency', $from)->first();
//     $toBalance = Balance::where('personal_id', $user->id)->where('currency', $to)->first();

//     if (!$fromBalance || !$toBalance) {
//         return $request->expectsJson()
//             ? response()->json([
//                 'success' => false,
//                 'message' => 'Invalid wallet selection.',
//                 'code' => 'INVALID_WALLET',
//                 'data' => null
//             ], 422)
//             : back()->withErrors(['amount' => 'Invalid wallet selection.']);
//     }

//     if ($fromBalance->amount < $amount) {
//         return $request->expectsJson()
//             ? response()->json([
//                 'success' => false,
//                 'message' => 'Insufficient balance.',
//                 'code' => 'INSUFFICIENT_BALANCE',
//                 'data' => null
//             ], 422)
//             : back()->withErrors(['amount' => 'Insufficient balance.']);
//     }

//     $rate = ExchangeRate::whereHas('fromCurrency', fn($q) => $q->where('code', $from))
//         ->whereHas('toCurrency', fn($q) => $q->where('code', $to))
//         ->first();

//     if (!$rate) {
//         return $request->expectsJson()
//             ? response()->json([
//                 'success' => false,
//                 'message' => 'Rate not found.',
//                 'code' => 'RATE_NOT_FOUND',
//                 'data' => null
//             ], 422)
//             : back()->withErrors(['amount' => 'Rate not found.']);
//     }

//     $converted = $amount * $rate->rate;

//     $fromBalance->amount -= $amount;
//     $fromBalance->save();

//     $toBalance->amount += $converted;
//     $toBalance->save();

//     $tx = TransactionHistory::create([
//         'amount' => $amount,
//         'currency' => $from,
//         'balance_id' => $fromBalance->id,
//         'status' => 'success',
//         // 'method' => 'exchange',
//         'type'  => 'Swap',
//         'method' => 'Swap ' . $from . ' to ' . $to,
//         'reference' => 'ref-' . Str::uuid(),
//         'personal_id' => $user->id,
//         'recipient_country' => strtoupper(substr($to, 0, 2)),
//         'sender' => $user->business_name ?? $user->name,
//         'recipient_account_number' => $from,
//         'recipient_account_name' => $user->business_name ?? $user->name,
//         'to_currency' => $to,
//         'recipient_amount' => $converted,
//         'exchange_rate' => $rate->rate,
//     ]);

//     $this->sendExchangeEmail($user, $from, $to, $amount, $converted, $fromBalance->amount);

//     $balances = Balance::where('personal_id', $user->id)
//         ->get()
//         ->map(function ($balance) {
//             return [
//                 'id' => $balance->id,
//                 'currency' => $balance->currency,
//                 'amount' => $balance->amount,
//             ];
//         })
//         ->values();

//     $transaction = [
//         'id' => $tx->id,
//         'reference' => $tx->reference,
//         'status' => $tx->status,
//         'method' => $tx->method,
//         'amount' => $tx->amount,
//         'currency' => $tx->currency,
//         'to_currency' => $tx->to_currency,
//         'recipient_amount' => $tx->recipient_amount,
//         'exchange_rate' => $tx->exchange_rate,
//         'sender' => $tx->sender,
//         'recipient_account_number' => $tx->recipient_account_number,
//         'recipient_account_name' => $tx->recipient_account_name,
//         'created_at' => $tx->created_at->format('Y-m-d H:i:s'),
//     ];

//     return $request->expectsJson()
//         ? response()->json([
//             'success' => true,
//             'message' => 'Exchange completed successfully!',
//             'code' => 'EXCHANGE_SUCCESS',
//             'data' => [
//                 'from_currency' => $from,
//                 'to_currency' => $to,
//                 'amount' => $amount,
//                 'converted' => $converted,
//                 'reference' => $tx->reference,
//                 'method' => $tx->method,
//                 'balances' => $balances,
//                 'transaction' => $transaction,
//             ]
//         ], 200)
//         : back()->with('success', 'Exchange completed successfully!');
// }
// protected function sendExchangeEmail($user, $from, $to, $amount, $converted, $currentBalance)
// {
//     $data = [
//         'name' => $user->name ?? 'Customer',
//         'amount_sent' => number_format((float) $amount, 2),
//         'recipient_amount' => number_format((float) $converted, 2),
//         'fee' => number_format((float) 0, 2),
//         'total_amount' => number_format((float) $amount, 2),
//         'current_balance' => number_format((float) $currentBalance, 2),
//         'sending_currency' => $from,
//         'recipient_currency' => $to,
//         'reference' => 'Exchange',
//     ];

//     Mail::to($user->email)->send(new TransactionSentMail($data));
// }
public function exchangeSubmit(Request $request)
{
    $request->validate([
        'from_currency' => 'required|string',
        'to_currency' => 'required|string',
        'amount' => 'required|numeric|min:1',
    ]);

    $user = auth('personal-api')->user();

    $from = strtoupper($request->from_currency);
    $to = strtoupper($request->to_currency);
    $amount = (float) $request->amount;

    if ($from === $to) {
        return $request->expectsJson()
            ? response()->json([
                'success' => false,
                'message' => 'From and To currency cannot be the same.',
                'code' => 'SAME_CURRENCY',
                'data' => null
            ], 422)
            : back()->withErrors(['amount' => 'From and To currency cannot be the same.']);
    }

    $fromBalance = Balance::where('personal_id', $user->id)->where('currency', $from)->first();
    $toBalance = Balance::where('personal_id', $user->id)->where('currency', $to)->first();

     if ($fromBalance->is_locked) {
        return response()->json(['success'=>false,'message'=>'This balance is locked and cannot be used for payouts.','code'=>'BALANCE_LOCKED','data'=>null],422);
    }

    if (!$fromBalance || !$toBalance) {
        return $request->expectsJson()
            ? response()->json([
                'success' => false,
                'message' => 'Invalid wallet selection.',
                'code' => 'INVALID_WALLET',
                'data' => null
            ], 422)
            : back()->withErrors(['amount' => 'Invalid wallet selection.']);
    }

    if ($fromBalance->availableAmount() < $amount) {
        return $request->expectsJson()
            ? response()->json([
                'success' => false,
                'message' => 'Insufficient balance.',
                'code' => 'INSUFFICIENT_BALANCE',
                'data' => null
            ], 422)
            : back()->withErrors(['amount' => 'Insufficient balance.']);
    }

    $rate = ExchangeRate::whereHas('fromCurrency', fn($q) => $q->where('code', $from))
        ->whereHas('toCurrency', fn($q) => $q->where('code', $to))
        ->first();

    if (!$rate) {
        return $request->expectsJson()
            ? response()->json([
                'success' => false,
                'message' => 'Rate not found.',
                'code' => 'RATE_NOT_FOUND',
                'data' => null
            ], 422)
            : back()->withErrors(['amount' => 'Rate not found.']);
    }

    $converted = $amount * $rate->rate;

    $fromBalance->amount -= $amount;
    $fromBalance->save();

    $toBalance->amount += $converted;
    $toBalance->save();

    $tx = TransactionHistory::create([
        'amount' => $amount,
        'currency' => $from,
        'balance_id' => $fromBalance->id,
        'status' => 'success',
        // 'method' => 'exchange',
        'type'  => 'Swap',
        'method' => 'Swap ' . $from . ' to ' . $to,
        'reference' => 'ref-' . Str::uuid(),
        'personal_id' => $user->id,
        'recipient_country' => strtoupper(substr($to, 0, 2)),
        'sender' => $user->business_name ?? $user->name,
        'recipient_account_number' => $from,
        'recipient_account_name' => $user->business_name ?? $user->name,
        'to_currency' => $to,
        'recipient_amount' => $converted,
        'exchange_rate' => $rate->rate,
    ]);

    $this->sendExchangeEmail($user, $from, $to, $amount, $converted, $fromBalance->amount);
    $this->sendExchangeNotification($user, $from, $to, $amount, $converted);

    $balances = Balance::where('personal_id', $user->id)
        ->get()
        ->map(function ($balance) {
            return [
                'id' => $balance->id,
                'currency' => $balance->currency,
                'amount' => $balance->amount,
            ];
        })
        ->values();

    $transaction = [
        'id' => $tx->id,
        'reference' => $tx->reference,
        'status' => $tx->status,
        'method' => $tx->method,
        'amount' => $tx->amount,
        'currency' => $tx->currency,
        'to_currency' => $tx->to_currency,
        'recipient_amount' => $tx->recipient_amount,
        'exchange_rate' => $tx->exchange_rate,
        'sender' => $tx->sender,
        'recipient_account_number' => $tx->recipient_account_number,
        'recipient_account_name' => $tx->recipient_account_name,
        'created_at' => $tx->created_at->format('Y-m-d H:i:s'),
    ];

    return $request->expectsJson()
        ? response()->json([
            'success' => true,
            'message' => 'Exchange completed successfully!',
            'code' => 'EXCHANGE_SUCCESS',
            'data' => [
                'from_currency' => $from,
                'to_currency' => $to,
                'amount' => $amount,
                'converted' => $converted,
                'reference' => $tx->reference,
                'method' => $tx->method,
                'balances' => $balances,
                'transaction' => $transaction,
            ]
        ], 200)
        : back()->with('success', 'Exchange completed successfully!');
}

protected function sendExchangeEmail($user, $from, $to, $amount, $converted, $currentBalance)
{
    $data = [
        'name' => $user->name ?? 'Customer',
        'amount_sent' => number_format((float) $amount, 2),
        'recipient_amount' => number_format((float) $converted, 2),
        'fee' => number_format((float) 0, 2),
        'total_amount' => number_format((float) $amount, 2),
        'current_balance' => number_format((float) $currentBalance, 2),
        'sending_currency' => $from,
        'recipient_currency' => $to,
        'reference' => 'Exchange',
    ];

    Mail::to($user->email)->send(new TransactionSentMail($data));
}

protected function sendExchangeNotification($user, string $from, string $to, float $amount, float $converted): void
{
    $title = 'Exchange Successful';
    $body  = "You swapped {$from} " . number_format($amount, 2) . " to {$to} " . number_format($converted, 2) . ".";

    // ── Push notification (device token required) ──────────────────────────
    if (!empty($user->device_token)) {
        try {
            $firebase = app(FirebaseNotificationService::class);

            $firebase->sendToToken($user->device_token, $title, $body, [
                'type' => 'exchange',
                'from_currency' => $from,
                'to_currency' => $to,
                'amount' => (string) $amount,
                'converted' => (string) $converted,
            ]);

            Log::info('[Exchange] Personal push notification sent', ['personal_id' => $user->id]);

        } catch (\Throwable $e) {
            Log::warning('[Exchange] Personal push notification failed', [
                'personal_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    // ── In-app / DB notification (always sent, no device token needed) ─────
    try {
        $user->notify(new GeneralNotification($title, $body));

        Log::info('[Exchange] Personal GeneralNotification sent', ['personal_id' => $user->id]);

    } catch (\Throwable $e) {
        Log::warning('[Exchange] Personal GeneralNotification failed', [
            'personal_id' => $user->id,
            'error' => $e->getMessage(),
        ]);
    }
}



}
