<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    /**
     * NOTE: as the connection for this model is set dynamically in the repository,
     * we do not specify a $connection property here.
     * and we handle UUID generation in repository.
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
}