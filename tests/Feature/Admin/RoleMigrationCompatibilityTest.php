<?php

namespace Tests\Feature\Admin;

use App\Models\Bookmark;
use App\Models\Event;
use App\Models\InspectionNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleMigrationCompatibilityTest extends TestCase
{
    private const ADMIN_ROLE = '2026_12_01_000100_add_role_to_users_table';

    private const AUTH_ROLE = '2026_12_01_070741_add_role_to_users_table';

    private const ALIGN_ROLE = '2026_12_01_161231_align_user_roles_for_shared_auth';

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;
        RefreshDatabaseState::$inMemoryConnections = [];
        parent::tearDown();
    }

    public function test_upgrading_the_admin_database_preserves_accounts_events_notes_and_bookmarks(): void
    {
        $this->migrateOnly($this->adminPaths());
        $admin = User::factory()->admin()->create();
        $hash = $admin->password;
        $owner = User::factory()->create();
        $this->assertSame('user', $owner->fresh()->role);
        $event = Event::factory()->approved()->create(['user_id' => $owner->id, 'reviewed_by' => $admin->id]);
        $attributes = $event->fresh()->getAttributes();
        $note = InspectionNote::factory()->create(['event_id' => $event->id, 'admin_id' => $admin->id]);
        $bookmark = Bookmark::factory()->create(['event_id' => $event->id, 'user_id' => $owner->id]);

        $this->artisan('migrate')->assertSuccessful();

        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame($hash, $admin->fresh()->password);
        $this->assertSame('mahasiswa', $owner->fresh()->role);
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
        $this->assertSame($attributes, $event->fresh()->getAttributes());
        $this->assertDatabaseHas('inspection_notes', ['id' => $note->id, 'content' => $note->content]);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id, 'event_id' => $event->id]);
    }

    public function test_upgrading_the_auth_database_keeps_accounts_and_creates_admin_tables_without_duplicate_role(): void
    {
        $this->migrateOnly($this->authPaths());
        $admin = User::factory()->admin()->create();
        $hash = $admin->password;
        $student = User::factory()->create();

        $this->artisan('migrate')->assertSuccessful();

        $this->assertSame('mahasiswa', $student->fresh()->role);
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame($hash, $admin->fresh()->password);
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
        $event = Event::factory()->create(['user_id' => $student->id]);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'user_id' => $student->id]);
    }

    public function test_a_fresh_shared_database_creates_one_role_column_with_mahasiswa_as_default(): void
    {
        $this->artisan('migrate')->assertSuccessful();

        $roles = array_filter(Schema::getColumnListing('users'), fn (string $column): bool => $column === 'role');
        $this->assertCount(1, $roles);
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
        $this->assertSame('admin', User::factory()->admin()->create()->fresh()->role);
    }

    public function test_rolling_back_auth_additions_keeps_the_role_column_and_admin_from_the_previous_batch(): void
    {
        $this->migrateOnly($this->adminPaths());
        $admin = User::factory()->admin()->create();
        $hash = $admin->password;
        $this->artisan('migrate')->assertSuccessful();

        $this->artisan('migrate:rollback', ['--step' => 2])->assertSuccessful();

        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame($hash, $admin->fresh()->password);
        $this->assertSame('user', User::factory()->create()->fresh()->role);
        $this->artisan('migrate')->assertSuccessful();
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
    }

    public function test_rolling_back_admin_additions_keeps_the_role_column_created_by_auth(): void
    {
        $this->migrateOnly($this->authPaths());
        $admin = User::factory()->admin()->create();
        $hash = $admin->password;
        $this->artisan('migrate')->assertSuccessful();

        $this->artisan('migrate:rollback', ['--step' => 7])->assertSuccessful();

        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame($hash, $admin->fresh()->password);
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
        $this->assertFalse(Schema::hasTable('events'));
    }

    public function test_fresh_shared_migrations_can_be_fully_rolled_back_and_applied_again(): void
    {
        $this->artisan('migrate')->assertSuccessful();
        $this->artisan('migrate:rollback')->assertSuccessful();
        $this->assertFalse(Schema::hasTable('users'));

        $this->artisan('migrate')->assertSuccessful();
        $this->assertSame('mahasiswa', User::factory()->create()->fresh()->role);
    }

    /** @return list<string> */
    private function adminPaths(): array
    {
        return array_values(array_filter(glob(database_path('migrations/*.php')), fn (string $path): bool => ! in_array(pathinfo($path, PATHINFO_FILENAME), [self::AUTH_ROLE, self::ALIGN_ROLE], true)));
    }

    /** @return list<string> */
    private function authPaths(): array
    {
        return array_values(array_filter(glob(database_path('migrations/*.php')), fn (string $path): bool => str_starts_with(basename($path), '0001_') || pathinfo($path, PATHINFO_FILENAME) === self::AUTH_ROLE));
    }

    /** @param list<string> $paths */
    private function migrateOnly(array $paths): void
    {
        $this->artisan('migrate', ['--path' => $paths, '--realpath' => true])->assertSuccessful();
    }
}
