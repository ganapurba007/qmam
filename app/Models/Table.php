<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Table extends Model
{
    protected $fillable = [
        'table_number',
        'status',
        'created_at',
        'updated_at'
    ];
}
