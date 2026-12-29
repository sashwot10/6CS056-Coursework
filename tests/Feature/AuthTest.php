<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The tests do not need the built CSS and JavaScript.
        $this->withoutVite();
    }

    public function test_guest_can_see_the_register_and_login_pages(): void
    {
        $this->get(route('register'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    public function test_guest_is_sent_from_the_account_page_to_login(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
    }

    public function test_guest_can_register_and_the_password_is_hashed(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Asha Gurung',
            'email' => 'asha@example.com',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ]);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticated();
        $this->assertTrue(Hash::check('secret-pass', User::sole()->password));
    }

    public function test_register_errors_keep_typed_values_but_not_passwords(): void
    {
        User::factory()->create(['email' => 'asha@example.com']);

        $response = $this->from(route('register'))->post(route('register'), [
            'name' => 'Asha Gurung',
            'email' => 'asha@example.com',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertSame('Asha Gurung', session()->getOldInput('name'));
        $this->assertNull(session()->getOldInput('password'));
        $this->assertNull(session()->getOldInput('password_confirmation'));
        $this->assertGuest();
    }

    public function test_user_can_log_in_and_gets_a_new_session_id(): void
    {
        $user = User::factory()->create();
        $this->get(route('login'));
        $oldId = session()->getId();

        $response = $this->post(route('login'), ['email' => $user->email, 'password' => 'password']);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldId, session()->getId());
    }

    public function test_user_returns_to_the_page_they_wanted_after_login(): void
    {
        $user = User::factory()->create();
        $this->get(route('account'));

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('account'));
    }

    public function test_wrong_password_shows_an_error(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong']);

        $response->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
        $this->assertSame($user->email, session()->getOldInput('email'));
        $this->assertNull(session()->getOldInput('password'));
        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failed_tries(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertStringStartsWith('Too many login attempts.', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_account_page_shows_the_name_and_a_logout_button(): void
    {
        $user = User::factory()->create(['name' => 'Asha Gurung']);

        $this->actingAs($user)->get(route('account'))
            ->assertOk()
            ->assertSee('Asha Gurung')
            ->assertSee('Log out');
    }

    public function test_logged_in_user_is_sent_away_from_login_and_register(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
