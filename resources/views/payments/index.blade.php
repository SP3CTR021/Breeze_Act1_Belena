<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-700">💳 Payment Details</h3>
                <a href="{{ route('dashboard') }}">
                    <x-secondary-button>← Dashboard</x-secondary-button>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-green-400">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Total Collected</p>
                    <p class="text-2xl font-bold text-gray-800">₱45,200</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-400">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Pending Payments</p>
                    <p class="text-2xl font-bold text-gray-800">₱12,800</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-red-400">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Cancelled / Refunded</p>
                    <p class="text-2xl font-bold text-gray-800">₱3,500</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking Ref</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#PAY-001</td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">#BK-001</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Juan Dela Cruz</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">₱18,000</td>
                                <td class="px-6 py-4 text-sm text-gray-600">GCash</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-07-01</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#PAY-002</td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">#BK-002</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Maria Santos</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">₱6,400</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Cash</td>
                                <td class="px-6 py-4 text-sm text-gray-600">—</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#PAY-003</td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">#BK-003</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Pedro Reyes</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">₱30,000</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Bank Transfer</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-06-20</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>