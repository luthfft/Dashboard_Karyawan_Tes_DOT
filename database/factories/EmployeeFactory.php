<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Department;
use App\Employee;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Employee::class, function (Faker $faker) {
    $positions = [
        'Software Engineer',
        'Backend Developer',
        'Frontend Developer',
        'UI/UX Designer',
        'QA Engineer',
        'HR Specialist',
        'Finance Analyst',
        'Digital Marketer',
        'Operations Coordinator',
        'Product Manager',
    ];

    $name = $faker->firstName . ' ' . $faker->lastName;
    $emailLocal = Str::slug($name, '.') . $faker->unique()->numerify('##');

    return [
        'department_id' => function () {
            return Department::inRandomOrder()->value('id');
        },
        'employee_code' => 'EMP-' . $faker->unique()->numerify('###'),
        'name' => $name,
        'email' => $emailLocal . '@perusahaan.test',
        'position' => $faker->randomElement($positions),
        'phone' => $faker->numerify('081#########'),
        'join_date' => $faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
        'status' => $faker->randomElement(['active', 'active', 'active', 'inactive']),
    ];
});
