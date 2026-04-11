<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MaintenanceResult extends Model
{
    protected $fillable = ['maintenance_id','item_id','result','remark'];

    public function item()
    {
        return $this->belongsTo(\App\Models\MaintenanceItem::class);
    }
}