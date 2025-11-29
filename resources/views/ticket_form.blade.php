@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg">
        <h1 class="text-2xl font-semibold mb-6">Create Support Ticket</h1>
        
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium mb-2">Name</label>
                <input type="text" id="name" name="name" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="issue" class="block text-sm font-medium mb-2">Issue</label>
                <input type="text" id="issue" name="issue" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label for="type" class="block text-sm font-medium mb-2">Issue Type</label>
                <select id="type" name="type" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Select Issue Type</option>
                    <option value="technical">Technical Issues</option>
                    <option value="account">Account & Billing</option>
                    <option value="product">Product & Service</option>
                    <option value="general">General Inquiry</option>
                    <option value="feedback">Feedback & Suggestions</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">Issue Description</label>
                <textarea id="description" name="description" rows="5" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            
            <div class="mb-6">
                <label for="priority" class="block text-sm font-medium mb-2">Priority</label>
                <select id="priority" name="priority" required
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            
            <button type="submit" 
                class="w-full bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800 transition-colors">
                Submit Ticket
            </button>
        </form>
    </div>
@endsection