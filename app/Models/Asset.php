<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'asset_code',
        'serial_number',
        'name',
        'brand',
        'model',
        'category_id',
        'department_id',
        'location',
        'current_user',
        'purchase_date',
        'procurement',
        'warranty',
        'warranty_start',
        'warranty_end',
        'status'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

public function category()
{
    return $this->belongsTo(AssetCategory::class, 'category_id');
}

public function logs()
{
    return $this->hasMany(\App\Models\AssetLog::class, 'asset_id');
}

public function maintenances()
{
    return $this->hasMany(\App\Models\AssetMaintenance::class);
}
}