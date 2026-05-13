@extends('ftemplate.layout')
@section('title') Counseling Consent @endsection

@section('main')
<div class="flex justify-center items-center min-h-screen bg-gradient-to-r from-blue-900 to-indigo-900">
    <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-xl max-w-xl w-full text-white text-center">
        <h2 class="text-3xl font-bold mb-4">Counseling Consent</h2>
        <p class="mb-4">Please read carefully before proceeding with online counseling.</p>

        <ul class="text-left mb-6 list-disc list-inside text-white">
            <li>Scope of online counseling</li>
            <li>Your rights & confidentiality</li>
            <li>Privacy & safety measures</li>
        </ul>

        <form method="POST" action="{{ route('counseling.consent.save') }}">
            @csrf
            <button type="submit" class="px-6 py-3 rounded-full bg-blue-500 hover:bg-blue-600 transition">
                Yes, I Understand & Agree →
            </button>
        </form>
    </div>
</div>
@endsection
