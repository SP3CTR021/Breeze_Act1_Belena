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
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#BK-001</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Juan Dela Cruz</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Room 101 – Ocean Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-07-01</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-07-05</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Confirmed</span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="#" class="text-blue-600 hover:underline">View</a>
                                    <a href="#" class="text-red-500 hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#BK-002</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Maria Santos</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Room 102 – Garden Deluxe</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-07-10</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-07-12</td>
                                <td class="px-6 py-4 text-sm text-gray-600">3</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="#" class="text-blue-600 hover:underline">View</a>
                                    <a href="#" class="text-red-500 hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700 font-mono">#BK-003</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Pedro Reyes</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Room 104 – Family Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-06-20</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2025-06-25</td>
                                <td class="px-6 py-4 text-sm text-gray-600">4</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600">Completed</span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="#" class="text-blue-600 hover:underline">View</a>
                                    <span class="text-gray-300">Cancel</span>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>