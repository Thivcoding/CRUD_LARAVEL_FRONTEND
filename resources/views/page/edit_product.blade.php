@extends('master')

@section('title', 'Update Products')

@section('titleHeader','Update Products')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-lg">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('update', $products->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        
        @csrf
        @method('PUT') <!-- Important for Update -->

        <!-- Products Name -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="name">Products Name</label>
            <input type="text" name="name" id="name" 
                   value="{{$products->name}}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Price, Quantity, Status Row -->
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="price">Price</label>
                <input type="number" name="price" id="price" step="0.01"
                       value="{{ $products->price}}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="qty">Quantity</label>
                <input type="number" name="qty" id="qty" 
                       value="{{$products->qty}}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-1" for="status">Status</label>
                <select name="status" id="status"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" {{ $products->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $products->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="description">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{$products->description }}</textarea>
        </div>

        <!-- Current Image -->
        <div>
            <label class="block text-gray-700 font-medium mb-1" for="image">Products Image</label>
            @if($products->image)
                <img src="{{ asset($products->image) }}" alt="Products Image" class="w-32 h-32 mb-2">
            @endif
            <input type="file" name="image" id="image" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="hidden" name="_image" value="{{ $products->image }}">
        </div>

        <!-- Submit Button -->
        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-500 transition">
                Update Products
            </button>
        </div>
    </form>

</div>
@endsection
