<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'facultie_id'];

    public function facultie()
    {
        return $this->belongsTo(Facultie::class);
    }

    public function lecturers()
    {
        return $this->hasMany(Lecturer::class);
    }
}
