@extends('template.admin.layout')




@if(isset($view) && $view == 'customer')
@section('title', $type??'Add Customer')
@else
@section('title', $type??'Add Counsellor')
@endif
@section('main')
<main>





      @if($errors->any())
            <div style="color: red;text-align: center;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
		
   @if (session('success'))
    <div id="successid" 
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-x-10"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-500"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-10"
        class="fixed top-6 right-6 z-50 bg-green-400 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2"
    >
       
        <span class="font-semibold">
            {{ session('success') }}
        </span>
    </div>
    @endif

    @if (session('error'))
        <div id="errorid" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif



@if(isset($view) && $view == 'customer')
	@include('admin.users.useradd') 
@else
	 @include('admin.therapy.getting_started')
@endif
 		
    </main>
	<script>
document.addEventListener('DOMContentLoaded', function() {
  setTimeout(function() {
        const el = document.getElementById('successid');
        const el2 = document.getElementById('errorid');
        if (el) {
            el.style.display = 'none';
        }
        if (el2) { 
            el2.style.display = 'none';
        }
    }, 10000); // 10000 milliseconds = 10 seconds
});
 
</script>
@endsection

