<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Site A', 'Site B'] as $name) {
            Site::firstOrCreate(['name' => $name]);
        }

        foreach ([
            ['OS-001', 'Andi Pratama', 'Site A'],
            ['OS-002', 'Siti Rahmawati', 'Site A'],
            ['OS-003', 'Budi Santoso', 'Site A'],
            ['OS-004', 'Dewi Lestari', 'Site B'],
            ['OS-005', 'Rizky Maulana', 'Site B'],
            ['OS-006', 'Nisa Putri', 'Site B'],
        ] as [$code, $name, $site]) {
            Employee::updateOrCreate(
                ['employee_code' => $code],
                ['full_name' => $name, 'site_id' => Site::where('name', $site)->value('id')],
            );
        }
    }
}
