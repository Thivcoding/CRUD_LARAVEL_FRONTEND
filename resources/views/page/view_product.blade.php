@extends('master')

@section('title', 'Table Product')

@section('titleHeader','Table Product')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow rounded-xl p-6 hover:scale-105 transition flex items-center gap-4">
            <i class="bi bi-people-fill text-3xl text-slate-700"></i>
            <div>
                <h3 class="text-gray-500">Total Users</h3>
                <p class="text-3xl font-bold text-slate-800">1,245</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-xl p-6 hover:scale-105 transition flex items-center gap-4">
            <i class="bi bi-cart-check-fill text-3xl text-blue-600"></i>
            <div>
                <h3 class="text-gray-500">Orders</h3>
                <p class="text-3xl font-bold text-slate-800">327</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-xl p-6 hover:scale-105 transition flex items-center gap-4">
            <i class="bi bi-currency-dollar text-3xl text-green-600"></i>
            <div>
                <h3 class="text-gray-500">Revenue</h3>
                <p class="text-3xl font-bold text-green-600">$8,450</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Product Table -->
    <div class="bg-white shadow rounded-xl p-6">
        <h3 class="text-lg font-semibold mb-4">Products List</h3>
        <table class="w-full text-left table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="py-2 px-4 border-b">#</th>
                    <th class="py-2 px-4 border-b">Product Name</th>
                    <th class="py-2 px-4 border-b">Image</th>
                    <th class="py-2 px-4 border-b">Price</th>
                    <th class="py-2 px-4 border-b">Quantity</th>
                    <th class="py-2 px-4 border-b">Status</th>
                    <th class="py-2 px-4 border-b">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="py-2 px-4">{{ $product->id }}</td>
                    <td class="py-2 px-4">{{ $product->name }}</td>
                    <td class="py-2 px-4">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">No Image</span>
                        @endif
                    </td>
                    <td class="py-2 px-4">${{ $product->price }}</td>
                    <td class="py-2 px-4">{{ $product->qty }}</td>
                    <td class="py-2 px-4">
                        @if($product->status == 1)
                            <span class="text-green-600 font-semibold"><i class="bi bi-check-circle-fill"></i> Active</span>
                        @else
                            <span class="text-red-600 font-semibold"><i class="bi bi-x-circle-fill"></i> Inactive</span>
                        @endif
                    </td>
                    <td class="py-2 px-4  ">
                        <div class="flex items-center justify-center gap-2 h-full">
                            <a href="{{route('edit',$product->id)}}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-500 flex items-center gap-1">
                             <i class="bi bi-pencil-fill"></i> Edit
                            </a>
                            <form action="{{route('delete',$product->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-500 flex items-center gap-1">
                                    <i class="bi bi-trash-fill"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
@endsection
