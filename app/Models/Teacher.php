<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    public function students(){// karena one to many namanya karus ditambahin s
        return $this->hasMany(Student::class);
    }
}
