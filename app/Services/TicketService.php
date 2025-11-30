<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Models\Ticket;
use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class TicketService
{
    protected TicketRepository $ticketRepository;

    public function __construct(TicketRepository $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    /**
     * Create a new ticket and store in both main and department database
     */
    public function createTicket(array $data): bool
    {   
        // Store department key
        $departmentKey = $data['department'].'_db';

        // Create ticket in main database
        $this->ticketRepository->create('master', $data);

        // Store in department-specific database
        $this->ticketRepository->create($departmentKey, $data);

        return true;
    }

}