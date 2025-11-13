<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;


class Leave extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'leave';

    protected $table='leave';

    protected $fillable = [
        'leave_id',
        'user_id',
        'reason',
        'from_date',
        'to_date',
        'status'
    ];
}
