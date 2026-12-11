<?php

namespace Tests\Feature;

use App\Services\AtomPay\AtomGcmCryptoService;
use App\Services\AtomPay\AtomPayService;
use Mockery;
use Tests\TestCase;

class PayControllerTest extends TestCase
{
    public function test_pay_page_renders_with_token_id(): void
    {
        $this->mock(AtomPayService::class, function ($mock) {
            $mock->shouldReceive('requestTokenId')->once()->andReturn('TEST-ATOM-TOKEN-ID');
            $mock->shouldReceive('getLastRequestPayload')->once()->andReturn(['payInstrument' => ['merchDetails' => ['merchTxnId' => 'TXN-1']]]);
        });

        $response = $this->get('/pay');

        $response->assertStatus(200);
        $response->assertSee('TEST-ATOM-TOKEN-ID');
        $response->assertSee('TXN-1');
    }

    public function test_pay_page_aborts_with_generic_message_on_failure(): void
    {
        $this->mock(AtomPayService::class, function ($mock) {
            $mock->shouldReceive('requestTokenId')->once()->andThrow(new \RuntimeException('secret-key-should-not-leak'));
        });

        $response = $this->get('/pay');

        $response->assertStatus(500);
        $response->assertDontSee('secret-key-should-not-leak');
    }

    public function test_response_endpoint_renders_decrypted_transaction_details(): void
    {
        $crypto = new AtomGcmCryptoService();
        $responseKey = base64_encode(str_repeat('A', 32));
        config(['atompay.resp_enc_key' => $responseKey]);

        $plaintext = json_encode([
            'payInstrument' => [
                'responseDetails' => ['statusCode' => 'OTS0000'],
                'merchDetails' => ['merchTxnId' => 'TXN123', 'merchTxnDate' => '2026-12-10 10:00:00'],
                'payModeSpecificData' => ['bankDetails' => ['bankTxnId' => 'BANK456']],
            ],
        ]);

        $encData = $crypto->encrypt($plaintext, $responseKey);

        $response = $this->post('/response', ['encData' => $encData]);

        $response->assertStatus(200);
        $response->assertSee('TXN123');
        $response->assertSee('BANK456');
        $response->assertSee('Transaction Successful');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
