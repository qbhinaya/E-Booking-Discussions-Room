<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
    }

    public function test_mahasiswa_cannot_access_the_admin_panel(): void
    {
        $mahasiswa = User::factory()->create();

        $this->actingAs($mahasiswa)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_pengelola_cannot_access_the_mahasiswa_portal(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('mahasiswa.dashboard'))
            ->assertForbidden();
    }

    public function test_each_role_can_open_its_own_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('mahasiswa.dashboard'))
            ->assertOk();

        $this->actingAs(User::factory()->pengelola()->create())
            ->get(route('pengelola.bookings.index'))
            ->assertOk();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.users.index'))
            ->assertOk();
    }
}
