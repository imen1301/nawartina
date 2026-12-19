<?php
namespace Tests\Unit;
use App\Support\{Money, Totp};
use PHPUnit\Framework\TestCase;

class SupportTest extends TestCase {
    public function test_totp_matches_rfc6238_vectors(): void {
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ'; // "12345678901234567890"
        $this->assertSame('94287082', Totp::code($secret, 59, 8));
        $this->assertSame('07081804', Totp::code($secret, 1111111109, 8));
        $this->assertSame('287082', Totp::code($secret, 59, 6));
    }
    public function test_totp_verify_accepts_current_code_and_rejects_wrong(): void {
        $s = Totp::secret();
        $this->assertTrue(Totp::verify($s, Totp::code($s)));
        $this->assertFalse(Totp::verify($s, '000000') && Totp::verify($s, '000001') && Totp::verify($s, '000002'));
        $this->assertFalse(Totp::verify($s, 'abcdef'));
    }
    public function test_money_format(): void {
        $this->assertSame('250 DT', Money::fmt(250));
        $this->assertSame('89,90 DT', Money::fmt(89.9));
        $this->assertSame('1 234,50 DT', Money::fmt(1234.5));
    }
}
