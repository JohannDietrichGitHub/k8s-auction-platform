<?php

namespace Tests\Unit;

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Garantit un secret JWT en environnement de test
        Config::set('jwt.secret', env('JWT_SECRET', 'unit-test-jwt-secret'));

        // Nettoyage MongoDB entre les tests
        RefreshToken::query()->delete();
        User::query()->delete();

        // Évite les faux négatifs liés au throttling
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_register_returns_201_and_sets_jwt_and_refresh_cookies(): void
    {
        $email = 'alice.register@example.com';

        $response = $this->postJson('/api/users/register', [
            'name' => 'AliceTest',
            'email' => $email,
            'password' => 'Password!123',
            'password_confirmation' => 'Password!123',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => ['name', 'email'],
            ])
            ->assertJsonPath('user.email', $email)
            ->assertCookie('auth_token')
            ->assertCookie('refresh_token');

        $authCookie = $response->getCookie('auth_token', false);
        $refreshCookie = $response->getCookie('refresh_token', false);

        $this->assertNotNull($authCookie);
        $this->assertNotNull($refreshCookie);
        $this->assertMatchesRegularExpression('/^[^.]+\.[^.]+\.[^.]+$/', (string) $authCookie->getValue());
        $this->assertEquals(1, RefreshToken::query()->count());
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::create([
            'name' => 'Bob',
            'email' => 'bob.invalid@example.com',
            'password' => Hash::make('Password!123'),
        ]);

        $response = $this->postJson('/api/users/login', [
            'email' => 'bob.invalid@example.com',
            'password' => 'WrongPassword!123',
        ]);

        $response
            ->assertStatus(401)
            ->assertJson([
                'message' => 'Identifiants invalides',
            ]);
    }

    public function test_login_success_sets_auth_and_refresh_cookies_and_persists_refresh_token(): void
    {
        User::create([
            'name' => 'Carol',
            'email' => 'carol.login@example.com',
            'password' => Hash::make('Password!123'),
        ]);

        $response = $this->postJson('/api/users/login', [
            'email' => 'carol.login@example.com',
            'password' => 'Password!123',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Connecté',
            ])
            ->assertCookie('auth_token')
            ->assertCookie('refresh_token');

        $refreshCookie = $response->getCookie('refresh_token', false);

        $this->assertNotNull($refreshCookie);
        $this->assertNotNull(RefreshToken::where('token_hash', hash('sha256', (string) $refreshCookie->getValue()))->first());
    }

    public function test_refresh_returns_401_when_refresh_cookie_is_missing(): void
    {
        $response = $this->postJson('/api/users/refresh');

        $response
            ->assertStatus(401)
            ->assertJson([
                'message' => 'Refresh token manquant',
            ]);
    }

    public function test_refresh_rotates_refresh_token_and_returns_new_jwt_cookie(): void
    {
        $email = 'dave.refresh@example.com';

        $registerResponse = $this->postJson('/api/users/register', [
            'name' => 'DaveTest',
            'email' => $email,
            'password' => 'Password!123',
            'password_confirmation' => 'Password!123',
        ]);

        $oldRefreshCookie = $registerResponse->getCookie('refresh_token', false);
        $oldRefreshToken = (string) optional($oldRefreshCookie)->getValue();

        $this->assertNotEmpty($oldRefreshToken);
        $this->assertNotNull(RefreshToken::where('token_hash', hash('sha256', $oldRefreshToken))->first());

        $refreshResponse = $this
            ->withCredentials()
            ->withUnencryptedCookie('refresh_token', $oldRefreshToken)
            ->postJson('/api/users/refresh');

        $refreshResponse
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'user' => ['name', 'email'],
            ])
            ->assertJsonPath('user.email', $email)
            ->assertCookie('auth_token')
            ->assertCookie('refresh_token');

        $newRefreshCookie = $refreshResponse->getCookie('refresh_token', false);
        $newRefreshToken = (string) optional($newRefreshCookie)->getValue();

        $this->assertNotEquals($oldRefreshToken, $newRefreshToken);
        $this->assertNull(RefreshToken::where('token_hash', hash('sha256', $oldRefreshToken))->first());
        $this->assertNotNull(RefreshToken::where('token_hash', hash('sha256', $newRefreshToken))->first());
    }

    public function test_logout_deletes_refresh_token_and_expires_auth_cookies(): void
    {
        $registerResponse = $this->postJson('/api/users/register', [
            'name' => 'EveTest',
            'email' => 'eve.logout@example.com',
            'password' => 'Password!123',
            'password_confirmation' => 'Password!123',
        ]);

        $refreshToken = (string) optional($registerResponse->getCookie('refresh_token', false))->getValue();

        $this->assertNotEmpty($refreshToken);
        $this->assertNotNull(RefreshToken::where('token_hash', hash('sha256', $refreshToken))->first());

        $logoutResponse = $this
            ->withCredentials()
            ->withUnencryptedCookie('refresh_token', $refreshToken)
            ->postJson('/api/users/logout');

        $logoutResponse
            ->assertOk()
            ->assertJson([
                'message' => 'Déconnecté',
            ])
            ->assertCookieExpired('auth_token')
            ->assertCookieExpired('refresh_token');

        $this->assertNull(RefreshToken::where('token_hash', hash('sha256', $refreshToken))->first());
    }
}
