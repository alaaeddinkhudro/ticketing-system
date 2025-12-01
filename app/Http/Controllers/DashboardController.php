<?php

namespace App\Http\Controllers;

use App\Services\TicketService;
use Illuminate\Http\Request;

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
}
