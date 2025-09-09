<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم - جوايل فرش')</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            text-align: right;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-green-800 text-white w-64 flex-shrink-0">
            <div class="p-6">
                <h1 class="text-2xl font-bold">جوايل فرش</h1>
                <p class="text-green-200 text-sm">لوحة التحكم</p>
            </div>

            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.dashboard') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-tachometer-alt ml-3"></i>
                    الرئيسية
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.products.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-box ml-3"></i>
                    المنتجات
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.categories.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-tags ml-3"></i>
                    الفئات
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.orders.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-shopping-cart ml-3"></i>
                    الطلبات
                </a>

                <a href="{{ route('admin.boxes.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.boxes.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-gift ml-3"></i>
                    البوكسات
                </a>

                <a href="{{ route('admin.customers.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.customers.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-users ml-3"></i>
                    العملاء
                </a>

                <a href="{{ route('admin.delivery-zones.index') }}"
                    class="flex items-center px-6 py-3 text-white hover:bg-green-700 {{ request()->routeIs('admin.delivery-zones.*') ? 'bg-green-700' : '' }}">
                    <i class="fas fa-map-marker-alt ml-3"></i>
                    مناطق التوصيل
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page-title', 'لوحة التحكم')</h2>

                    <div class="flex items-center space-x-4 space-x-reverse">
                        <div class="relative">
                            <button class="flex items-center text-gray-600 hover:text-gray-800">
                                <i class="fas fa-bell text-lg"></i>
                                <span
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                            </button>
                        </div>

                        <div class="flex items-center">
                            <img src="https://via.placeholder.com/40" alt="Admin" class="h-8 w-8 rounded-full">
                            <span class="mr-2 text-gray-700">المدير</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>

</html>
