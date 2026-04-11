<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-700"> New Booking Form</h3>
                <a href="{{ route('dashboard') }}">
                    <x-secondary-button>← Back to Dashboard</x-secondary-button>
                </a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('bookings.store') }}" class="space-y-6">
                        @csrf

                        <p class="font-medium text-gray-700 border-b pb-2">Guest Information</p>

                        <div>
                            <x-input-label for="customer_name" :value="__('Guest Name')" />
                            <x-text-input id="customer_name" name="customer_name" type="text"
                                class="mt-1 block w-full" :value="old('customer_name')"
                                placeholder="Full name of the guest" required autofocus />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="customer_email" :value="__('Email')" />
                                <x-text-input id="customer_email" name="customer_email" type="email"
                                    class="mt-1 block w-full" :value="old('customer_email')" required />
                                <x-input-error :messages="$errors->get('customer_email')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="customer_phone" :value="__('Phone')" />
                                <x-text-input id="customer_phone" name="customer_phone" type="text"
                                    class="mt-1 block w-full" :value="old('customer_phone')" required />
                                <x-input-error :messages="$errors->get('customer_phone')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="customer_address" :value="__('Address')" />
                            <x-text-input id="customer_address" name="customer_address" type="text"
                                class="mt-1 block w-full" :value="old('customer_address')" required />
                            <x-input-error :messages="$errors->get('customer_address')" class="mt-2" />
                        </div>

                        <p class="font-medium text-gray-700 border-b pb-2 pt-2">Booking Details</p>

                        <div>
                            <x-input-label for="room_id" :value="__('Select Room')" />
                            <select id="room_id" name="room_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required>
                                <option value="">-- Choose a Room --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} – ₱{{ number_format($room->price_per_night, 2) }}/night
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('room_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="check_in" :value="__('Check-In Date')" />
                                <x-text-input id="check_in" name="check_in" type="date"
                                    class="mt-1 block w-full" :value="old('check_in')" required />
                                <x-input-error :messages="$errors->get('check_in')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="check_out" :value="__('Check-Out Date')" />
                                <x-text-input id="check_out" name="check_out" type="date"
                                    class="mt-1 block w-full" :value="old('check_out')" required />
                                <x-input-error :messages="$errors->get('check_out')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="num_guests" :value="__('Number of Guests')" />
                            <x-text-input id="num_guests" name="num_guests" type="number"
                                class="mt-1 block w-full" :value="old('num_guests', 1)"
                                min="1" max="10" required />
                            <x-input-error :messages="$errors->get('num_guests')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="special_requests" :value="__('Special Requests (Optional)')" />
                            <textarea id="special_requests" name="special_requests" rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="Any special requests or notes...">{{ old('special_requests') }}</textarea>
                            <x-input-error :messages="$errors->get('special_requests')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <x-primary-button>{{ __('Confirm Booking') }}</x-primary-button>
                            <a href="{{ route('bookings.index') }}" class="text-sm text-gray-600 hover:underline">View All Bookings</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>