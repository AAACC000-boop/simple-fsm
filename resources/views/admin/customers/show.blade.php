@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Customer Details</h1>
        <a href="{{ route('admin.customers.index') }}" class="text-gray-600 hover:text-gray-900">Back to Customers</a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">ID</h2>
                <p class="text-gray-700">{{ $customer->id }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Name</h2>
                <p class="text-gray-700">{{ $customer->name }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Location</h2>
                <p class="text-gray-700">{{ $customer->location }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Contact Person</h2>
                <p class="text-gray-700">{{ $customer->contact_person }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-2">Contact Info</h2>
                <p class="text-gray-700">{{ $customer->contact_info }}</p>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Edit Customer</a>
        </div>
    </div>
@endsection