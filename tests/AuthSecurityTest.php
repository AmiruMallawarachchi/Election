<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/utils/Security.php';
require_once __DIR__ . '/../src/middleware/CSRF.php';

class AuthSecurityTest extends TestCase {
    public function testBruteForceProtection() {
        $security = new Security();
        $this->assertIsBool($security->isBruteForce('123456789V', '127.0.0.1'));
    }
    public function testOTPGeneration() {
        $security = new Security();
        $otp = $security->generateOTP('987654321V', 'voter_login');
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $otp);
    }
    public function testCSRFToken() {
        $csrf = new CSRF();
        $token = $csrf->generateToken();
        $this->assertEquals(64, strlen($token));
        $this->assertTrue($csrf->validateToken($token));
    }
    public function testPasswordHashing() {
        $security = new Security();
        $hash = $security->hashPassword('test123');
        $this->assertEquals(64, strlen($hash));
        $this->assertNotEquals($hash, $security->hashPassword('different'));
    }
} 