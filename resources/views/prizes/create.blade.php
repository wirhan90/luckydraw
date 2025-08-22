@extends('layouts.app')

@section('title', 'Add New Prize')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Add a New Prize</h1>

        <form action="{{ route('prizes.store') }}" method="POST">
            @include('prizes._form', ['submitButtonText' => 'Create Prize'])
        </form>
    </div>
@endsection
