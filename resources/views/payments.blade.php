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
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($totalCollected, 2) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-400">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Pending Payments</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($totalPending, 2) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-red-400">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Cancelled / Refunded</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($totalRefunded, 2) }}</p>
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
                            @forelse($payments as $payment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#PAY-{{ str_pad($payment->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">#BK-{{ str_pad($payment->booking_id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $payment->booking->customer->name }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">₱{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->method }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $payment->date_paid ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'paid'     => 'bg-green-100 text-green-800',
                                            'pending'  => 'bg-yellow-100 text-yellow-800',
                                            'refunded' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colors[$payment->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-400">No payment records found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>