@extends('customer.template.newlayout')
@section('title', 'Anxiety Check - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.ac-wrap {
    max-width: 600px;
    margin: 2rem auto;
    padding: 0 1rem;
}
.ac-intro-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 2rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06); 
    text-align: center;
}
.ac-intro-icon {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, #eef2ff, #e0f2fe);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.25rem;
    font-size: 2rem;
}
.ac-intro-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}
.ac-intro-sub {
    font-size: 0.9rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}
.ac-chips {
    display: flex;
    justify-content: center;
    gap: 0.6rem;
    flex-wrap: wrap;
    margin-bottom: 1.75rem;
}
.ac-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.4rem 0.85rem;
    background: #f0fdfa;
    border: 1px solid #a7f3d0;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #0d9488;
}
.ac-btn-start {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.85rem 2rem;
   /* background: linear-gradient(135deg, #4f46e5, #6366f1); */
    background: linear-gradient(135deg, #69c5ca, #13b9dd);
    color: #fff;
    font-size: 0.95rem;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.25s;
   /* box-shadow: 0 6px 18px rgba(79,70,229,0.3); */
    box-shadow: 0 6px 18px #69c5ca;
}
.ac-btn-start:hover {
    transform: translateY(-2px);
   /* box-shadow: 0 10px 24px rgba(79,70,229,0.4); */
    box-shadow: 0 6px 18px #69c5ca;
    color: #fff;
}

.ac-btn-history {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.85rem 2rem;
   /* background: linear-gradient(135deg, #990b1e, #bc1055); */
    background: linear-gradient(135deg, #caabd5, #caabd5);
    color: #fff;
    font-size: 0.95rem;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.25s;
    box-shadow: 0 6px 18px rgba(79,70,229,0.3);
}
.ac-btn-history:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(79,70,229,0.4);
    color: #fff;
}
.ac-notice {
    margin-top: 1.25rem;
    font-size: 0.78rem;
    color: #9ca3af;
    line-height: 1.5;
}
.ac-prev-result {
    margin-top: 1.5rem;
    padding: 1rem 1.25rem;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    text-align: left;
}
.ac-prev-result p {
    font-size: 0.82rem;
    color: #6b7280;
    margin: 0 0 0.35rem 0;
}
.ac-prev-result strong {
    font-size: 0.9rem;
    color: #1f2937;
}
.ac-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.ac-back-link:hover { color: #374151; }
</style>
@endsection

@section('main')
<div class="ac-wrap">
    <a href="{{ route('customer.dashboard.trends') }}" class="ac-back-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Personal Dashboard
    </a>

    <div class="ac-intro-card">
        <div class="ac-intro-icon">🧠</div>
        <h1 class="ac-intro-title">Want a deeper understanding of your anxiety?</h1>
        <p class="ac-intro-sub">
            This is a short, optional check-in — 7 simple questions about how you've been feeling
            over the <strong>last two weeks</strong>. It takes about 2 minutes.
        </p>

        <div class="ac-chips">
            <span class="ac-chip">✅ 7 questions only</span>
            <span class="ac-chip">🕐 About 2 minutes</span>
            <span class="ac-chip">🔒 Private to you</span>
            <span class="ac-chip">💬 No clinical labels</span>
        </div>

        <a href="{{ route('dashboard.anxiety-check.questions') }}" class="ac-btn-start">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Start the Check
        </a>     

		<a href="{{ route('dashboard.anxiety-check.history') }}" class="ac-btn-history">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
</svg>
            History
        </a>

        <p class="ac-notice">
            This check is for self-awareness only. It does not provide a diagnosis.<br>
            If you are in distress, please reach out to a counsellor.
        </p>

        @if($latestCheck)
        <div class="ac-prev-result">
            <p>Your last check — {{ $latestCheck->created_at->format('d M Y') }}</p>
            <strong>
                {{ $latestCheck->severity_emoji }}
                Result: {{ ucfirst($latestCheck->severity) }} anxiety level
                (Score: {{ $latestCheck->total_score }}/21)
            </strong>
            <br>
            <a href="{{ route('dashboard.anxiety-check.result', $latestCheck->id) }}"
               style="font-size:0.8rem; color:#4f46e5; text-decoration:none; margin-top:0.4rem; display:inline-block;">
               View full result →
            </a>
        </div>
        @endif
    </div>
</div>
@endsection