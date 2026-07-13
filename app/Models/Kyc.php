<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kyc extends Model
{
    use HasFactory;

    protected $table = 'kyc';

    protected $fillable = [
        'user_id',
        'name',
        'nationality',
        'id_type',
        'id_no',
        'adrs_nationality',
        'adrs_country',
        'address',
        'code',
        'city',
        'state',
    ];
}
