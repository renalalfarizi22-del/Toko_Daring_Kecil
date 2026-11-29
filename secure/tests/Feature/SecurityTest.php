<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Services\AddressCipher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_password_hashing_uses_unique_salts_and_enforces_min_length(): void
    {
        $pelangganA = User::where('username', 'pelanggan_a')->firstOrFail();
        $pelangganB = User::where('username', 'pelanggan_b')->firstOrFail();

        $this->assertStringStartsWith('$2y$', $pelangganA->password_hash);
        $this->assertStringStartsWith('$2y$', $pelangganB->password_hash);
        $this->assertNotSame($pelangganA->password_hash, $pelangganB->password_hash);
        $this->assertTrue(Hash::check('Pelanggan123!', $pelangganA->password_hash));
        $this->assertTrue(Hash::check('Pelanggan123!', $pelangganB->password_hash));

        $shortPasswordResponse = $this->post('/register', [
            'username' => 'user_pendek',
            'email' => 'pendek@tokoaman.local',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ]);
        $shortPasswordResponse->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['username' => 'user_pendek']);

        $validResponse = $this->post('/register', [
            'username' => 'user_aman',
            'email' => 'user_aman@tokoaman.local',
            'password' => 'AmanSekali123!',
            'password_confirmation' => 'AmanSekali123!',
        ]);
        $validResponse->assertRedirect(route('home'));
        $created = User::where('username', 'user_aman')->firstOrFail();
        $this->assertSame('customer', $created->role);
        $this->assertStringStartsWith('$2y$', $created->password_hash);
    }

    public function test_shipping_address_is_encrypted_in_db_and_decrypted_for_owner_and_admin(): void
    {
        $pelangganA = User::where('username', 'pelanggan_a')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();
        $plaintextAddress = 'Jl. Rahasia Terenkripsi No. 99, Surabaya';

        $createResponse = $this->actingAs($pelangganA)->post('/pesanan/buat', [
            'product_id' => 1,
            'quantity' => 1,
            'shipping_address' => $plaintextAddress,
            'note' => 'Kirim aman',
        ]);
        $createResponse->assertRedirect();

        $order = Order::orderBy('id', 'desc')->firstOrFail();
        $this->assertStringNotContainsString('Rahasia', $order->shipping_address_enc);
        $this->assertStringNotContainsString('Surabaya', $order->shipping_address_enc);
        $this->assertSame($plaintextAddress, AddressCipher::decrypt($order->shipping_address_enc));

        $c1 = AddressCipher::encrypt($plaintextAddress);
        $c2 = AddressCipher::encrypt($plaintextAddress);
        $this->assertNotSame($c1, $c2);

        $tampered = $c1;
        $tampered[strlen($tampered) - 1] = chr(ord($tampered[strlen($tampered) - 1]) ^ 0xFF);
        $this->expectException(RuntimeException::class);
        AddressCipher::decrypt($tampered);
    }

    public function test_owner_and_admin_can_view_decrypted_shipping_address(): void
    {
        $pelangganB = User::where('username', 'pelanggan_b')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $ownerResponse = $this->actingAs($pelangganB)->get('/pesanan/5');
        $ownerResponse->assertStatus(200);
        $ownerResponse->assertSee('Jl. Kenanga No. 45, Bandung');

        $adminResponse = $this->actingAs($admin)->get('/pesanan/5');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Jl. Kenanga No. 45, Bandung');
    }

    public function test_sqli_fails_on_login_and_search_and_admin_routes_are_protected(): void
    {
        $loginSqli = $this->post('/login', [
            'username' => "' OR '1'='1",
            'password' => 'password_salah',
        ]);
        $loginSqli->assertSessionHasErrors('username');
        $this->assertGuest();

        $searchSqli = $this->get('/produk?q=' . urlencode("' OR '1'='1"));
        $searchSqli->assertStatus(200);
        $searchSqli->assertDontSee('Kopi Arabika Gayo 250g');

        $unionSqli = $this->get('/produk?q=' . urlencode("zzz' UNION SELECT id, username, email, 0, 0 FROM users --"));
        $unionSqli->assertStatus(200);
        $unionSqli->assertDontSee('pelanggan_b');

        $pelangganA = User::where('username', 'pelanggan_a')->firstOrFail();
        $this->actingAs($pelangganA)->get('/admin/produk')->assertStatus(403);
    }

    public function test_xss_is_escaped_and_security_headers_are_present(): void
    {
        $pelangganA = User::where('username', 'pelanggan_a')->firstOrFail();
        $payload = "<script>alert('XSS')</script>";

        $createResponse = $this->actingAs($pelangganA)->post('/pesanan/buat', [
            'product_id' => 1,
            'quantity' => 1,
            'shipping_address' => 'Jl. Anti XSS No. 1',
            'note' => $payload,
        ]);

        $detailResponse = $this->actingAs($pelangganA)->get($createResponse->headers->get('Location'));
        $detailResponse->assertStatus(200);
        $detailResponse->assertDontSee($payload, false);
        $detailResponse->assertSee('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', false);
        $detailResponse->assertHeader('Content-Security-Policy', "default-src 'self'; script-src 'self'; object-src 'none'");
        $detailResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $detailResponse->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_idor_returns_403_logout_invalidates_session_and_cookie_flags_are_secure(): void
    {
        $pelangganA = User::where('username', 'pelanggan_a')->firstOrFail();

        $this->actingAs($pelangganA)->get('/pesanan/5')->assertStatus(403);
        $this->actingAs($pelangganA)->get('/pesanan/5/edit')->assertStatus(403);
        $this->actingAs($pelangganA)->post('/pesanan/5/batal')->assertStatus(403);

        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));

        $loginResponse = $this->post('/login', [
            'username' => 'pelanggan_a',
            'password' => 'Pelanggan123!',
        ]);
        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($pelangganA);

        $this->actingAs($pelangganA)->get('/pesanan')->assertStatus(200);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/pesanan')->assertRedirect(route('login'));
    }
}
