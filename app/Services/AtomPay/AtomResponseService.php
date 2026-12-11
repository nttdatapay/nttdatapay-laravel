<?php

namespace App\Services\AtomPay;

class AtomResponseService
{
    public function __construct(private readonly AtomGcmCryptoService $crypto)
    {
    }

    /**
     * @return array{success: bool, statusCode: ?string, merchTxnId: ?string, merchTxnDate: ?string, bankTxnId: ?string, raw: array}
     */
    public function process(string $encData, string $respEncKey): array
    {
        $decData = $this->crypto->decrypt($encData, $respEncKey);
        $jsonData = json_decode($decData, true) ?? [];

        $instrument = $jsonData['payInstrument'] ?? [];
        $statusCode = $instrument['responseDetails']['statusCode'] ?? null;

        return [
            'success' => $statusCode === 'OTS0000',
            'statusCode' => $statusCode,
            'merchTxnId' => $instrument['merchDetails']['merchTxnId'] ?? null,
            'merchTxnDate' => $instrument['merchDetails']['merchTxnDate'] ?? null,
            'bankTxnId' => $instrument['payModeSpecificData']['bankDetails']['bankTxnId'] ?? null,
            'raw' => $jsonData,
        ];
    }
}
