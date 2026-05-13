@extends('template.admin.layout')
@section('title', 'Meeting Summary Details')
@section('main')
<meta name="csrf-token" content="{{ csrf_token() }}">
    <main>
        @include('template.messege')
        
        <div class="max-w-5xl mx-auto px-4 py-6">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('admin.meeting.summaries') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Summaries
                </a>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            {{ $meeting->topic ?? 'Meeting Summary' }}
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Meeting ID: {{ $meeting->meeting_id ?? ($summary->meeting_id ?? 'N/A') }}
                        </p>
                    </div>
                    
                    @if($summary && $summary->status === 'completed')
                    <div class="flex items-center space-x-3">
                        @if($summary->summary_txt_path)
                        <a href="{{ route('admin.meeting.summary.download', [$summary->meeting_id, 'txt']) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download TXT
                        </a>
                        @endif
                        @if($summary->summary_pdf_path)
                        <a href="{{ route('admin.meeting.summary.download', [$summary->meeting_id, 'pdf']) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download PDF
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            @if(!$summary)
            <!-- No Summary Yet -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Summary Not Available Yet</h3>
                    <p class="text-gray-500">{{ $message ?? 'The meeting summary will be generated after the meeting recording is processed by Zoom.' }}</p>
                    
                    @if($meeting)
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg text-left">
                        <h4 class="font-medium text-gray-900 mb-2">Meeting Details</h4>
                        <dl class="text-sm space-y-2">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Topic:</dt>
                                <dd class="text-gray-900">{{ $meeting->topic }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Date:</dt>
                                <dd class="text-gray-900">{{ $meeting->start_date }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Time:</dt>
                                <dd class="text-gray-900">{{ $meeting->start_time_h }}</dd>
                            </div>
                        </dl>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <!-- Summary Content -->
            <div class="space-y-6">
                <!-- Status & Meta -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            @if($summary->status === 'completed')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    ✓ Completed
                                </span>
                            @elseif($summary->status === 'processing')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    ⏳ Processing
                                </span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                    ✕ Failed
                                </span>
                            @endif
                            <span class="text-sm text-gray-500">
                                Generated on {{ $summary->created_at->format('F j, Y \a\t g:i A') }}
                            </span>
                        </div>
                        
                        @if($meeting)
                        <div class="text-right text-sm text-gray-500">
                            <div>Meeting Date: {{ $meeting->start_date }}</div>
                            <div>Duration: {{ $meeting->duration ?? 30 }} minutes</div>
                        </div>
                        @endif
                    </div>
                </div>

                @if($summary->status === 'failed')
                <!-- Error Message -->
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Summary Generation Failed</h3>
                            <p class="mt-1 text-sm text-red-700">{{ $summary->error_message ?? 'An unknown error occurred while generating the summary.' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($summary->tldr)
                <!-- TL;DR -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl shadow-sm border border-blue-100 p-6">
                    <h2 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        TL;DR
                    </h2>
                    <p class="text-blue-800 leading-relaxed">{{ $summary->tldr }}</p>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($summary->action_items && count($summary->action_items) > 0)
                    <!-- Action Items -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <span class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </span>
                            Action Items
                        </h2>
                        <ul class="space-y-3">
                            @foreach($summary->action_items as $item)
                            <li class="flex items-start">
                                <span class="flex-shrink-0 w-5 h-5 bg-orange-100 rounded text-orange-600 flex items-center justify-center text-xs mr-3 mt-0.5">{{ $loop->iteration }}</span>
                                <span class="text-gray-700">{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($summary->decisions && count($summary->decisions) > 0)
                    <!-- Decisions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            Decisions Made
                        </h2>
                        <ul class="space-y-3">
                            @foreach($summary->decisions as $decision)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-gray-700">{{ $decision }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                @if($summary->key_points && count($summary->key_points) > 0)
                <!-- Key Points -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </span>
                        Key Points
                    </h2>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($summary->key_points as $point)
                        <li class="flex items-start bg-gray-50 rounded-lg p-3">
                            <span class="flex-shrink-0 w-6 h-6 bg-purple-100 rounded-full text-purple-600 flex items-center justify-center text-xs mr-3">•</span>
                            <span class="text-gray-700 text-sm">{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if($summary->summary)
                <!-- Full Summary -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <span class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        Full Summary
                    </h2>
                    <div class="prose prose-sm max-w-none text-gray-700">
                        {!! nl2br(e($summary->summary)) !!}
                    </div>
                </div>
                @endif

                @if($summary->transcript)
                <!-- Transcript (Collapsible) -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <button onclick="toggleTranscript()" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            Original Transcript
                        </h2>
                        <svg id="transcriptArrow" class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="transcriptContent" class="hidden px-6 pb-6">
                        <div class="bg-gray-50 rounded-lg p-4 max-h-96 overflow-y-auto">
                            <p class="text-sm text-gray-600 whitespace-pre-wrap font-mono">{{ $summary->transcript }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </main>

@endsection

@section('jsscript')
<script>
function toggleTranscript() {
    const content = document.getElementById('transcriptContent');
    const arrow = document.getElementById('transcriptArrow');
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        arrow.classList.add('rotate-180');
    } else {
        content.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}
</script>
@endsection

