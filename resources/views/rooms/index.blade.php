<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Rooms') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-700">🛏️ Room Listings</h3>
                <a href="{{ route('dashboard') }}">
                    <x-secondary-button>← Back to Dashboard</x-secondary-button>
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price / Night</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">101</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Ocean Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2 Adults</td>
                                <td class="px-6 py-4 text-sm text-gray-600">₱4,500</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('bookings.create') }}" class="text-blue-600 hover:underline text-sm">Book Now</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">102</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Garden Deluxe</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Deluxe</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2 Adults, 1 Child</td>
                                <td class="px-6 py-4 text-sm text-gray-600">₱3,200</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('bookings.create') }}" class="text-blue-600 hover:underline text-sm">Book Now</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">103</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Standard Room A</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Standard</td>
                                <td class="px-6 py-4 text-sm text-gray-600">1 Adult</td>
                                <td class="px-6 py-4 text-sm text-gray-600">₱1,800</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Occupied</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-400">—</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">104</td>
                                <td class="px-6 py-4 text-sm text-gray-800 font-medium">Family Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Suite</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2 Adults, 2 Children</td>
                                <td class="px-6 py-4 text-sm text-gray-600">₱6,000</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('bookings.create') }}" class="text-blue-600 hover:underline text-sm">Book Now</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>