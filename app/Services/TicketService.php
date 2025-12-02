<?php

namespace App\Services;

use App\Enums\DepartmentType;
use App\Repositories\TicketRepository;
use App\Models\Ticket;
use App\Models\Department;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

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
    public function createTicket(array $data): string
    {   
        // Store department key
        $departmentKey = $data['department'];

        try {
            // Store in department-specific database
            return $this->ticketRepository->create($departmentKey, $data);
        } catch (\Exception $e) {
            // Create ticket in main database to not lose the ticket
            $data['error'] = 'Failed to store in department DB: ' . $e->getMessage();
            $data['department'] = 'master';
            $data['original_department'] = $departmentKey;
            //log the error
            Log::error($data['error']);
            return $this->ticketRepository->create('master', $data);
        }
    }

    /**
     * Get all tickets from all department databases
     */
    public function getAllTickets(): array
    {
        $allTickets = [];
        $allDepartments = array_merge(
            ['master'],
            array_map(fn($d) => $d->value, DepartmentType::cases())
        );

        foreach ($allDepartments as $departmentKey) {
            try {
                $tickets = $this->ticketRepository->getAllTickets($departmentKey);
                $allTickets = array_merge($allTickets, $tickets);
            } catch (\Exception $e) {
                Log::error('Error fetching tickets for ' . $departmentKey . ': ' . $e->getMessage());
            }
        }

        return $allTickets;
    }

    /**
     * Get ticket by ID from all databases
     */
    public function getTicketById(string $id, string $department): ?array
    {
        try {
            $ticket = $this->ticketRepository->getTicketById($department, $id);
            if ($ticket) {
                return [
                    'ticket' => $ticket,
                    'connection' => $department
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error fetching ticket from ' . $department . ': ' . $e->getMessage());
        }
        return null;
    }

    /**
     * Add note to ticket
     */
    public function addNoteToTicket(string $id, string $note, string $department): void
    {
        $this->ticketRepository->addNoteToTicket($department, $id, $note);
    }
}