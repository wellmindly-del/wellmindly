@extends('template.admin.layout')
@section('main')

<style>
    /* Compact Tree Structure Styles */
    .compact-form {
        max-width: 900px;
        font-size: 13px;
    }
    
    .compact-form input,
    .compact-form select {
        padding: 6px 10px 6px 32px;
        font-size: 13px;
        height: 34px;
    }
    
    .compact-form label {
        font-size: 13px;
        margin-bottom: 4px;
    }
    
    .compact-form .icon-wrapper {
        left: 10px;
        top: 9px;
    }
    
    .compact-form .icon-wrapper svg {
        width: 16px;
        height: 16px;
    }
    
    .form-section {
        margin-bottom: 12px;
    }
    
    .compact-header {
        padding: 10px 16px;
    }
    
    .compact-breadcrumb {
        font-size: 12px;
    }
    
    .compact-breadcrumb svg {
        width: 14px;
        height: 14px;
    }
    
    .compact-breadcrumb li {
        margin-right: 4px;
    }
    
    .compact-button {
        padding: 6px 16px;
        font-size: 13px;
        height: 34px;
    }
    
    .alert-compact {
        padding: 12px;
        margin-bottom: 16px;
        font-size: 13px;
    }
    
    .alert-compact svg {
        width: 16px;
        height: 16px;
    }
    
    .form-container {
        padding: 20px;
    }
    
    .error-text {
        font-size: 11px;
        margin-top: 4px;
    }
    
    .error-text svg {
        width: 12px;
        height: 12px;
    }
</style>
<main>
            @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 alert-compact">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="font-medium text-red-800">Please correct the following errors:</h3>
                        <div class="mt-2 text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 alert-compact">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if (session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 alert-compact">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Header Section -->
          <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
                <div class=" w-full">
                    <div class=" mb-4 flex items-center justify-between">
                        <nav class="flex " aria-label="Breadcrumb">
                            <ol class="inline-flex items-center">
                                <li class="inline-flex items-center">
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="text-gray-700 hover:text-blue-600 inline-flex items-center transition-colors duration-200 text-base">
                                        <svg class="mr-1" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                            </path>
                                        </svg>
                                        Home
                                    </a>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg class="text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <a href="{{ route('chat.message.list') }}"
                                            class="text-gray-700 hover:text-blue-600 ml-1 font-medium transition-colors duration-200 text-base">Chat Message</a>
                                    </div>
                                </li> 
                                <li>
                                    <div class="flex items-center">
                                        <svg class="text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-gray-500 ml-1 font-medium text-base"
                                            aria-current="page">{{ isset($service) ? 'Edit' : 'Add' }}</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                        <h1 class="text-gray-700 hover:text-blue-600 ml-1 font-medium transition-colors duration-200 text-base">
                            {{ isset($service) ? 'Edit Service' : 'Add New Chat' }}
                        </h1>
                    </div>
                </div>
           </div>

            <div class="container mx-auto px-4 py-3">
                <div class="compact-form mx-auto">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">

                        <form
                            action="{{ isset($service) ? route('admin.service.update', $service->id) : route('chat.form') }}"
                            method="POST" class="form-container">
                            @csrf
                            @if(isset($service))
                            @endif

                            <!-- Question Field -->
                            <div class="form-section">
                                <label for="question" class="block font-semibold text-gray-700">
                                    Question <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute icon-wrapper pointer-events-none">
                                        <svg class="text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="question" name="question"
                                        value="{{ old('question', $chat->question ?? '') }}"
                                        class="block w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                        placeholder="Enter question" required>
                                </div>
                                @error('question')
                                <p class="text-red-500 error-text flex items-center">
                                    <svg class="mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Question Type Field -->
                            <div class="form-section">
                                <label for="question_type" class="block font-semibold text-gray-700">
                                Question Type <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute icon-wrapper">
                                        <svg class="text-gray-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                     
                                    <select name="question_type" id="question_type" onchange="return changeSelect(this.value)" class="block w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                                        <option value="">Select Question Type </option>
                                        @foreach(['multi_select','single_select','radio','input','form','normal_message'] as $messege_type )
                                            <option value="{{$messege_type}}"> {{ucfirst( str_replace('_',' ',$messege_type)) }} </option>
                                        @endforeach
                                    </select>
                                 </div>
                                @error('question_type')
                                <p class="text-red-500 error-text flex items-center">
                                    <svg class="mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>
                            
                            <!-- Message Field -->
                            <div class="form-section">
                                <label for="answer" class="block font-semibold text-gray-700">
                                Message <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute icon-wrapper">
                                    <svg class="text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                     </svg>

                                    </div>
                                    <input type="text" id="answer" name="answer"
                                        value="{{ old('answer', $chat->answer ?? '') }}"
                                        class="block w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                        placeholder="Enter answer" required>
                                 </div>
                                @error('answer')
                                <p class="text-red-500 error-text flex items-center">
                                    <svg class="mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Form Buttons -->
                            <div class="flex justify-end gap-2 pt-3 border-t border-gray-200 mt-4">
                                <a href="{{ route('chat.message.list') }}"
                                    class="compact-button border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200 font-medium inline-flex items-center justify-center">
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="compact-button bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 font-medium shadow-sm">
                                    {{ isset($service) ? 'Update Question' : 'Create Question' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </main>

@endsection

@section('jsscript')
<script>
    function changeSelect(topic){
        if(topic == 'normal_message'){

        }

    }
</script>

@endsection