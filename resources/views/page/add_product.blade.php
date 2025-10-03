@extends('master')

@section('title', 'Add Product')

@section('titleHeader','Add Product')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-lg">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <h2 class="text-2xl font-bold mb-6">Add New Product</h2>

    <form action="{{route('add')}}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Product Name -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="name">Product Name</label>
            <input  type="text" name="name" id="name" placeholder="Enter product name" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Price, Quantity, Status Row -->
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Price -->
            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="price">Price</label>
                <input  type="number" name="price" id="price" placeholder="Enter price" step="0.01" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Quantity -->
            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="qty">Quantity</label>
                <input  type="number" name="qty" id="qty" placeholder="Enter quantity" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Status -->
            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="status">Status</label>
                <select name="status" id="status" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>


        <!-- Description -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="description">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Enter product description" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <!-- Image -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="image">Product Image</label>
            <input  type="file" name="image" id="image" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Submit Button -->
        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-500 transition">
                Add Product
            </button>
        </div>
    </form>
</div>
@endsection
