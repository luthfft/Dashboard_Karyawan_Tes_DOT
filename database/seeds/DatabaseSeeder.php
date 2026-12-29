<?php

use App\Department;
use App\Employee;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@dot.test'],
            [
                'name' => 'Admin HR',
                'password' => Hash::make('password123'),
            ]
        );

        $departments = [
            [
                'code' => 'ENG',
                'name' => 'Engineering',
                'description' => 'Pengembangan aplikasi web, mobile, dan infrastruktur sistem.',
            ],
            [
                'code' => 'HRD',
                'name' => 'Human Resources',
                'description' => 'Rekrutmen, administrasi karyawan, dan pengembangan SDM.',
            ],
            [
                'code' => 'FIN',
                'name' => 'Finance & Accounting',
                'description' => 'Pengelolaan anggaran, penggajian, dan laporan keuangan.',
            ],
            [
                'code' => 'MKT',
                'name' => 'Marketing',
                'description' => 'Strategi pemasaran digital, branding, dan akuisisi klien.',
            ],
            [
                'code' => 'OPS',
                'name' => 'Operations',
                'description' => 'Operasional harian dan dukungan layanan internal.',
            ],
        ];

        $departmentIds = [];
        foreach ($departments as $dept) {
            $record = Department::firstOrCreate(
                ['code' => $dept['code']],
                $dept
            );
            $departmentIds[] = $record->id;
        }

        if (Employee::count() === 0) {
            factory(Employee::class, 15)->make()->each(function ($employee) use ($departmentIds) {
                $employee->department_id = $departmentIds[array_rand($departmentIds)];
                $employee->save();
            });
        }
    }
}
