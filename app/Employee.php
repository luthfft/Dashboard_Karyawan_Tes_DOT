<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'department_id',
        'employee_code',
        'name',
        'email',
        'position',
        'phone',
        'join_date',
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
    ];

    /**
     * Get the department that owns this employee.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
