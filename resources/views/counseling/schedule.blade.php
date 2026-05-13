@extends('ftemplate.layout')
@section('title') Schedule Session @endsection

@section('main')
<div class="max-w-2xl mx-auto mt-10 p-6 bg-white/10 backdrop-blur-lg rounded-2xl text-white">
    <h2 class="text-3xl font-bold mb-4 text-center">Schedule Your Session</h2>
    <p class="mb-6 text-center">Counselor: <strong>{{ $counselor->user->name }}</strong></p>

    <form method="POST" action="{{ route('counseling.schedule.save') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Preferred Date & Time</label>
            <input type="datetime-local" name="scheduled_at" class="w-full border rounded px-3 py-2 bg-white/20 text-white" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Session Mode</label>
            <select name="session_mode" class="w-full border rounded px-3 py-2 bg-white/20 text-white" required>
                <option value="online">Online</option>
                <option value="offline">Offline</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 py-2 rounded">Confirm & Schedule</button>
    </form>
</div>
@endsection
