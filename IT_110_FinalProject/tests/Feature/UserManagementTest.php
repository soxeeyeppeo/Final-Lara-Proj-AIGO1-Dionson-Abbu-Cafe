<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_staff_cannot_open_user_management_or_see_the_link(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
        $this->actingAs($staff)->put(route('users.password.update', $staff), [
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertForbidden();

        $this->actingAs($staff)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('users.index'));
    }

    public function test_admin_sees_the_link_and_role_counts(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $this->actingAs($admin)->get(route('dashboard'))->assertSee(route('users.index'));

        $response = $this->actingAs($admin)->get(route('users.index'))->assertOk();
        $counts = $response->viewData('counts');
        $this->assertSame(['total' => 4, 'admins' => 1, 'staff' => 3], $counts);
    }

    public function test_admin_can_search_users(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Ada Admin']);
        User::factory()->create(['name' => 'Maria Santos', 'email' => 'maria@library.test']);
        User::factory()->create(['name' => 'Juan Dela Cruz']);

        $this->actingAs($admin)->get(route('users.index', ['search' => 'maria']))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertDontSee('Juan Dela Cruz');
    }

    public function test_admin_can_create_a_staff_account_that_can_log_in(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'New Staff',
            'email' => 'new.staff@library.test',
            'role' => 'staff',
            'password' => 'secret-pass-123',
            'password_confirmation' => 'secret-pass-123',
        ])->assertRedirect(route('users.index'))
            ->assertSessionHas('status');

        $user = User::where('email', 'new.staff@library.test')->sole();
        $this->assertSame('staff', $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('secret-pass-123', $user->password));
    }

    public function test_creating_a_user_is_validated(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'taken@library.test']);

        $this->actingAs($admin)->from(route('users.create'))->post(route('users.store'), [
            'name' => '',
            'email' => 'taken@library.test',
            'role' => 'owner',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertRedirect(route('users.create'))
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->assertSame(1, User::count());
    }

    public function test_admin_can_change_another_users_details_and_role(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->create();

        $this->actingAs($admin)->put(route('users.update', $staff), [
            'name' => 'Promoted Person',
            'email' => 'promoted@library.test',
            'role' => 'admin',
        ])->assertRedirect(route('users.index'));

        $staff->refresh();
        $this->assertSame('Promoted Person', $staff->name);
        $this->assertSame('promoted@library.test', $staff->email);
        $this->assertSame('admin', $staff->role);
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => 'Still Admin',
            'email' => $admin->email,
            'role' => 'staff',
        ])->assertRedirect(route('users.index'));

        $admin->refresh();
        $this->assertSame('Still Admin', $admin->name);
        $this->assertSame('admin', $admin->role);
    }

    public function test_admin_can_reset_a_forgotten_password(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->create(['remember_token' => 'old-token']);

        $this->actingAs($admin)->put(route('users.password.update', $staff), [
            'password' => 'brand-new-pass',
            'password_confirmation' => 'brand-new-pass',
        ])->assertRedirect(route('users.edit', $staff))
            ->assertSessionHas('status');

        $staff->refresh();
        $this->assertTrue(Hash::check('brand-new-pass', $staff->password));
        $this->assertNotSame('old-token', $staff->remember_token);

        // The user can now log in with the new password.
        auth()->logout();
        $this->post(route('login'), ['email' => $staff->email, 'password' => 'brand-new-pass'])
            ->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_password_reset_requires_a_matching_confirmation(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->create();
        $oldHash = $staff->password;

        $this->actingAs($admin)->put(route('users.password.update', $staff), [
            'password' => 'brand-new-pass',
            'password_confirmation' => 'typo-pass',
        ])->assertSessionHasErrors('password');

        $this->assertSame($oldHash, $staff->refresh()->password);
    }

    public function test_view_page_shows_borrowings_the_user_recorded(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->create();
        $book = Book::create(['title' => 'Dune', 'total_copies' => 1, 'available_copies' => 0]);
        $member = Member::create(['member_no' => 'LIB-0001', 'name' => 'Maria Santos', 'status' => 'active', 'joined_at' => today()]);
        Borrowing::create([
            'book_id' => $book->id, 'member_id' => $member->id, 'issued_by' => $staff->id,
            'borrowed_at' => today(), 'due_at' => today()->addWeek(), 'status' => 'borrowed',
        ]);

        $this->actingAs($admin)->get(route('users.show', $staff))
            ->assertOk()
            ->assertSee('Dune')
            ->assertSee('Maria Santos');
    }

    public function test_admin_can_delete_another_user_but_keeps_their_borrowings(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->create();
        $book = Book::create(['title' => 'Dune', 'total_copies' => 1, 'available_copies' => 0]);
        $member = Member::create(['member_no' => 'LIB-0001', 'name' => 'Maria Santos', 'status' => 'active', 'joined_at' => today()]);
        $borrowing = Borrowing::create([
            'book_id' => $book->id, 'member_id' => $member->id, 'issued_by' => $staff->id,
            'borrowed_at' => today(), 'due_at' => today()->addWeek(), 'status' => 'borrowed',
        ]);

        $this->actingAs($admin)->delete(route('users.destroy', $staff))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('status');

        $this->assertModelMissing($staff);
        $this->assertNull($borrowing->refresh()->issued_by);
    }

    public function test_admin_cannot_delete_their_own_account_here(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from(route('users.index'))->delete(route('users.destroy', $admin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    }
}
