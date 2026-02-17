<!DOCTYPE html>
<html lang="id" x-data="{ 
          darkMode: localStorage.getItem('darkMode') === 'true',
          sidebarOpen: false,
          productOpen: {{ request()->is('products*') ? 'true' : 'false' }},
          mahasiswaOpen: {{ request()->is('mahasiswa*') ? 'true' : 'false' }}
      }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.4s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        * {
            transition-property: color, background-color, border-color, transform, box-shadow;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        .sidebar-item {
            position: relative;
            overflow: hidden;
        }

        .sidebar-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%) scaleY(0);
            width: 3px;
            height: 60%;
            background: linear-gradient(to bottom, #3B82F6, #8B5CF6);
            border-radius: 0 4px 4px 0;
            transition: transform 0.3s ease;
        }

        .sidebar-item:hover::before,
        .sidebar-item.active::before {
            transform: translateY(-50%) scaleY(1);
        }

        .active-indicator {
            position: absolute;
            right: 12px;
            width: 8px;
            height: 8px;
            background: #10B981;
            border-radius: 50%;
            box-shadow: 0 0 10px #10B981;
            animation: pulse 2s infinite;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu.open {
            max-height: 500px;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100 font-sans antialiased">

    <!-- HEADER -->
    <header
        class="fixed top-0 left-0 right-0 h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 z-50">
        <div class="flex items-center justify-between h-full px-4 lg:px-6">

            <!-- Kiri -->
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="/" class="flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-xl">PS</span>
                    </div>
                    <div class="hidden sm:block">
                        <span
                            class="font-bold text-lg bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                            Prabroro - Sawit Store
                        </span>
                    </div>
                </a>
            </div>

            <!-- Kanan -->
            <div class="flex items-center gap-4">

                <!-- Dark Mode -->
                <button @click="darkMode = !darkMode"
                    class="p-2.5 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-yellow-400 hover:shadow-md transition-all">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                    </svg>
                </button>

                @if (session('admin'))
                    <div class="flex items-center gap-3 pl-4 border-l border-gray-200 dark:border-gray-700">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ session('admin')['name'] }}
                            </p>
                            <p class="text-xs text-red-500">● Tidur</p>
                        </div>
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(session('admin')['name'], 0, 1) }}
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-md hover:shadow-xl transition-all">
                        Sudah Muak? Login Dulu!
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed left-0 top-16 bottom-0 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform transition-all duration-300 lg:translate-x-0 z-40 shadow-xl lg:shadow-none overflow-y-auto">

        <nav class="p-3 space-y-1">

            <!-- Dashboard -->
            <a href="/"
                class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('/') ? 'active bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                <div
                    class="w-9 h-9 rounded-lg {{ request()->is('/') ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <span class="font-medium">Dashboard</span>
                @if (request()->is('/'))
                    <span class="active-indicator"></span>
                @endif
            </a>

            <!-- KATEGORI PRODUCT -->
            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Product
                </p>
            </div>

            <!-- Product Menu dengan Submenu -->
            <div>
                <button @click="productOpen = !productOpen"
                    class="w-full sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('product*') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                    <div
                        class="w-9 h-9 rounded-lg {{ request()->is('product*') ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="font-medium flex-1 text-left">Product</span>
                    <svg :class="productOpen ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Submenu Product -->
                <div x-show="productOpen" x-transition class="pl-4 mt-1 space-y-1">
                    <a href="{{ route('product.index') }}"
                        class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->routeIs('product.index') && !request()->is('product/create') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        <span>Daftar Product</span>
                    </a>

                    @if(session('admin'))
                        <a href="{{ route('product.create') }}"
                            class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->is('product/create') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Product</span>
                        </a>

                        <a href="{{ route('product.trash') }}"
                            class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->is('product-trash') ? 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Trash Product</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- KATEGORI MAHASISWA -->
            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    Mahasiswa</p>
            </div>

            <!-- Mahasiswa Menu dengan Submenu -->
            <div>
                <button @click="mahasiswaOpen = !mahasiswaOpen"
                    class="w-full sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('mahasiswa*') || request()->is('mahasiswa-trash') ? 'text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                    <div
                        class="w-9 h-9 rounded-lg {{ request()->is('mahasiswa*') || request()->is('mahasiswa-trash') ? 'bg-purple-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="font-medium flex-1 text-left">Mahasiswa</span>
                    <svg :class="mahasiswaOpen ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Submenu Mahasiswa -->
                <div x-show="mahasiswaOpen" x-transition class="pl-4 mt-1 space-y-1">
                    <a href="{{ route('mahasiswa.index') }}"
                        class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->routeIs('mahasiswa.index') && !request()->is('mahasiswa/create') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        <span>Daftar Mahasiswa</span>
                    </a>

                    @if(session('admin'))
                        <a href="{{ route('mahasiswa.create') }}"
                            class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->is('mahasiswa/create') ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span>Tambah Mahasiswa</span>
                        </a>

                        <!-- TRASH MAHASISWA - TAMBAHKAN INI -->
                        <a href="{{ route('mahasiswa.trash') }}"
                            class="sidebar-item flex items-center gap-3 px-4 py-2 rounded-lg text-sm transition-all {{ request()->is('mahasiswa-trash') ? 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Trash Mahasiswa</span>
                        </a>
                    @endif
                </div>
            </div>

            @if(session('admin'))
                <div class="my-4 border-t border-gray-200 dark:border-gray-700"></div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                        <div
                            class="w-9 h-9 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-500 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <span class="font-medium">Sudah cape? Logout</span>
                    </button>
                </form>
            @endif
        </nav>

        <!-- Footer Sidebar -->
        <div
            class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span>Mana Ijazah Asli Jokowi???
                    <br>
                    Infokan My Sawit.
                </span>
            </div>
        </div>
    </aside>

    <!-- Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition
        class="fixed inset-0 bg-black/30 backdrop-blur-sm lg:hidden z-30" x-cloak></div>

    <!-- MAIN CONTENT -->
    <main class="lg:ml-64 pt-16 min-h-screen">
        <div class="p-4 lg:p-8 animate-fade-in">
            @yield('content')
        </div>
    </main>

</body>

</html>