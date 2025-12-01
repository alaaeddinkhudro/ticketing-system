<?php

namespace App\Http\Controllers;

use App\Enums\DepartmentType;
use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(
        TicketService $ticketService
    ) {
        $this->ticketService = $ticketService;
    }

    /**
     * Show the ticket creation form
     */
    public function index()
    {   
        $departments = DepartmentType::cases();
        return view('ticket_form', compact('departments'));
    }

    public function store(StoreTicketRequest $request)
    {
        try {
            $ticketUuid = $this->ticketService->createTicket($request->validated());

            return redirect()
                ->route('tickets.index')
                //@TODO get the ticket ID from the created ticket
                ->with('success', 'Your ticket has been submitted successfully! <br/>Ticket ID: #' . $ticketUuid);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to submit ticket: ' . $e->getMessage());
        }
    }
}
