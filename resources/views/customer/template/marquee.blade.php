<nav class="bg-white border-b border-gray-200 fixed z-30 w-full">
  <div class="px-3 py-3 lg:px-5 lg:pl-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center justify-start">
        <button id="toggleSidebarMobile" aria-expanded="true" aria-controls="sidebar" class="lg:hidden mr-2 text-gray-600 hover:text-gray-900 cursor-pointer p-2 hover:bg-gray-100 focus:bg-gray-100 focus:ring-2 focus:ring-gray-100 rounded">
          <svg id="toggleSidebarMobileHamburger" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
          <svg id="toggleSidebarMobileClose" class="w-6 h-6 hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </button>
        <a href="{{route('customer.index')}}" class="text-xl font-bold flex items-center lg:ml-2.5">
          <img src="{{asset('public/assets/img/mindly_logo.png')}}" class="h-9 mr-2" alt="Windster Logo">
          <span class="self-center whitespace-nowrap"></span>
        </a>
      </div>
	  
@if($latestAnnouncement)
<div class="hidden lg:flex lg:pl-10 lg:h-[46px] lg:w-[880px]">
    <div class="bg-cyan-600 text-white rounded-lg px-4 py-2 w-full overflow-hidden flex items-center gap-2">

        <marquee scrollamount="4" class="flex-1">
            📢 <strong>{{ $latestAnnouncement->title }}</strong>
            — {{ \Illuminate\Support\Str::limit($latestAnnouncement->description, 70) }} (<span style="color:white;">{{ ($latestAnnouncement->created_at)->format('d M Y h:i A') }}</span>)
        </marquee>

        @if(!empty($latestAnnouncement->image)) 
            <a href="{{ asset('public/'.$latestAnnouncement->image) }}"
               target="_blank"
               class="ml-2 text-sm underline font-semibold text-green hover:text-yellow-300 whitespace-nowrap">
                📎 <span style="color:yellow;">View Attachment</span>
            </a>
        @endif

    </div>
</div>
@endif


      <div class="flex items-center">
          

          @include('customer.template.notification')
          <form method="post" action="{{route('logout')}}">@csrf<button type="submit" class="bg-transparent border-dark-300 hover:text-gray-900">Logout</button></form>
          

        </div>
    </div>
  </div>
</nav>