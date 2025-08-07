<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $fillable = ['name', 'department_id', 'registered_at'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Additional methods can be added here if needed
}
