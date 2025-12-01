@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Admin Dashboard</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                    Logout
                </button>
            </form>
        </div>
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <p class="text-lg">Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
            <p class="text-gray-600">{{ Auth::user()->email }}</p>
        </div>

        <div class="overflow-x-auto">
            <h2 class="text-xl font-semibold mb-4">All Tickets</h2>
            <table id="ticketsTable" class="w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Issue</th>
                        <th>Department</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr @if($ticket->error) style="background-color: #fee2e2 !important" title="{{ $ticket->error }}" @endif>
                        <td>{{ $ticket->id }}</td>
                        <td>{{ $ticket->email }}</td>
                        <td>{{ $ticket->issue }}</td>
                        <td>{{ $ticket->department }}</td>
                        <td data-order="{{ $ticket->priority }}">
                            @php
                                $priorityColors = [
                                    'low' => 'bg-green-100 text-green-800',
                                    'medium' => 'bg-yellow-100 text-yellow-800',
                                    'high' => 'bg-red-100 text-red-800'
                                ];
                                $color = $priorityColors[$ticket->priority] ?? 'bg-yellow-100 text-yellow-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded {{ $color }}">{{ ucfirst($ticket->priority) }}</span>
                        </td>
                        <td>{{ $ticket->status }}</td>
                        <td>{{ \Carbon\Carbon::parse($ticket->created_at)->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="/admin/tickets/{{ $ticket->id }}" class="whitespace-nowrap px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">Add Note</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.tailwindcss.min.js"></script>
<script>
$(document).ready(function() {
    $('#ticketsTable').DataTable({
        order: [[6, 'desc']], // Sort by created_at column
        pageLength: 10,
        language: {
            search: 'Search tickets:',
            lengthMenu: 'Show _MENU_ tickets per page',
            info: 'Showing _START_ to _END_ of _TOTAL_ tickets',
            infoEmpty: 'No tickets available',
            zeroRecords: 'No matching tickets found'
        }
    });
});
</script>
@endpush