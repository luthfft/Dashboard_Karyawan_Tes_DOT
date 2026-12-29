<?php

namespace App\Http\Controllers;

use App\Department;
use App\Employee;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard summary.
     */
    public function index()
    {
        $totalDepartments = Department::count();
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $departments = Department::withCount('employees')->orderBy('name')->get();

        return view('dashboard', compact(
            'totalDepartments',
            'totalEmployees',
            'activeEmployees',
            'departments'
        ));
    }
}
