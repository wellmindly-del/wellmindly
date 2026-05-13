@extends('ftemplate.layout')

@section('title')
Emotional Check-In - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}
@endsection

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-lg mt-8">
    <h2 class="text-3xl font-bold mb-4 text-center text-blue-600">Wellbeing Assessment</h2>
    <p class="text-gray-600 mb-6 text-center">Answer the following questions honestly to help us understand your wellbeing.</p>

    <form method="POST" action="{{ route('assessment.submit') }}">
        @csrf

        @foreach($questions as $q)
            <div class="mb-6">
                <p class="font-semibold mb-2 text-gray-800">{{ $q['question'] }}</p>
                <div class="space-y-2">
                    @foreach($q['options'] as $opt)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $opt['value'] }}" required class="accent-blue-500">
                            <span>{{ $opt['text'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="mb-6">
            <label class="font-semibold text-gray-800">Suicidal thoughts / high-risk indicator</label>
            <select name="suicide_score" class="mt-2 w-full border rounded px-3 py-2">
                <option value="0">None</option>
                <option value="3">Mild</option>
                <option value="5">Moderate</option>
                <option value="10">Severe</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700 transition">
            Submit Assessment
        </button>
    </form>
</div>
@endsection
