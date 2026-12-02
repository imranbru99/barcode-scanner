<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeScan extends Model
{
    protected $table = 'barcode_scans';

    protected $fillable = ['code', 'item', 'count', 'confirmed'];

    protected $casts = ['confirmed' => 'boolean'];
}
