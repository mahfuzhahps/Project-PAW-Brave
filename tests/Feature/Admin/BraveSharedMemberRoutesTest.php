<?php

namespace Tests\Feature\Admin;

use App\Models\User;

class BraveSharedMemberRoutesTest extends AdminTestCase
{
    public function test_mahasiswa_keep_their_profile_and_settings_pages(): void
    {
        $student = User::factory()->create(['name' => 'Mahasiswa Uji Sinkronisasi'])->fresh();

        $this->actingAs($student)->get(route('profile.show'))->assertOk()->assertSee($student->name);
        $this->get(route('settings.show'))->assertOk();
    }

    public function test_guests_use_shared_login_before_opening_member_pages(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));
        $this->get(route('settings.show'))->assertRedirect(route('login'));
    }

    public function test_admin_is_forbidden_from_mahasiswa_only_member_pages(): void
    {
        $this->actingAs($this->admin())->get(route('profile.show'))->assertForbidden();
        $this->get(route('settings.show'))->assertForbidden();
    }
}
