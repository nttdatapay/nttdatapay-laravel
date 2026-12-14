<?php

namespace Tests\Unit;

use App\Services\AtomPay\AtomGcmCryptoService;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class AtomGcmCryptoServiceTest extends TestCase
{
    public function test_encrypt_decrypt_round_trip_with_base64_32_byte_key(): void
    {
        $service = new AtomGcmCryptoService();
        $key = base64_encode(random_bytes(32));
        $plaintext = '{"payInstrument":{"headDetails":{"api":"ORDER_API"}}}';

        $encrypted = $service->encrypt($plaintext, $key);
        $decrypted = $service->decrypt($encrypted, $key);

        $this->assertSame($plaintext, $decrypted);
    }

    public function test_encrypt_rejects_key_that_is_not_32_bytes_after_base64_decode(): void
    {
        $service = new AtomGcmCryptoService();
        $shortKey = base64_encode('too-short');

        $this->expectException(RuntimeException::class);
        $service->encrypt('plaintext', $shortKey);
    }

    public function test_decrypt_fails_with_wrong_key(): void
    {
        $service = new AtomGcmCryptoService();
        $key = base64_encode(random_bytes(32));
        $wrongKey = base64_encode(random_bytes(32));

        $encrypted = $service->encrypt('plaintext', $key);

        $this->expectException(RuntimeException::class);
        $service->decrypt($encrypted, $wrongKey);
    }
}
