@extends('template.admin.layout')
@section('main')
    <main>
	
      @include('template.messege')

  <div class="max-w-6xl mx-auto">
    <div class="bg-white shadow-sm rounded-2xl overflow-hidden">
      <div class="p-6 border-b">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-lg font-semibold text-gray-900 text-base head-title">Calendar</h2>
            <p class="text-sm text-gray-500">Schedule and view upcoming sessions</p>
          </div>

          <div class="flex items-center space-x-3">
            <button id="prevMonth" class="p-2 rounded-md hover:bg-gray-100">
              <span class="sr-only">Previous month</span>
              ‹
            </button>

            <div class="text-center">
              <div id="monthLabel" class="font-medium text-gray-900"></div>
              <div id="yearLabel" class="text-xs text-gray-500"></div>
            </div>

            <button id="nextMonth" class="p-2 rounded-md hover:bg-gray-100">
              <span class="sr-only">Next month</span>
              ›
            </button>

            <button id="todayBtn" class="ml-4 inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
              Today
            </button>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
        <!-- Calendar -->
        <div class="md:col-span-2">
          <div class="bg-white rounded-lg">
            <!-- Weekday headings -->
            <div class="grid grid-cols-7 gap-px bg-gray-200 rounded-t-lg overflow-hidden text-xs">
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Sun</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Mon</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Tue</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Wed</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Thu</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Fri</div>
              <div class="bg-white py-2 text-center text-gray-500 font-medium">Sat</div>
            </div>

            <!-- Days grid -->
            <div id="daysGrid" class="grid grid-cols-7 gap-px bg-gray-200 p-0">
              <!-- JS will populate days here -->
            </div>
          </div>
        </div>

        <!-- Events / Summary -->
        <aside class="space-y-4">
           <div class="bg-white rounded-lg p-4 text-sm text-gray-600">
            <div class="font-medium text-gray-900">Quick actions</div>
            <div class="mt-3 space-y-2">
              <button data-modal-toggle="add-meeting-modal" class="w-full inline-flex justify-center items-center px-3 py-2 border rounded-md text-sm hover:bg-gray-50">Add Meeting</button>
            </div>
          </div>

          <div class="bg-white rounded-lg p-4">
            <h3 class="text-sm font-normal text-gray-900">Upcoming</h3>
            <ul id="upcomingList" class="mt-3 space-y-3 text-sm text-gray-700">
              <!-- JS will populate items -->
            </ul>
          </div>

          <div class="bg-white rounded-lg p-4">
            <h3 class="text-sm font-normal text-gray-900">Legend</h3>
            <div class="mt-3 space-y-2 text-sm text-gray-600">
              <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                <span>Scheduled session</span>
              </div>
              <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full bg-green-400 inline-block"></span>
                <span>Available slot</span>
              </div>
            </div>
          </div>


        </aside>
      </div>
    </div>
  </div>


