@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg">
        <h1 class="text-2xl font-semibold mb-6">Create Support Ticket</h1>
        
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
        
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf
            <input type="hidden" name="status" value="open">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium mb-2">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="issue" class="block text-sm font-medium mb-2">Issue</label>
                <input type="text" id="issue" name="issue" value="{{ old('issue') }}"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('issue') border-red-500 @enderror">
                @error('issue')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="department" class="block text-sm font-medium mb-2">Issue Type</label>
                <select id="department" name="department"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('department') ? '' : 'selected' }}>Select Issue Type</option>
                    <option value="technical" {{ old('department') == 'technical' ? 'selected' : '' }}>Technical Issues</option>
                    <option value="account" {{ old('department') == 'account' ? 'selected' : '' }}>Account & Billing</option>
                    <option value="product" {{ old('department') == 'product' ? 'selected' : '' }}>Product & Service</option>
                    <option value="general" {{ old('department') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                    <option value="feedback" {{ old('department') == 'feedback' ? 'selected' : '' }}>Feedback & Suggestions</option>
                </select>
                @error('department')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">Issue Description</label>
                <textarea id="description" name="description" rows="5"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="priority" class="block text-sm font-medium mb-2">Priority</label>
                <select id="priority" name="priority"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('priority') border-red-500 @enderror">
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                </select>
                @error('priority')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" 
                class="w-full bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800 transition-colors">
                Submit Ticket
            </button>
        </form>
    </div>
@endsection