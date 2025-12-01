<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketRepository
{

    /**
     * Create a new ticket
     */
    public function create(string $departmentKey, array $data): string
    {
        $id = (string) Str::uuid7();

        DB::connection($departmentKey)->table('tickets')->insert([
            'id' => $id,
            'name' => $data['name'],
            'email' => $data['email'],
            'issue' => $data['issue'],
            'description' => $data['description'],
            'department' => $data['department'],
            'status' => 'open', // status is always 'open' on creation
            'priority' => $data['priority'],
            'error' => $data['error'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    /**
     * Get all tickets from a specific database connection
     */
    public function getAllTickets(string $connectionName): array
    {
        return DB::connection($connectionName)
            ->table('tickets')
            ->select(['id', 'name', 'email', 'issue', 'department', 'priority', 'status', 'error', 'created_at'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }
}