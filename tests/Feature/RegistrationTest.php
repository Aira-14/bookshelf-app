<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ユーザー登録画面を表示できる
     */
    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
    }

    /**
     * ユーザーを新規登録できる
     */
    public function test_new_users_can_register(): void
    {
        $payload = [
            'name' => 'テストユーザー',
            'email' => 'testuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $payload);

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'name' => 'テストユーザー',
            'email' => 'testuser@example.com',
        ]);

        $user = User::where('email', 'testuser@example.com')->first();
        $this->assertTrue(Hash::check('password123', $user->password));

        $response->assertRedirect('/');
    }

    /**
     * 必須項目が欠けている場合はバリデーションエラーになる
     */
    public function test_registration_fails_validation_when_required_fields_are_missing(): void
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'password',
        ]);
        $this->assertGuest();
    }

    /**
     * メールアドレスが重複している・不正な形式の場合はエラーになる
     */
    public function test_registration_fails_when_email_is_invalid_or_already_exists(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        // 重複メールアドレス
        $responseDuplicate = $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $responseDuplicate->assertSessionHasErrors(['email']);

        // 不正な形式のメールアドレス
        $responseInvalid = $this->post('/register', [
            'name' => 'テスト太郎',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $responseInvalid->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    /**
     * パスワード確認が一致しない場合はエラーになる
     */
    public function test_registration_fails_when_password_confirmation_does_not_match(): void
    {
        $payload = [
            'name' => 'テスト太郎',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different_password',
        ];

        $response = $this->post('/register', $payload);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    /**
     * パスワードが文字数制限未満（例: 8文字未満）の場合はエラーになる
     */
    public function test_registration_fails_when_password_is_too_short(): void
    {
        $payload = [
            'name' => 'テスト太郎',
            'email' => 'test@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ];

        $response = $this->post('/register', $payload);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    /**
     * 名前が255文字を超える場合はエラーになる
     */
    public function test_registration_fails_when_name_exceeds_max_length(): void
    {
        $payload = [
            'name' => str_repeat('a', 256), // 255文字超過
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $payload);

        $response->assertSessionHasErrors(['name']);
        $this->assertGuest();
    }
}
