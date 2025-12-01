<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasUuids;
    
    /**
     * NOTE: as the connection for this model is set dynamically in the repository,
     * we do not specify a $connection property here.
     * UUID generation is handled by HasUuids trait for eloquent, and in the repository for the DB.
     */
    
    protected $fillable = [
        'name',
        'email',
        'issue',
        'description',
        'department',
        'error',
        'status',
        'priority',
    ];

    public $incrementing = false;
    protected $keyType = 'string';
}