@extends('layouts.app')
@section('title', 'Edit Participant')
@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Participant: {{ $participant->name }}</h1>
        <form action="{{ route('participants.update', $participant) }}" method="POST">
            @method('PUT')
            @include('participants._form', ['submitButtonText' => 'Update Participant'])
        </form>
    </div>
@endsection
