<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['Maria Santos',     'maria.santos@example.com',     '09171230001', 'Poblacion, Bunawan'],
            ['Juan Dela Cruz',   'juan.delacruz@example.com',    '09171230002', 'Imelda, Bunawan'],
            ['Ana Reyes',        'ana.reyes@example.com',        '09171230003', 'Libertad, Bunawan'],
            ['Carlo Mendoza',    'carlo.mendoza@example.com',    '09171230004', 'Mambalili, Bunawan'],
            ['Liza Villanueva',  'liza.villanueva@example.com',  '09171230005', 'Poblacion, Bunawan'],
            ['Mark Aquino',      'mark.aquino@example.com',      '09171230006', 'San Andres, Bunawan'],
            ['Grace Navarro',    'grace.navarro@example.com',    '09171230007', 'Nueva Era, Bunawan'],
            ['Paolo Bautista',   'paolo.bautista@example.com',   '09171230008', 'Imelda, Bunawan'],
            ['Jenny Ramos',      'jenny.ramos@example.com',      '09171230009', 'Libertad, Bunawan'],
            ['Rico Castillo',    'rico.castillo@example.com',    '09171230010', 'Poblacion, Bunawan'],
            ['Tina Flores',      'tina.flores@example.com',      '09171230011', 'Mambalili, Bunawan'],
            ['Noel Garcia',      'noel.garcia@example.com',      '09171230012', 'San Andres, Bunawan'],
        ];

        foreach ($members as $i => [$name, $email, $phone, $address]) {
            // updateOrCreate keeps the seeder safe to run more than once
            Member::updateOrCreate(
                ['member_no' => sprintf('LIB-%04d', $i + 1)],
                [
                    'name'      => $name,
                    'email'     => $email,
                    'phone'     => $phone,
                    'address'   => $address,
                    // the last member is suspended, so the "active only" dropdown filter is visible in the demo
                    'status'    => $i === count($members) - 1 ? 'suspended' : 'active',
                    'joined_at' => now()->subMonths(12 - $i)->toDateString(),
                ]
            );
        }
    }
}
