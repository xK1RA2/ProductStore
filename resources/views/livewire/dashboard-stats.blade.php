<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Total Users -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-sm font-medium text-gray-500">Total Customers</h2>
        <p class="mt-1 text-3xl font-semibold text-blue-600">{{ $totalCustomers }}</p>
    </div>

    <!-- Total Products -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-sm font-medium text-gray-500">Total Products</h2>
        <p class="mt-1 text-3xl font-semibold text-green-600">{{ $totalProducts }}</p>
    </div>

    <!-- Total Profit -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-sm font-medium text-gray-500">Total Profit</h2>
        <p class="mt-1 text-3xl font-semibold text-purple-600">${{ number_format($totalProfit, 2) }}</p>
    </div>
</div>
