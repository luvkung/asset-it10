<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssetMaintenance extends Model
{
    protected $fillable = ['asset_id','inspection_date','year','status','checked_by'];

    public function asset()
    {
        return $this->belongsTo(\App\Models\Asset::class);
    }

    public function results()
    {
        return $this->hasMany(\App\Models\MaintenanceResult::class, 'maintenance_id');
    }
}