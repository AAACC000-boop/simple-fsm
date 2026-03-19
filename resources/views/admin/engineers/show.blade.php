@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Engineer Details</h1>
        <a href="{{ route('admin.engineers.index') }}" class="text-gray-600 hover:text-gray-900">Back to Engineers</a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">ID</h2>
                <p class="text-gray-700">{{ $engineer->id }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Name</h2>
                <p class="text-gray-700">{{ $engineer->name }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Level</h2>
                <p class="text-gray-700">{{ $engineer->level }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Contact Info</h2>
                <p class="text-gray-700">{{ $engineer->contact_info }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Email</h2>
                <p class="text-gray-700">{{ $engineer->user->email }}</p>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('admin.engineers.edit', $engineer) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Edit Engineer</a>
        </div>
    </div>
@endsection