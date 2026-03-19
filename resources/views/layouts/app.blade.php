<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FSM Ticket Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold">FSM System</a>
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm">Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.customers.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Customers</a>
                        <a href="{{ route('admin.engineers.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Engineers</a>
                        <a href="{{ route('admin.tickets.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Tickets</a>
                    @else
                        <a href="{{ route('engineer.tickets.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">My Tickets</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:bg-blue-700 px-3 py-2 rounded">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-6 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>