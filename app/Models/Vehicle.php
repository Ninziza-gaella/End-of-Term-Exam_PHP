<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'chassis_number',
        'manufacture_company',
        'manufacture_year',
        'price',
        'model_name',
        'client_id',
        'plate_number',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}