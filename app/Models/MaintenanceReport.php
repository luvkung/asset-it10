<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceReport extends Model
{
    protected $fillable = [
        'year','department_id',
        'created_by_emp',
        'supervisor_emp','director_emp',
        'status'
    ];

    public function maintenances()
    {
        return $this->hasMany(\App\Models\AssetMaintenance::class, 'report_id');
    }

    public function department()
    {
        return $this->belongsTo(\App\Models\Department::class);
    }



}
