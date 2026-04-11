<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-700">📂 All Bookings</h3>
                <div class="flex gap-3">
                    <a href="{{ route('bookings.create') }}">
                        <x-primary-button>+ New Booking</x-primary-button>
                    </a>
                    <a href="{{ route('dashboard') }}">
                        <x-secondary-button>← Dashboard</x-secondary-button>
                    </a>
                </div>
            </div>
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guest Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-In</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-Out</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guests</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($bookings as $booking)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#BK-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $booking->customer->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->room->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->check_in }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->check_out }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->num_guests }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'confirmed' => 'bg-green-100 text-green-800',
                                            'pending'   => 'bg-yellow-100 text-yellow-800',
                                            'completed' => 'bg-gray-100 text-gray-600',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colors[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    @if($booking->status === 'pending')
                                        <form method="POST" action="{{ route('bookings.approve', $booking->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:underline">Approve</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}" class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No bookings found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>