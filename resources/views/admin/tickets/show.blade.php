@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Ticket Details</h1>
        <a href="{{ route('admin.tickets.index') }}" class="text-gray-600 hover:text-gray-900">Back to Tickets</a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">Ticket ID</h2>
                <p class="text-gray-700">{{ $ticket->id }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Title</h2>
                <p class="text-gray-700">{{ $ticket->title }}</p>
            </div>
            <div class="md:col-span-2">
                <h2 class="text-lg font-semibold mb-2">Content</h2>
                <p class="text-gray-700">{{ $ticket->content }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Customer</h2>
                <p class="text-gray-700">{{ $ticket->customer->name }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Engineer</h2>
                <p class="text-gray-700">{{ $ticket->engineer->name ?? 'Unassigned' }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Required Level</h2>
                <p class="text-gray-700">Level {{ $ticket->required_level }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Status</h2>
                <p class="text-gray-700">
                    @if($ticket->status == 'pending')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                    @elseif($ticket->status == 'in_progress')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">In Progress</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                    @endif
                </p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Created At</h2>
                <p class="text-gray-700">{{ $ticket->created_at->format('Y-m-d H:i') }}</p>
            </div>
            @if($ticket->start_time)
                <div>
                    <h2 class="text-lg font-semibold mb-2">Start Time</h2>
                    <p class="text-gray-700">{{ $ticket->start_time->format('Y-m-d H:i') }}</p>
                </div>
            @endif
            @if($ticket->end_time)
                <div>
                    <h2 class="text-lg font-semibold mb-2">End Time</h2>
                    <p class="text-gray-700">{{ $ticket->end_time->format('Y-m-d H:i') }}</p>
                </div>
            @endif
            @if($ticket->start_time && $ticket->end_time)
                <div>
                    <h2 class="text-lg font-semibold mb-2">Work Time</h2>
                    <p class="text-gray-700">{{ $ticket->start_time->diffForHumans($ticket->end_time, true) }}</p>
                </div>
            @endif
            @if($ticket->solution)
                <div class="md:col-span-2">
                    <h2 class="text-lg font-semibold mb-2">Solution</h2>
                    <p class="text-gray-700">{{ $ticket->solution }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection