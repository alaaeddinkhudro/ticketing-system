@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Ticket Details</h1>
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                Back to Dashboard
            </a>
        </div>
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        @if(isset($ticket->error) && $ticket->error)
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <p class="font-semibold">Storage Error:</p>
                <p>{{ $ticket->error }}</p>
            </div>
        @endif

        <!-- Ticket Information -->
        <div class="mb-6 p-6 bg-gray-50 rounded-lg">
            <h2 class="text-xl font-semibold mb-4">Ticket Information</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Ticket ID</p>
                    <p class="font-medium">{{ $ticket->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="font-medium">{{ ucfirst($ticket->status) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-medium">{{ $ticket->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-medium">{{ $ticket->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Department</p>
                    @if(isset($ticket->original_department) && $ticket->original_department)
                        <p class="font-medium">{{ ucfirst($ticket->original_department) }} <span class="text-xs text-gray-500">(stored in master due to error)</span></p>
                    @else
                        <p class="font-medium">{{ ucfirst($ticket->department) }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-sm text-gray-600">Priority</p>
                    @php
                        $priorityColors = [
                            'low' => 'bg-green-100 text-green-800',
                            'medium' => 'bg-yellow-100 text-yellow-800',
                            'high' => 'bg-red-100 text-red-800'
                        ];
                        $color = $priorityColors[$ticket->priority] ?? 'bg-yellow-100 text-yellow-800';
                    @endphp
                    <span class="px-2 py-1 text-xs rounded {{ $color }}">{{ ucfirst($ticket->priority) }}</span>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-gray-600">Issue</p>
                    <p class="font-medium">{{ $ticket->issue }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-gray-600">Description</p>
                    <p class="font-medium">{{ $ticket->description }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-gray-600">Created At</p>
                    <p class="font-medium">{{ \Carbon\Carbon::parse($ticket->created_at)->format('Y-m-d H:i:s') }}</p>
                </div>
            </div>
        </div>

        <!-- Add Note Form -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-4">{{ $ticket->note ? 'Update Note' : 'Add Note' }}</h2>
            <form action="{{ route('admin.tickets.add-note', ['department' => $ticketDepartment, 'id' => $ticket->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="department" value="{{ $ticket->department }}">
                <div class="mb-4">
                    <label for="note" class="block text-sm font-medium mb-2">Note</label>
                    <input id="note" type="hidden" name="note" value="{{ old('note', $ticket->note ?? '') }}">
                    <trix-editor input="note" class="trix-content"></trix-editor>
                    @error('note')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                    class="bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800 transition-colors">
                    {{ $ticket->note ? 'Update Note' : 'Add Note' }}
                </button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    trix-toolbar .trix-button-group button {
        border: 1px solid #ccc;
    }
    .trix-content {
        min-height: 200px;
        border: 1px solid #e3e3e0;
        border-radius: 0.375rem;
        padding: 0.75rem;
    }
    .trix-button-group.trix-button-group--file-tools {
        display: none;
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
<script>
    // Disable file attachments in Trix
    document.addEventListener('trix-file-accept', function(e) {
        e.preventDefault();
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Load existing note into Trix editor
        const trixEditor = document.querySelector('trix-editor');
        const existingNote = @json($ticket->note ?? '');
        
        if (existingNote && trixEditor) {
            trixEditor.editor.loadHTML(existingNote);
        }
    });
</script>
@endpush