@extends('ftemplate.layout')
@section('title') Counselor Matching @endsection

@section('main')
<div class="max-w-3xl mx-auto mt-10 p-6 bg-white/10 backdrop-blur-lg rounded-2xl text-white">
    <h2 class="text-3xl font-bold mb-6 text-center">Counselor Matching Quiz</h2>

    <form method="POST" action="{{ route('counseling.match.save') }}">
        @csrf
        @foreach($questions as $q)
            <div class="mb-4">
                <p class="font-semibold mb-2">{{ $q['question'] }}</p>
                <select name="answers[{{ $q['id'] }}]" class="w-full border rounded px-3 py-2 bg-white/20 text-white" required>
                    <option value="">Select</option>
                    @foreach($q['options'] as $opt)
                        <option value="{{ $opt }}">{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <button type="submit" class="w-full bg-purple-500 hover:bg-purple-600 py-2 rounded mt-4">Submit Quiz</button>
    </form>
</div>
@endsection
