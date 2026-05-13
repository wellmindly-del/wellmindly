<div class="flex flex-col">
    <div class="overflow-x-auto">
        <div class="align-middle inline-block min-w-full">
            <div class="shadow overflow-hidden">
                <table class="table-fixed min-w-full divide-y divide-gray-200" id="service-table">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="p-2">
                                <div class="flex items-center">
                                    <input id="checkbox-all" aria-describedby="checkbox-1" type="checkbox"
                                        class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                                    <label for="checkbox-all" class="sr-only">checkbox</label>
                                </div>
                            </th>
                            <th scope="col" class="p-2 text-left text-xs font-medium text-gray-500 uppercase">
                                Service Name
                            </th>
                            <th scope="col" class="p-2 text-left text-xs font-medium text-gray-500 uppercase">
                                Service Area
                            </th>
                            <th scope="col" class="p-2 text-left text-xs font-medium text-gray-500 uppercase">
                                Duration
                            </th>
                            <th scope="col" class="p-2 text-left text-xs font-medium text-gray-500 uppercase">
                                Status
                            </th>
                            <th scope="col" class="p-2">
                            </th>
                        </tr>
                    </thead>
              
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($services) && count($services) > 0)
                            @foreach($services as $service)
                            <tr class="hover:bg-gray-100">
                                <td class="p-2 w-4">
                                    <div class="flex items-center">
                                        <input id="checkbox-1" aria-describedby="checkbox-1" type="checkbox"
                                            class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                                        <label for="checkbox-1" class="sr-only">checkbox</label>
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap text-base font-medium text-gray-900">
                                        <div class="text-base font-semibold text-gray-900" title="{{ Str::limit($service->service_details ?? 'No description', 50) }}">{{ $service->service_name ?? 'N/A' }}</div> 
                                </td>
                                <td class="p-2 whitespace-nowrap text-base font-medium text-gray-900">{{ $service->serviceArea->name ?? $service->service_area}}</td>
                                <td class="p-2 whitespace-nowrap text-base font-medium text-gray-900">{{ $service->service_duration ?? 'N/A' }}</td>
                                <td class="p-2 whitespace-nowrap text-base font-normal text-gray-900">
                                    <div class="flex items-center">
                                        <div class="h-2.5 w-2.5 rounded-full {{ $service->status == 'active' ? 'bg-green-400' : 'bg-red-400' }} mr-2"></div>
                                        {{ ucfirst($service->status ?? 'N/A') }}
                                    </div>
                                </td>
                                <td class="p-2 whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.service.edit', $service->id) }}" type="button" class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-sm inline-flex items-center px-2 py-1 text-center" title="Edit Service">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"></path><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"></path></svg>
                                         
                                    </a>
                                    <a href="{{ route('admin.service.delete', $service->id) }}" type="button" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-2 py-1 text-center" title="Delete Service">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                         
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="p-2 text-center text-gray-500">No services found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(isset($services))
   <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
    <!-- Results Info -->
    <div class="text-sm text-gray-600">
        Showing <span class="font-semibold">{{ $services->firstItem() ?? 0 }}</span> to 
        <span class="font-semibold">{{ $services->lastItem() ?? 0 }}</span> of 
        <span class="font-semibold">{{ $services->total() }}</span> results
    </div>

    <!-- Pagination Controls -->
    <div class="flex items-center space-x-1">
        <!-- Previous Button -->
        @if ($services->onFirstPage())
            <button disabled class="flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Previous
            </button>
        @else
            <a href="javascript:void(0)" onclick="return fetchTable('{{ $services->previousPageUrl() }}')" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Previous
            </a>
        @endif

        <!-- Page Numbers -->
        <div class="flex items-center space-x-1 mx-2">
            @php
                $current = $services->currentPage();
                $last = $services->lastPage();
                $start = max(1, $current - 2);
                $end = min($last, $current + 2);
            @endphp

            @if($start > 1)
                <a href="javascript:void(0)" onclick="return fetchTable('{{$services->url(1)}}')" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">1</a>
                @if($start > 2)
                    <span class="px-2 text-gray-400">...</span>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $current)
                    <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg shadow-sm">{{ $page }}</span>
                @else
                    <a href="javascript:void(0)" onclick="return fetchTable('{{$services->url($page)}}')" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">{{ $page }}</a>
                @endif
            @endfor

            @if($end < $last)
                @if($end < $last - 1)
                    <span class="px-2 text-gray-400">...</span>
                @endif
                <a href="javascript:void(0)" onclick="return fetchTable('{{$services->url($last)}}')" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">{{ $last }}</a>
            @endif
        </div>

        <!-- Next Button -->
        @if ($services->hasMorePages())
            <a href="javascript:void(0)" onclick="return fetchTable('{{$services->nextPageUrl()}}')"  class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors">
                Next
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        @else
            <button disabled class="flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                Next
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        @endif
    </div>
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('service-search');
    const table = document.getElementById('service-table');
    const rows = table.querySelectorAll('tbody tr');

    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase();

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
});

    // Fetch function for pagination
    function fetchTable(url) {
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('service-data').innerHTML = data;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        })
        .catch(err => console.error('Error fetching table:', err));

        return true;
    }

    </script>