<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habit Tracker</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#10b981',
                        dark: '#111827',
                    }
                }
            }
        }
    </script>
    <!-- Favicon (Chart-Line Icon matching sidebar) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%234f46e5' d='M64 64c0-17.7-14.3-32-32-32S0 46.3 0 64V400c0 44.2 35.8 80 80 80H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H80c-9.2 0-16-6.8-16-16V64zm406.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L320 210.7l-57.4-57.4c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L240 221.3l57.4 57.4c12.5 12.5 32.8 12.5 45.3 0l128-128z'/%3E%3C/svg%3E">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 min-h-screen transition-colors duration-300">

    @auth
        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 bg-white dark:bg-gray-800 shadow-xl w-64 md:w-72 z-40 transform -translate-x-full md:translate-x-0 sidebar-transition flex flex-col pt-5"
            id="sidebar">
            <div class="flex items-center justify-center mb-8 px-4">
                <i class="fa-solid fa-chart-line text-primary text-3xl mr-3"></i>
                <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">
                    Habit Tracker</h2>
            </div>

            <div class="px-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    @if(auth()->user()->profile_image)
                        <img src="{{ Storage::url(auth()->user()->profile_image) }}" alt="Profile"
                            class="w-12 h-12 rounded-full object-cover border-2 border-primary">
                    @else
                        <div
                            class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xl">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                    <i class="fa-solid fa-gauge w-5 text-center"></i> Dashboard
                </a>

                <a href="{{ route('routines.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('routines.*') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                    <i class="fa-solid fa-puzzle-piece w-5 text-center"></i> Manage Routine
                </a>

                <a href="{{ route('journal.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('journal.*') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                    <i class="fa-solid fa-book-journal-whills w-5 text-center"></i> Wellness Journal
                </a>

                <a href="{{ route('leaderboard.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('leaderboard.*') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                    <i class="fa-solid fa-trophy w-5 text-center"></i> Global Leaderboard
                </a>

                <a href="{{ route('profile.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('profile.*') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                    <i class="fa-solid fa-user w-5 text-center"></i> Profile
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.users') ? 'bg-primary text-white hover:bg-primary dark:hover:bg-primary' : '' }}">
                        <i class="fa-solid fa-users w-5 text-center"></i> Manage Users
                    </a>
                @endif

                <button onclick="toggleTheme()"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-left">
                    <i class="fa-solid fa-moon w-5 text-center" id="theme-icon"></i> <span id="theme-text">Dark Mode</span>
                </button>
            </nav>

            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="md:ml-72 min-h-screen flex flex-col">
            <!-- Header for mobile -->
            <header
                class="bg-white dark:bg-gray-800 shadow-sm md:hidden flex items-center justify-between p-4 z-30 relative">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-primary text-xl"></i>
                    <h1 class="text-xl font-bold">Habit Tracker</h1>
                </div>
                <button id="mobileSidebarToggle" class="text-gray-500 focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </header>

            <main class="flex-1 p-6 lg:p-10 relative">
                @yield('content')
            </main>
        </div>

        <!-- Mobile Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>
    @else
        <main class="min-h-screen">
            @yield('content')
        </main>
    @endauth

    <!-- jQuery and Toastr JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // Init Theme
        const storedTheme = localStorage.getItem('theme') || (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
        if (storedTheme) {
            document.documentElement.className = storedTheme;
            updateThemeUI(storedTheme);
        }

        function toggleTheme() {
            const html = document.documentElement;
            const newTheme = html.classList.contains('dark') ? 'light' : 'dark';
            html.className = newTheme;
            localStorage.setItem('theme', newTheme);
            updateThemeUI(newTheme);
        }

        function updateThemeUI(theme) {
            const icon = document.getElementById('theme-icon');
            const text = document.getElementById('theme-text');
            if (icon && text) {
                if (theme === 'dark') {
                    icon.className = 'fa-solid w-5 text-center fa-sun text-yellow-500';
                    text.innerText = 'Light Mode';
                } else {
                    icon.className = 'fa-solid w-5 text-center fa-moon text-gray-500';
                    text.innerText = 'Dark Mode';
                }
            }
        }

        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('mobileSidebarToggle');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });
            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }

        // Toasts
        toastr.options = { "positionClass": "toast-bottom-right", "progressBar": true };
        @if(Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif
        @if(Session::has('error'))
            toastr.error("{{ Session::get('error') }}");
        @endif
        @if($errors->any())
            @foreach($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif

            @if(Session::has('trigger_confetti'))
                var duration = 3 * 1000;
                var animationEnd = Date.now() + duration;
                var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 100 };

                function randomInRange(min, max) {
                    return Math.random() * (max - min) + min;
                }

                var interval = setInterval(function () {
                    var timeLeft = animationEnd - Date.now();

                    if (timeLeft <= 0) {
                        return clearInterval(interval);
                    }

                    var particleCount = 50 * (timeLeft / duration);

                    confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
                    confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
                }, 250);
            @endif

        @if(Session::has('level_up'))
            toastr.success("🌟 Congratulations! You ranked up to Level {{ Session::get('level_up') }}!");
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        @endif
    </script>

    @stack('scripts')
</body>

</html>