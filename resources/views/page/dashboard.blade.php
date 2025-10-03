@extends('master')

@section('title', 'Dashboard')

@section('titleHeader','Dashboard')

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
@endsection
