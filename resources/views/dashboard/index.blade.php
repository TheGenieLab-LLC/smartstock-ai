@extends('layouts.app')

@section('title', 'SmartStock AI Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold mb-6">Inventory Forecasting Dashboard</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Total Products</h3>
                <p class="text-2xl font-bold">{{ $dashboardData['total_products'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Active Forecasts</h3>
                <p class="text-2xl font-bold">{{ $dashboardData['total_forecasts'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Forecast Accuracy</h3>
                <p class="text-2xl font-bold">{{ $dashboardData['accuracy_rate'] }}%</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Need Attention</h3>
                <p class="text-2xl font-bold text-red-600">{{ $dashboardData['products_needing_attention'] }}</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Forecasts -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-lg font-semibold">Recent Forecasts</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($dashboardData['recent_forecasts'] as $forecast)
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $forecast->product->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $forecast->forecast_date->format('M j, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold">{{ $forecast->predicted_quantity }}</p>
                                    <p class="text-xs text-gray-500">predicted units</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h2 class="text-lg font-semibold">Quick Actions</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <button class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                            Generate New Forecasts
                        </button>
                        <button class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700">
                            Sync Shopify Data
                        </button>
                        <button class="w-full bg-purple-600 text-white py-2 px-4 rounded hover:bg-purple-700">
                            Export Reports
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
