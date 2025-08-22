@extends('layouts.app')

@section('title', 'Edit Prize')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Prize: {{ $prize->name }}</h1>

        <form action="{{ route('prizes.update', $prize) }}" method="POST">
            @method('PUT')
            @include('prizes._form', ['submitButtonText' => 'Update Prize'])
        </form>
    </div>
@endsection
