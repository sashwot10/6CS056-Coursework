<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // Each row is: role, page, expected status code.
    public static function accessRules(): array
    {
        return [
            'admin on admin page' => ['admin', 'admin', 200],
            'guide on admin page' => ['guide', 'admin', 403],
            'trekker on admin page' => ['trekker', 'admin', 403],
            'admin on guide page' => ['admin', 'guide', 200],
            'guide on guide page' => ['guide', 'guide', 200],
            'trekker on guide page' => ['trekker', 'guide', 403],
        ];
    }

    #[DataProvider('accessRules')]
    public function test_each_role_gets_the_right_response(string $role, string $page, int $status): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)->get(route($page))->assertStatus($status);
    }

    public function test_guest_is_sent_to_login_from_both_pages(): void
    {
        $this->get(route('admin'))->assertRedirect(route('login'));
        $this->get(route('guide'))->assertRedirect(route('login'));
    }

    public function test_sending_role_admin_at_registration_still_creates_a_trekker(): void
    {
        $password = Str::random(12);

        $this->post(route('register'), [
            'name' => 'Asha Gurung',
            'email' => 'asha@example.com',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'admin',
        ])->assertRedirect(route('account'));

        $this->assertSame('trekker', User::sole()->role);
    }
}
