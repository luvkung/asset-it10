<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['dept_code', 'dept_name'];
 public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}