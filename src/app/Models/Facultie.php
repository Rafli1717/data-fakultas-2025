<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facultie extends Model
{
    protected $fillable = ['name'];

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

}
