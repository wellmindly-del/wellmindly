<form action="{{ route('therapist.available.schedule') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $therapistId ?? '' }}">

    <div class="schedule-card">
        {{-- Header --}}
        <div class="schedule-header">
            <div class="schedule-grid">
                <div>Day</div>
                <div>Start Time</div>
                <div>End Time</div>
                <div>Availability</div>
            </div>
        </div>

        {{-- Days List --}}
        <div>
            @foreach (['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                @php
                    $availability = $thdetails['availabilities'][$day] ?? null;
                    $start = old("availabilities.$day.start_time", $availability['start_time'] ?? '08:00');
                    $end = old("availabilities.$day.end_time", $availability['end_time'] ?? '23:59');
                    $isAvailable = $availability['is_available'] ?? true;

                    $checked = !$isAvailable ? 'checked' : '';
                    $disabled = !$isAvailable ? 'disabled' : '';
                    $startValue = !$isAvailable ? '00:00' : substr($start, 0, 5);
                    $endValue = !$isAvailable ? '00:00' : substr($end, 0, 5);
                @endphp

                <div class="day-row availability-row" data-day="{{ $day }}">
                    <div class="schedule-grid">
                        {{-- Day Name --}}
                        <div class="day-name">{{ $day }}</div>

                        {{-- Start Time --}}
                        <div>
                            <input type="time" 
                                   name="availabilities[{{ $day }}][start_time]" 
                                   value="{{ $startValue }}" 
                                   class="time-input"
                                   {{ $disabled }}>
                        </div>

                        {{-- End Time --}}
                        <div>
                            <input type="time" 
                                   name="availabilities[{{ $day }}][end_time]" 
                                   value="{{ $endValue }}" 
                                   class="time-input"
                                   {{ $disabled }}>
                        </div>

                        {{-- Availability Toggle --}}
                        <div class="toggle-container">
                            <input type="hidden" name="availabilities[{{ $day }}][is_available]" value="1">
                            
                            <label class="toggle-wrapper">
                                <div class="toggle-switch">
                                    <input type="checkbox"
                                           name="availabilities[{{ $day }}][is_available]"
                                           value="0"
                                           class="availability-toggle"
                                           data-day="{{ $day }}"
                                           {{ $checked }}>
                                    <div class="toggle-track"></div>
                                    <div class="toggle-dot"></div>
                                </div>
                                <span class="toggle-text">
                                    {{ $checked ? 'Not Available' : 'Available' }}
                                </span>
                            </label>

                            <span class="status-badge {{ $checked ? 'unavailable' : 'available' }}">
                                {{ $checked ? 'Closed' : 'Open' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="form-actions">
        <a href="{{ route('therapist.dashboard') }}" class="btn btn-danger">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Save Schedule
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggles = document.querySelectorAll('.availability-toggle');
    
    toggles.forEach(toggle => {
        updateToggleUI(toggle);
        
        toggle.addEventListener('change', function() {
            const day = this.dataset.day;
            const startInput = document.querySelector(`[name="availabilities[${day}][start_time]"]`);
            const endInput = document.querySelector(`[name="availabilities[${day}][end_time]"]`);

            if (this.checked) {
                startInput.value = '00:00';
                endInput.value = '00:00';
                startInput.disabled = true;
                endInput.disabled = true;
            } else {
                startInput.disabled = false;
                endInput.disabled = false;

                if (startInput.value === '00:00' && endInput.value === '00:00') {
                    startInput.value = '08:00';
                    endInput.value = '23:59';
                }
            }

            updateToggleUI(this);
        });
    });

    function updateToggleUI(checkbox) {
        const day = checkbox.dataset.day;
        const row = document.querySelector(`.availability-row[data-day="${day}"]`);
        if (!row) return;

        const statusBadge = row.querySelector('.status-badge');
        const statusText = row.querySelector('.toggle-text');

        if (checkbox.checked) {
            statusText.textContent = 'Not Available';
            statusBadge.textContent = 'Closed';
            statusBadge.className = 'status-badge unavailable';
        } else {
            statusText.textContent = 'Available';
            statusBadge.textContent = 'Open';
            statusBadge.className = 'status-badge available';
        }
    }
});
</script>