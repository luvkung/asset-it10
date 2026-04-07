<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetCategory extends Model
{
    protected $table = 'asset_categories';

    protected $fillable = [
        'category_code',
        'category_name',
        'description'
    ];

    /**
     * ?? 1 Category аукерб Asset
     */
    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}