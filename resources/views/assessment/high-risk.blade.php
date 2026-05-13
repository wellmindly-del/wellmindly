@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-red-100 rounded-lg mt-8 text-center">
    <h2 class="text-3xl font-bold text-red-600 mb-4">Important Notice</h2>
    <p class="mb-4 text-gray-800">Based on your responses, we recommend that you seek immediate support. This platform cannot provide sufficient help in high-risk situations.</p>
    <p class="mb-4 text-gray-700">Please contact one of the following:</p>
    <ul class="mb-6 text-left list-disc list-inside text-gray-700">
        <li>Local Emergency Services</li>
        <li>Your University Counseling Center</li>
        <li>Trusted family member or friend</li>
    </ul>
    <a href="{{ route('home') }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Return Home</a>
</div>
@endsection
