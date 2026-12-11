<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'category_id',
    'product',
    'variety',
    'net_weight_g',
    'caliber',
    'origin',
    'batch',
    'packer',
    'product_code',
    'barcode',
    'packaged_at',
    'description',
    'photo_path',
])]
class Label extends Model
{
    //
}
