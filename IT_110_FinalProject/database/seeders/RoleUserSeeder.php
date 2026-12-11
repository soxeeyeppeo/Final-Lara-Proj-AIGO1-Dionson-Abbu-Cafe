<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates one Admin and one Staff account for testing roles.
 * Safe to run more than once: existing accounts are updated, not duplicated.
 */
class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Library Admin', 'email' => 'admin@library.test', 'role' => User::ROLE_ADMIN],
            ['name' => 'Library Staff', 'email' => 'staff@library.test', 'role' => User::ROLE_STAFF],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            $user->forceFill([
                'name' => $account['name'],
                'password' => $user->exists ? $user->password : 'password',
                'role' => $account['role'],
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }
    }
}
