<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'table_number' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
