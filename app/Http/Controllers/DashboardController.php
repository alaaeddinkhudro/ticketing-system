<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTicketNoteRequest;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    /**
     * Show admin dashboard with all tickets
     */
    public function index()
    {
        $tickets = $this->ticketService->getAllTickets();
        return view('admin.dashboard', compact('tickets'));
    }

    /**
     * Show ticket details
     */
    public function showTicket(string $department, string $id)
    {
        $result = $this->ticketService->getTicketById($id, $department);
        
        if (!$result) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Ticket not found.');
        }

        $ticket = $result['ticket'];
        $ticketDepartment = $department;
        
        return view('admin.ticket-notes', compact('ticket', 'ticketDepartment'));
    }

    /**
     * Add note to ticket
     */
    public function addNote(UpdateTicketNoteRequest $request, string $department, string $id)
    {
        try {
            $validated = $request->validated();
            
            $this->ticketService->addNoteToTicket(
                $id,
                $validated['note'],
                $department
            );

            return redirect()->back()
                ->with('success', 'Note updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update note: ' . $e->getMessage())
                ->withInput();
        }
    }
}
