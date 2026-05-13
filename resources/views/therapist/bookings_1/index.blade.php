@extends('therapist.template.layout')
@section('title', 'My Bookings')
@section('main')

<!-- Styles & JS: put once per page (not inside loops ideally) -->
<style>
/* modal enter class togglesff */
.modal-root.show { display: flex !important; }
.modal-panel.show { transform: scale(1); opacity: 1; }
.modal-panel { transform: scale(.95); opacity: 0; }


/* Modal Styles */
.modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            animation: fadeIn 0.3s;
        }

        .modal.active {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                transform: translateY(-50px);
                opacity: 0;
            }bookings
            to { 
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.3s;
        }

        .modal-header {
            background: #12b8dd;
            color: white;
            padding: 25px;
            /* border-radius: 20px 20px 0 0; */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 1.2em;
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.5em;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 16px;
        }


        .badge-bubble{
            position:absolute;
            background:#f43f5e;color:#fff;font-size:10px;
            padding:0px 0px;border-radius:999px;
            font-weight:700;min-width:18px;text-align:center;
            top: 20px;
            top: 20px;
            right: 25px;
        }
#filter_countm{
    position: absolute;
    background: #3421d2;
    color: #fff;
    font-size: 10px;
    padding: 0px 0px;
    border-radius: 999px;
    font-weight: 700;
    width: 23px;
    text-align: center;
    top: -6px;
    left: -11px;
}

        
</style>

<div id="main-content" class="h-full w-full bg-gray-50 relative overflow-y-auto lg:ml-64">
 <main>
     
<div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
    <div class="mb-1 w-full">
        <div class="mb-4 mt-2 flex items-center justify-between">
            <nav class="flex " aria-label="Breadcrumb">
                <ol class="inline-flex items-center">
                <li class="inline-flex items-center">
                    <a href="{{ route('therapist.dashboard') }}" class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">
                    <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="text-gray-400 ml-1 md:ml-2 text-sm font-medium text-base" aria-current="page">List</span>
                    </div>
                </li>
                </ol>
            </nav>

            <div class="text-end">

            <div class=" items-center space-x-2 sm:space-x-3 ml-auto mx-0" style="margin-right: 0px;"  >
                <a href="javascript:void(0)" onclick="openfilterModal()" aria-controls="modal"  title="Add Services" type="button"class=" showdesktop w-1/2 text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium inline-flex items-center justify-center rounded-lg text-sm px-2 py-1 text-center sm:w-auto">
                <svg class="-ml-1 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"></path>
                </svg> <span id="filter_countd" class="badge-bubble">0</span>

                </a> <span class=" text-gray-700 hover:text-gray-900 inline-flex items-center text-base" style="margin-left: 0px;" >Filter     
                </span> 
            </div>

            </div>
        </div>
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
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
        </div>
        @endif
        <div class="sm:flex">
            <div class="flex items-center space-x-2 sm:space-x-3 ml-auto showmobile text-base" style="position:relative">
                <a href="javascript:void(0)" onclick="openfilterModal()" aria-controls="modal" type="button"class="w-1/2 text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium inline-flex items-center justify-center rounded-lg text-sm px-3 py-2 text-center sm:w-auto">
                <svg class="-ml-1 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L12 11.414V16a1 1 0 01-1.447.894l-2-1A1 1 0 018 15v-3.586L3.293 6.707A1 1 0 013 6V4z" clip-rule="evenodd"></path>
                </svg> <span id="filter_countm" class="badge-bubble">0</span>
                   Filter 
                </a>
            </div>
        </div>
    </div>
</div>
<div id="booking-data">
        @include('therapist.bookings.table')
</div>
</main>

<!-- =================== MODAL START =================== -->
<div class="modal" id="filterModal" style="display:none;">
  <div class="modal-content" style="max-width: 500px; border-radius: 1px;">
    <div class="modal-header" style="padding: 5px 16px;display: flex; justify-content: space-between; align-items: center;">
      <h2 id="modalDate"> Filter</h2>
      <button class="close-btn" id="closeModal" onclick="hideModal()" style="font-size: 1.5rem;">×</button>
    </div>
    <div class="modal-body">
      <form id="filterForm"  method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-4">  
            <div class="form-group">
            <label style="font-size: smaller;">From Date</label>
            <input style="font-size: smaller; padding: 2px 22px;" type="date" id="from_date" name="from_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>
            <div class="form-group">
            <label style="font-size: smaller;">To Date</label>
            <input style="font-size: smaller; padding: 2px 22px;" type="date" id="to_date" name="to_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4" style="margin-top: 17px;"> 
            <div class="form-group">
            <label style="font-size: smaller;">Select Service</label>
            <select style="font-size: smaller; padding: 2px 22px;" id="service_id" name="service_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">-- Select Service --</option>
                @foreach($services as $service)
                <option value="{{$service->serviceDetails->id ?? 'N/A'}}">{{$service->serviceDetails->service_name ?? 'N/A'}}</option>
                @endforeach

            </select>
            </div>
            <div class=" gap-4">     
            <div> 
            <label style="font-size: smaller;" >Status</label>
                <select id="status" name="status" style="font-size: smaller; padding: 2px 22px;" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">-- Select Status to Filter --</option>
                @foreach(['pending'=> 'Pending' ,'confirmed'=> 'Confirmed' , 'rejected'=> 'Rejected','paid'=> 'Paid' , 'completed'=>'Completed'] as $key => $value)
                <option value="{{$key}}">{{$value}}</option>
                @endforeach
                </select>
            </div>
            </div>
         </div>
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" id="cancelEvent" onclick="hideModal()" class="bg-red-500 hover:bg-red-700 text-white font-bold mt-3 px-4 rounded">Cancel</button>
          <button type="submit" id="saveEvent" class="bg-blue-500 hover:bg-blue-700 text-white font-bold mt-3 px-4 rounded">Filter</button>
          <button type="button" id="resetevent"  class="bg-red-500 hover:bg-red-700 text-white font-bold mt-3 px-4 rounded">Reset</button>
          
        </div>
      </form>

    </div>
  </div>
</div>

@endsection

@section('jsscript')
<script>
    function openfilterModal(){
        document.getElementById('filterModal').classList.add('active');
        document.getElementById('filterModal').style.display='';
    }

    function hideModal() {
            document.getElementById('filterModal').classList.remove('active');
            document.getElementById('filterModal').style.display='none';
    }




var filterForm = document.getElementById('filterForm');
var saveEvent = document.getElementById('saveEvent');

var resetform = document.getElementById('resetevent');


resetform.addEventListener("click", function (e) {

    filterForm.reset();
    saveEvent.click();
});

filterForm.addEventListener("submit", async function (e) {
    e.preventDefault();

    const fd = new FormData(e.target);
    const url = '{{ route('bookings.filter') }}';

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: fd
        });

        const data = await res.json();
        if(data.data){
            document.getElementById('booking-data').innerHTML = data.data.viewdata;
            document.getElementById('filter_countm').innerHTML = data.data.count;
            document.getElementById('filter_countd').innerHTML = data.data.count;
        
            reinisializetable();

            hideModal();
        }

    } catch (error) {
        console.error("Error:", error);
    }
});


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
