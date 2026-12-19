<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanda extends Model
{
    protected $fillable = ['user_id', 'employee_id'];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
