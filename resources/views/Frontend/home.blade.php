<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="w-full h-[100px] sticky top-0 z-50 flex items-center justify-between px-6 lg:px-16 bg-white shadow">

        <!-- Logo & Menu -->
        <div class="lg:w-[50%] h-full flex items-center gap-32">
            <!-- Logo -->
            <a href="/" class="h-full">
                <img src="https://i.pinimg.com/originals/4a/38/7b/4a387bda853bca3782d73234c786a150.png" 
                     alt="logo" 
                     class="w-[80px] lg:w-[100px] h-full lg:py-3 py-4 object-contain" />
            </a>

            <!-- Menu (large screens) -->
            <ul class="hidden lg:flex gap-16">
                @foreach($menu as $item)
                    <li class="group relative">
                        <a href="{{ $item['url'] }}" class="text-xl font-medium group-hover:text-blue-500 transition">
                            {{ $item['name'] }}
                        </a>
                        <span class="absolute h-[3px] left-0 -bottom-1 bg-blue-500 w-0 group-hover:w-full transition-all duration-500 ease-in-out"></span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Icons & Search -->
        <div class="lg:w-1/2 h-full flex items-center justify-end gap-5">

            <!-- Search input (large screens) -->
            <div class="hidden lg:flex lg:w-[80%] h-full p-7 pl-14 relative">
                <input type="text" 
                       placeholder="Tell us what you need..."
                       class="w-full h-full border rounded-md outline-none px-5 pr-16 text-gray-500" />
                <i class="bi bi-search absolute top-10 right-12 text-gray-400 text-xl"></i>
            </div>

            <!-- Icons -->
            <div class="flex items-center gap-5">

                <!-- Heart / Favorites -->
                <a href="#" class="hidden lg:block text-xl text-gray-600 hover:text-blue-500">
                    <i class="bi bi-heart"></i>
                </a>

                <!-- Shopping bag with badge -->
                <div class="relative">
                    <div class="absolute -top-2 -right-2 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">1</div>
                    <a href="#" class="text-2xl lg:text-xl text-gray-600 hover:text-blue-500">
                        <i class="bi bi-bag"></i>
                    </a>
                </div>

                <!-- Sidebar toggle (small screens) -->
                <button class="lg:hidden text-2xl text-gray-600 hover:text-blue-500">
                    <i class="bi bi-list"></i>
                </button>

                <!-- User icon -->
                <a href="{{route('login')}}" class="hidden lg:block text-xl text-gray-600 hover:text-blue-500">
                    <i class="bi bi-person-circle"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="px-32 mx-auto py-8">

        <h1 class="text-4xl font-bold mb-8 text-center text-green-500 text-gray-800 uppercase">Welcome to <span class="text-red-500">Our Products</span></h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                    
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-56 object-cover">
                    @endif

                    <div class="p-6">
                        <h2 class="text-xl font-bold mb-2 text-gray-800">{{ $product->name }}</h2>
                        <p class="text-gray-600 mb-1">Price: ${{ $product->price }}</p>
                        <p class="text-gray-600 mb-1">Quantity: {{ $product->qty }}</p>
                        <p class="text-gray-600 mb-1">Status: 
                            <span class="{{ $product->status == 1 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                      
                        <!-- Add to Cart -->
                        <div class="w-full flex items-end py-3">
                            <button type="button" 
                                class="flex-1 bg-green-600  text-white px-3 py-2 rounded hover:bg-green-500 font-medium transition">
                                <i class="bi bi-cart-plus-fill mr-1"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
