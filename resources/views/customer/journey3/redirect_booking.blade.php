<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
</head>
<body>

<script>
    // ✅ EXACT structure jo tera JS expect karta hai
    localStorage.setItem('therapist', JSON.stringify({
        id: "{{ $therapist->id }}",
        name: "{{ $therapist->first_name }} {{ $therapist->last_name }}"
    }));

    localStorage.setItem('service', JSON.stringify({
        id: "{{ $service->id }}",
        name: "{{ $service->service_name }}",
        duration: "{{ $service->service_duration }}",
        price: "{{ $service->price }}",
        currency: "{{ $service->currency }}"
    }));

    // 🚀 redirect to SAME booking page
    window.location.href = "{{ route('available.schedule', [$therapist->id, 'dr-'.Str::slug($therapist->first_name.' '.$therapist->last_name)]) }}";
</script>

</body>
</html>