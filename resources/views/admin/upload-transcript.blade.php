@extends('template.admin.layout')
@section('title', 'Upload Meeting Transcript')
@section('main')
<meta name="csrf-token" content="{{ csrf_token() }}">
    <main>
        @include('template.messege')

        <div class="max-w-7xl mx-auto px-4 py-6">

            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Upload Meeting Transcript</h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Upload a Zoom transcript to generate an AI-powered meeting summary
                        </p>
                    </div>
                    <a href="{{ route('admin.calenderview') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Back to Calendar
                    </a>
                </div>
            </div>

            <!-- Content Card -->
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">

                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $meeting->topic }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Meeting ID: {{ $meeting->meeting_id }}
                        </p>
                    </div>

                    <div class="p-6">

                        @if($summary && $summary->status === 'completed')
                            <div class="mb-4 rounded-lg bg-blue-50 border border-blue-200 p-4">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm text-blue-700">
                                        This meeting already has a processed transcript and summary.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('admin.meeting.process-transcript', $meeting->meeting_id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- File Upload -->
                            <div class="mb-6">
                                <label for="transcript_file"
                                       class="block text-sm font-medium text-gray-700 mb-2">
                                    Transcript File
                                </label>

                                <input type="file"
                                       id="transcript_file"
                                       name="transcript_file"
                                       accept=".vtt,.txt,.json"
                                       required
                                       class="block w-full text-sm text-gray-700
                                              file:mr-4 file:py-2 file:px-4
                                              file:rounded-lg file:border-0
                                              file:text-sm file:font-medium
                                              file:bg-blue-50 file:text-blue-700
                                              hover:file:bg-blue-100
                                              @error('transcript_file') border-red-500 @enderror">

                                @error('transcript_file')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-3 text-sm text-gray-500">
                                    <strong>Accepted formats:</strong> .vtt, .txt, .json
                                </p>
                            </div>

                            <!-- Info Box -->
                            <div class="mb-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-gray-800 mb-2">
                                    Where to find the transcript file
                                </h3>
                                <p class="text-sm text-gray-600">
                                    After a Zoom meeting with <strong>Local Recording</strong>, Zoom saves the transcript as:
                                </p>
                                <code class="block mt-2 text-sm bg-gray-100 px-3 py-2 rounded">
                                   User/Documents/Zoom/{Title of meeting}/audio_transcript.vtt
                                </code>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('admin.calenderview') }}"
                                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                    Cancel
                                </a>

                                <button type="submit"
                                        class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                                    Upload & Process
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </main>

@endsection
