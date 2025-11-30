<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TicketRepository
{

    /**
     * Create a new ticket
     */
    public function create(string $departmentKey, array $data): bool
    {
        return DB::connection($departmentKey)->table('tickets')->insert([
            'name' => $data['name'],
            'email' => $data['email'],
            'issue' => $data['issue'],
            'description' => $data['description'],
            'department' => $data['department'],
            'status' => $data['status'],
            'priority' => $data['priority'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);;
    }

}