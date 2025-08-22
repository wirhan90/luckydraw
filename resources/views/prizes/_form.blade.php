@csrf
<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Prize Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $prize->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g., Shopping Voucher Rp. 100.000" required>
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $prize->quantity ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g., 15" min="1" required>
        @error('quantity')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex justify-end space-x-4">
    <a href="{{ route('prizes.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 font-semibold">
        Cancel
    </a>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold transition duration-300">
        {{ $submitButtonText ?? 'Save Prize' }}
    </button>
</div>
