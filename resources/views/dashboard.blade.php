{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- 1. TOP SECTION -->
        <header class="header">
            <div class="user-info">
                Welcome, {{ Auth::user()->name }}
            </div>
            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Log Out</button>
            </form>
        </header>

        <div class="main-content">
            <!-- 2. LEFT MENU SECTION -->
            <aside class="sidebar">
                <nav>
                    <ul>
                        <li><a href="#" class="nav-link" data-url="{{ route('categories.create') }}">Categories</a></li>
                        <li><a href="#" class="nav-link" data-url="{{ route('categories.index') }}">Categories List</a></li>
                        <li><a href="{{ route('courses.create') }}">Course Creator</a></li>
                    </ul>
                </nav>
            </aside>

            
            <!-- 3. CONTENT SECTION -->
            <main class="content-area" id="content-area">

                <h2>Welcome to your Dashboard!</h2>
                <p>Course Creator App</p>
                <!-- Session Messages -->
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                    
            </main>
        </div>
    </div>

    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
