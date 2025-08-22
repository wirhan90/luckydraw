@extends('layouts.app')
@section('title', 'Add New Participant')
@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Add New Participant</h1>
        <form action="{{ route('participants.store') }}" method="POST">
            @include('participants._form', ['submitButtonText' => 'Create Participant'])
        </form>
    </div>
@endsection
