<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-1">Welcome back, {{ Auth::user()->name }}! 🏨</h3>
                    <p class="text-gray-500">Manage your hotel bookings from here.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <a href="{{ route('rooms.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md transition hover:bg-blue-50 border border-transparent hover:border-blue-200">
                    <div class="text-3xl mb-2"></div>
                    <h4 class="font-semibold text-lg text-gray-800">Rooms</h4>
                    <p class="text-sm text-gray-500 mt-1">View all available rooms</p>
                </a>

                <a href="{{ route('bookings.create') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md transition hover:bg-green-50 border border-transparent hover:border-green-200">
                    <div class="text-3xl mb-2"></div>
                    <h4 class="font-semibold text-lg text-gray-800">New Booking</h4>
                    <p class="text-sm text-gray-500 mt-1">Create a new booking</p>
                </a>

                <a href="{{ route('bookings.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md transition hover:bg-yellow-50 border border-transparent hover:border-yellow-200">
                    <div class="text-3xl mb-2"></div>
                    <h4 class="font-semibold text-lg text-gray-800">Booking List</h4>
                    <p class="text-sm text-gray-500 mt-1">See all bookings</p>
                </a>

                <a href="{{ route('customers.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md transition hover:bg-purple-50 border border-transparent hover:border-purple-200">
                    <div class="text-3xl mb-2"></div>
                    <h4 class="font-semibold text-lg text-gray-800">Customers</h4>
                    <p class="text-sm text-gray-500 mt-1">Manage guest information</p>
                </a>

                <a href="{{ route('payments.index') }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md transition hover:bg-red-50 border border-transparent hover:border-red-200">
                    <div class="text-3xl mb-2"></div>
                    <h4 class="font-semibold text-lg text-gray-800">Payments</h4>
                    <p class="text-sm text-gray-500 mt-1">View payment details</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>