<?php

namespace App\Http\Controllers;

use App\Services\AtomPay\AtomPayService;
use App\Services\AtomPay\AtomResponseService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PayController extends Controller
{
    public function __construct(
        private readonly AtomPayService $atomPayService,
        private readonly AtomResponseService $atomResponseService,
    ) {
    }

    public function index(): View
    {
        $payData = [
            'login' => config('atompay.merch_id'),
            'clientSecret' => config('atompay.client_secret'),
            'amount' => config('atompay.default_amount'),
            'prod_id' => config('atompay.product'),
            'txnId' => uniqid(),
            'date' => now()->format('Y-m-d H:i:s'),
            'oauthUrl' => config('atompay.oauth_url'),
            'orderUrl' => config('atompay.order_url'),
            'reqEncKey' => config('atompay.req_enc_key'),
            'respEncKey' => config('atompay.resp_enc_key'),
            'email' => config('atompay.cust_email'),
            'mobile' => config('atompay.cust_mobile'),
            'custAccNo' => config('atompay.cust_acc_no'),
            'txnCurrency' => config('atompay.txn_currency'),
            'return_url' => config('atompay.return_url'),
            'udf1' => config('atompay.udf1'),
            'udf2' => config('atompay.udf2'),
            'udf3' => config('atompay.udf3'),
            'udf4' => config('atompay.udf4'),
            'udf5' => config('atompay.udf5'),
            'cacertPath' => config('atompay.cacert_path'),
        ];

        try {
            $atomTokenId = $this->atomPayService->requestTokenId($payData);
        } catch (Throwable $e) {
            report($e);
            abort(500, 'Unable to initiate the payment request. Please try again later.');
        }

        $requestJson = json_encode(
            $this->atomPayService->getLastRequestPayload(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        return view('atompay')
            ->with('data', $payData)
            ->with('atomTokenId', $atomTokenId)
            ->with('requestJson', $requestJson);
    }

    public function response(Request $request): View
    {
        $encData = $request->input('encData', '');

        try {
            $result = $this->atomResponseService->process($encData, config('atompay.resp_enc_key'));
        } catch (Throwable $e) {
            report($e);
            abort(500, 'Unable to process the payment response. Please try again later.');
        }

        $responseJson = json_encode(
            $result['raw'] ?? null,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        return view('atompay-response')
            ->with('result', $result)
            ->with('responseJson', $responseJson);
    }
}
