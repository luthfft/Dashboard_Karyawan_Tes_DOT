<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    /**
     * Get the employees belonging to this department.
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
