<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetLog extends Model
{
    protected $fillable = [
        'asset_id',
        'field',
        'old_value',
        'new_value',
        'updated_by'
    ];

public function asset()
    {
        return $this->belongsTo(\App\Models\Asset::class);
    }
}