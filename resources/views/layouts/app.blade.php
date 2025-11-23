<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel App</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-blue-900 font-bold text-xl">Travel App</a>

            <div class="space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="text-blue-900 hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="text-blue-900 hover:text-blue-700">Register</a>
                @else
                    <span class="text-blue-900 font-medium">Hi, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-blue-900 hover:text-blue-700">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

<main class="py-4">
    @yield('content')
</main>

<!-- Bootstrap JS & dependencies -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>
</html>
