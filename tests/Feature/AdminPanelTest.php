<?php

namespace Tests\Feature;

use App\Department;
use App\Employee;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_and_access_dashboard()
    {
        $user = factory(User::class)->create([
            'email' => 'admin@dot.test',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@dot.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_crud_department_and_employee_with_relation()
    {
        $user = factory(User::class)->create();
        $this->actingAs($user);

        // Create Department
        $this->post('/departments', [
            'code' => 'ENG',
            'name' => 'Engineering',
            'description' => 'Software engineering team',
        ])->assertRedirect('/departments');

        $department = Department::where('code', 'ENG')->first();
        $this->assertNotNull($department);

        // Create Employee linked to Department
        $this->post('/employees', [
            'department_id' => $department->id,
            'employee_code' => 'EMP-001',
            'name' => 'Budi Santoso',
            'email' => 'budi@dot.test',
            'position' => 'Backend Developer',
            'phone' => '081234567890',
            'join_date' => '2025-01-15',
            'status' => 'active',
        ])->assertRedirect('/employees');

        $employee = Employee::where('employee_code', 'EMP-001')->first();
        $this->assertNotNull($employee);
        $this->assertEquals($department->id, $employee->department->id);
        $this->assertEquals('Engineering', $employee->department->name);

        // Update Employee
        $this->put("/employees/{$employee->id}", [
            'department_id' => $department->id,
            'employee_code' => 'EMP-001',
            'name' => 'Budi Santoso Updated',
            'email' => 'budi@dot.test',
            'position' => 'Senior Backend Developer',
            'phone' => '081234567890',
            'join_date' => '2025-01-15',
            'status' => 'active',
        ])->assertRedirect('/employees');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Budi Santoso Updated',
            'position' => 'Senior Backend Developer',
        ]);

        // Delete Employee
        $this->delete("/employees/{$employee->id}")->assertRedirect('/employees');
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);

        // Delete Department
        $this->delete("/departments/{$department->id}")->assertRedirect('/departments');
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }
}
