@extends('ftemplate.layout')
@section('title') Session Confirmed @endsection

@section('main')
<div class="flex justify-center items-center min-h-screen bg-gradient-to-r from-green-900 to-teal-900">
    <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl text-center text-white max-w-lg w-full">
        <h2 class="text-3xl font-bold mb-4">Session Scheduled!</h2>
        <p class="mb-4">Your counseling session has been successfully scheduled. You will receive a confirmation email and calendar invite shortly.</p>
        <a href="{{ route('dashboard') }}" class="inline-block bg-green-500 px-6 py-2 rounded hover:bg-green-600 transition">Go to Dashboard</a>
    </div>
</div>
@endsection