<!-- Add Meeting Modal -->
<div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 justify-center items-center bg-black/50" id="add-meeting-modal">
  <div class="relative w-full max-w-lg mx-auto px-4 h-full md:h-auto">
    <!-- Modal content -->
    <div class="bg-white rounded-lg shadow-lg relative">
      <!-- Modal header -->
      <div class="flex items-start justify-between p-5 border-b rounded-t">
        <h3 class="text-xl font-semibold">
          Add zoom Meeting
        </h3>
        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="add-meeting-modal">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
        </button>
      </div>
      <!-- Modal body -->
      <form class="p-6 space-y-4" method="post" action="{{route('createZoomMeeting')}}">
        @csrf
        <!-- Topic -->
        <div>
          <label for="topic" class="block text-sm font-medium text-gray-700">Topic</label>
          <input type="text" name="topic" id="topic" value="Team Sync Meeting"
                 class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <!-- Start Time -->
        <div>
          <label for="startTime" class="block text-sm font-medium text-gray-700">Start Time</label>
          <input type="datetime-local" name="startTime" id="startTime" 
                 value="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                 class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <!-- Duration -->
        <div>
          <label for="duration" class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
          <input type="number" name="duration" id="duration" value="30" min="1"
                 class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3 pt-4 border-t">
          <button type="button" data-modal-toggle="add-meeting-modal"
                  class="px-4 py-2 text-sm rounded-md border border-gray-300 bg-gray-100 hover:bg-gray-200">
            Cancel
          </button>
          <button type="submit"
                  class="px-4 py-2 text-sm rounded-md bg-blue-600 text-dark bg-blue-700 hover:bg-blue-700 focus:ring-2 focus:ring-offset-1 focus:ring-blue-500">
            Save Meeting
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
    // Simple calendar renderer (no libs) — easily customizable
    (function () {
      const monthLabel = document.getElementById('monthLabel');
      const yearLabel = document.getElementById('yearLabel');
      const daysGrid = document.getElementById('daysGrid');
      const upcomingList = document.getElementById('upcomingList');
      const prev = document.getElementById('prevMonth');
      const next = document.getElementById('nextMonth');
      const todayBtn = document.getElementById('todayBtn');

      // Example events dataset (date in YYYY-MM-DD)
      const events = [
  @foreach($zoomdata as $zoomelement )
        { date: '{{$zoomelement->start_date}}', title: '{{$zoomelement->topic}}', color: 'blue' ,'link': '{{$zoomelement->start_url}}',time: '{{$zoomelement->start_time_h}}'},
    @endforeach 
      ];
console.log(events);
      let view = new Date(); // current displayed month

      function startOfMonth(d) { return new Date(d.getFullYear(), d.getMonth(), 1); }
      function endOfMonth(d) { return new Date(d.getFullYear(), d.getMonth() + 1, 0); }

      function render() {
        const year = view.getFullYear();
        const month = view.getMonth(); // 0-indexed
        const start = startOfMonth(view);
        const end = endOfMonth(view);

        monthLabel.textContent = view.toLocaleString(undefined, { month: 'long' });
        yearLabel.textContent = year;

        // first day of calendar grid (start on Sunday)
        const padStart = start.getDay(); // 0..6
        const daysInMonth = end.getDate();

        // produce array for calendar: leading blanks, days, trailing blanks
        const totalCells = Math.ceil((padStart + daysInMonth) / 7) * 7;

        // build HTML
        let html = '';
        for (let i = 0; i < totalCells; i++) {
          const dayNum = i - padStart + 1;
          if (i < padStart || dayNum > daysInMonth) {
            html += `<div class="bg-white h-24 p-2"></div>`;
          } else {
            const iso = `${year}-${String(month+1).padStart(2,'0')}-${String(dayNum).padStart(2,'0')}`;
            const dayEvents = events.filter(ev => ev.date === iso);
            const isToday = (new Date().toDateString() === new Date(year, month, dayNum).toDateString());

            html += `
              <div class="bg-white h-24 p-2 border-b border-r">
                <div class="flex items-start justify-between">
                  <div class="${isToday ? 'text-white bg-blue-600 px-2 py-0.5 rounded-md text-xs' : 'text-gray-700 font-medium text-sm'}">${dayNum}</div>
                </div>
                <div class="mt-2 space-y-1">

              ${dayEvents.map(ev => `
                  <div class="relative group">
                    <div class="text-xs truncate rounded-md px-1 py-0.5 cursor-pointer
                                ${ev.color === 'blue' ? 'bg-blue-50 text-blue-800' : 'bg-green-50 text-green-700'}">
                      ${ev.title}
                    </div>
                    <!-- Hover Card -->
                    <div class="absolute z-50 hidden group-hover:block bg-white border border-gray-200 rounded-lg shadow-lg p-2 text-xs w-56">
                      <div><span class="font-semibold">Topic:</span> ${ev.title}</div>
                      <div><span class="font-semibold">Start:</span> ${new Date(ev.date).toLocaleString()}</div>
                      <div><span class="font-semibold">Duration:</span> ${ev.duration ?? 'N/A'} min</div>
                      <div><a href="${ev.link}" target="_blank" class="text-blue-600 underline">Start Meeting</a></div>
                    </div>
                  </div>
                `).join('')}

                </div>
              </div>

            `;
          }
        }

        daysGrid.innerHTML = html;

        renderUpcoming();
      }

      function renderUpcoming() {
        // show next 5 upcoming events from today (based on 'view' month)
        const viewYear = view.getFullYear();
        const viewMonth = String(view.getMonth() + 1).padStart(2, '0');

        const candidates = events
          .filter(ev => ev.date.startsWith(`${viewYear}-${viewMonth}`))
          .sort((a,b) => a.date.localeCompare(b.date))
          .slice(0, 6);

        upcomingList.innerHTML = candidates.length
          ? candidates.map(ev => `<li class="flex items-start space-x-3">
              <span class="flex-shrink-0 w-2.5 h-2.5 rounded-full ${ev.color === 'blue' ? 'bg-blue-500' : 'bg-green-400'}"></span>
              <div>
                <div class="font-medium text-gray-900 text-sm">${ev.title}</div>
                <div class="text-xs text-gray-500">${ev.date} ${ev.time}</div>
              <div class="text-xs text-gray-500"><a href="${ev.link}">Start Meeting</a></div>
              </div>
            </li>`).join('')
          : '<li class="text-sm text-gray-500">No events this month</li>';
      }

      prev.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render(); });
      next.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render(); });
      todayBtn.addEventListener('click', () => { view = new Date(); render(); });

      // initial render
      render();
    })();
  </script>

@endsection