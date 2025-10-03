<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body class="bg-gray-100 font-sans">
    <!-- Sidebar + Content Wrapper -->
    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-slate-900 to-slate-700 text-white p-6">
            <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
                <i class="bi bi-speedometer2"></i> MyDashboard
            </h1>
            <nav>
                <ul class="space-y-4">
                    <li><a href="/dashboard" class="block py-2 px-3 rounded-lg hover:bg-slate-600 flex items-center gap-2"><i class="bi bi-house-door-fill"></i> Dashboard</a></li>
                    <li><a href="{{route('showForm')}}" class="block py-2 px-3 rounded-lg hover:bg-slate-600 flex items-center gap-2"><i class="bi bi-plus-circle"></i> Products</a></li>
                    <li><a href="{{route('show')}}" class="block py-2 px-3 rounded-lg hover:bg-slate-600 flex items-center gap-2"><i class="bi bi-box-seam-fill text-lg"></i> View Product</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            
            <!-- Top Navbar -->
            <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
                <h2 class="text-3xl font-semibold">@yield('titleHeader')</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Hello, Vanthiv 👋</span>
                    <button class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6 bg-gray-100 flex-1 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
