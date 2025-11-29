<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{

    public function __construct()
    {}

    /**
     * Show the ticket creation form
     */
    public function index()
    {   
        return view('ticket_form');
    }

}
