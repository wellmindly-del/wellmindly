@extends('customer.template.layout')

@section('main')

<div class="cs-wrap" style="text-align:center;">
    <h2>Session Scheduled ✅</h2>
    <p>You’ve taken an important step.</p>

    <a href="{{ route('customer.dashboard') }}" class="cs-btn">Go to Dashboard</a>
</div>

@endsection