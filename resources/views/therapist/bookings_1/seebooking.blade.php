<!DOCTYPE html>
<html>
<head>
    <title>See Booking</title>

    <!-- Tailwind Include -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen">

    <!-- Modal -->
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative animate-fade">

        <!-- Close Button -->
        <button onclick="window.history.back()" 
            class="absolute top-3 right-3 text-gray-600 hover:text-black text-2xl">
            &times;
        </button>

        <h2 class="text-center font-semibold mb-4">Booking Details</h2>

        {{-- Form --}}
        <form>
            @csrf

            {{-- Topic --}}
            <div class="mb-4">
                <label class="block mb-1 text-sm">Topic</label>
                <input type="text" value="{{ $booking->service->service_name }}" 
                    class="w-full border px-3 py-2 rounded" readonly>
            </div>

            {{-- Start Time --}}
            @php
                $formattedDate = \Carbon\Carbon::parse($booking->meeting_date)->format('d/m/Y');

                $startTime = '';
                if (!empty($booking->meeting_slot) && str_contains($booking->meeting_slot, '-')) {
                    $startTime = trim(explode('-', $booking->meeting_slot)[0]);
                }
            @endphp

            <div class="mb-4">
                <label class="block mb-1 text-sm">Start Time</label>
                <input type="text" 
                    value="{{ $formattedDate }}, {{ $startTime }}"
                    class="w-full border px-3 py-2 rounded" readonly>
            </div>

            {{-- Duration --}}
            @php
                $duration = 0;
                if (!empty($booking->meeting_slot)) {
                    $parts = explode('-', $booking->meeting_slot);
                    $start = \Carbon\Carbon::parse(trim($parts[0]));
                    $end   = \Carbon\Carbon::parse(trim(end($parts)));
                    $duration = $start->diffInMinutes($end);
                }
            @endphp

            <div class="mb-6">
                <label class="block mb-1 text-sm">Duration (minutes)</label>
                <input type="number" value="{{ $duration }}" 
                    class="w-full border px-3 py-2 rounded" readonly>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3">
                <!-- <button onclick="window.history.back()" 
                    type="button"
                    class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                    Cancel
                </button>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Save Meeting
                </button> -->
                <button onclick="window.history.back()" 
                    type="button"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Done
                </button>
            </div>
        </form>

    </div>

</body>
</html>
