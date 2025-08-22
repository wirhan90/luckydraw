@extends('layouts.app')

@section('title', 'Prizes Management')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Manage Prizes 🏆</h1>
            <a href="{{ route('prizes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">
                Add New Prize
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prize Name</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Quantity</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-200">
                    @forelse ($prizes as $prize)
                        <tr>
                            <td class="py-4 px-6 whitespace-nowrap font-medium">{{ $prize->name }}</td>
                            <td class="py-4 px-6 whitespace-nowrap">{{ $prize->quantity }}</td>
                            <td class="py-4 px-6 whitespace-nowrap font-bold text-green-600">{{ $prize->available_quantity }}</td>
                            <td class="py-4 px-6 whitespace-nowrap flex items-center space-x-4">
                                <a href="{{ route('prizes.edit', $prize) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                <form action="{{ route('prizes.destroy', $prize) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this prize?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 px-6 text-center text-gray-500">No prizes have been added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $prizes->links() }}
        </div>
    </div>
@endsection
