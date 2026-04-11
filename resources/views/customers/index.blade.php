<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customers / Guests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-700">👥 Guest Information</h3>
                <a href="{{ route('dashboard') }}">
                    <x-secondary-button>← Dashboard</x-secondary-button>
                </a>
            </div>
            <div class="bg-white shadow-sm sm:rounded-lg mb-6 p-4">
                <form method="GET" action="{{ route('customers.index') }}" class="flex gap-3 items-center">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search guest name or email..."
                        class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                    />
                    <x-primary-button type="submit">Search</x-primary-button>
                    @if(request('search'))
                        <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:underline">Clear</a>
                    @endif
                </form>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Bookings</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">1</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">J</div>
                                        <span class="text-sm font-medium text-gray-800">Juan Dela Cruz</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">juan@example.com</td>
                                <td class="px-6 py-4 text-sm text-gray-600">+63 912 345 6789</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Davao City</td>
                                <td class="px-6 py-4 text-sm text-gray-600">3</td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:underline">View Bookings</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">2</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-pink-100 flex items-center justify-center text-pink-700 font-bold text-sm">M</div>
                                        <span class="text-sm font-medium text-gray-800">Maria Santos</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">maria@example.com</td>
                                <td class="px-6 py-4 text-sm text-gray-600">+63 917 654 3210</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Cebu City</td>
                                <td class="px-6 py-4 text-sm text-gray-600">1</td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:underline">View Bookings</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">3</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-sm">P</div>
                                        <span class="text-sm font-medium text-gray-800">Pedro Reyes</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">pedro@example.com</td>
                                <td class="px-6 py-4 text-sm text-gray-600">+63 920 111 2222</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Manila</td>
                                <td class="px-6 py-4 text-sm text-gray-600">2</td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:underline">View Bookings</a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>