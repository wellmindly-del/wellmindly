@extends('homenew.template.layout')

@section('title') Our Therapists - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root {
    --primary-blue: #035c59;
    --primary-blue-light: #0a7f7b;
    --primary-blue-dark: #024b48;
    --secondary-indigo: #047857;
    --accent-teal: #0d9488;
    --accent-emerald: #10b981;
    --accent-yellow: #f59e0b;
    --light-bg: #f8fafc;
    --card-bg: #ffffff;
    --text-dark: #1e293b;
    --text-light: #64748b;
    --border-light: #e2e8f0;
    --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
    --gradient-hero: linear-gradient(135deg, #69c5ca 0%, #caabd5 100%);
    --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    --radius: 16px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── HERO SECTION (Same as Cookie Policy) ── */
.tl-hero {
    min-height: 40vh;
    background: var(--gradient-hero),
                url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    position: relative;
    padding: 120px 0 60px;
    overflow: hidden;
    margin-top: 0;
}

.tl-hero::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: white;
    clip-path: polygon(0 100%, 100% 0, 100% 100%);
}

.tl-hero-inner {
    position: relative;
    z-index: 2;
    color: white;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
    padding: 0 20px;
}

.tl-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.tl-hero-title {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(2.2rem, 5vw, 3.5rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 20px;
    background: linear-gradient(to right, #ffffff, #e2e8f0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.tl-hero-sub {
    font-size: 1.2rem;
    line-height: 1.6;
    opacity: 0.95;
    max-width: 600px;
    margin: 0 auto;
}

/* ── FILTER BAR ── */
.tl-filter-wrap {
    background: var(--card-bg);
    border-bottom: 1px solid var(--border-light);
    box-shadow: 0 2px 16px rgba(14,28,42,.07);
}

.tl-filter-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.tl-filter-label {
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--text-light);
    white-space: nowrap;
    margin-right: 4px;
}

.tl-select {
    appearance: none;
    background: var(--light-bg) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2364748b' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 12px center;
    border: 1.5px solid var(--border-light);
    border-radius: 10px;
    padding: 9px 36px 9px 14px;
    font-size: .88rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--text-dark);
    cursor: pointer;
    transition: border-color .2s, box-shadow .2s;
    min-width: 150px;
}

.tl-select:focus {
    outline: none;
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(3,92,89,.12);
}

.tl-search {
    flex: 1;
    min-width: 200px;
    display: flex;
    align-items: center;
    background: var(--light-bg);
    border: 1.5px solid var(--border-light);
    border-radius: 10px;
    padding: 9px 14px;
    gap: 10px;
    transition: border-color .2s, box-shadow .2s;
}

.tl-search:focus-within {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(3,92,89,.12);
}

.tl-search i { color: var(--text-light); font-size: .9rem; }

.tl-search input {
    border: none;
    background: transparent;
    font-family: 'DM Sans', sans-serif;
    font-size: .88rem;
    color: var(--text-dark);
    width: 100%;
}
.tl-search input:focus { outline: none; }
.tl-search input::placeholder { color: #a0aec0; }

.tl-filter-reset {
    background: none;
    border: 1.5px solid var(--border-light);
    border-radius: 10px;
    padding: 9px 16px;
    font-size: .85rem;
    font-weight: 600;
    color: var(--text-light);
    cursor: pointer;
    transition: all .2s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
}
.tl-filter-reset:hover { border-color: var(--primary-blue); color: var(--primary-blue); }

/* ── RESULTS BAR ── */
.tl-results-bar {
    max-width: 1200px;
    margin: 0 auto;
    padding: 22px 24px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.tl-results-count {
    font-size: .9rem;
    color: var(--text-light);
}

.tl-results-count strong { color: var(--text-dark); font-weight: 700; }

.tl-active-filters {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.tl-filter-chip {
    background: #ccfbf1;
    color: var(--primary-blue-dark);
    border: 1px solid rgba(3,92,89,.25);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}

.tl-filter-chip button {
    background: none;
    border: none;
    color: var(--primary-blue-dark);
    cursor: pointer;
    font-size: .7rem;
    padding: 0;
    line-height: 1;
}

/* ── GRID ── */
.tl-grid-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px 24px 80px;
}

.tl-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 24px;
}

/* ── THERAPIST CARD ── */
.tl-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-light);
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                box-shadow 0.4s ease,
                border-color 0.3s ease;
    will-change: transform;
    position: relative;
    display: flex;
    flex-direction: column;
    animation: cardFadeUp .45s ease backwards;
}

.tl-card:hover {
    transform: translateY(-10px) scale(1);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-blue);
    z-index: 10;
}

.tl-card:not(:hover) {
    transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.5s ease,
                border-color 0.3s ease;
}

@keyframes cardFadeUp {
    from { opacity: 0; transform: translateY(30px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.tl-card-top {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
    padding: 28px 24px 20px;
    text-align: center;
    position: relative;
}

.tl-card-top::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    right: 0;
    height: 20px;
    background: var(--card-bg);
    clip-path: ellipse(55% 100% at 50% 100%);
}

.tl-card-photo-wrap {
    position: relative;
    display: inline-block;
    margin-bottom: 12px;
}

.tl-card-photo {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(255,255,255,.2);
    box-shadow: 0 0 0 4px rgba(3,92,89,.3);
}

.tl-card-avail {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid var(--primary-blue);
}

.tl-card-avail.online {
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34,197,94,.25);
    animation: onlinePulse 2s ease-in-out infinite;
}

@keyframes onlinePulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.1); }
}

.tl-card-avail.offline {
    background: #ef4444;
    box-shadow: 0 0 0 4px rgba(239,68,68,.25);
}

.tl-card-name {
    font-family: 'Fraunces', serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--card-bg);
    margin-bottom: 4px;
}

.tl-card-style {
    font-size: .78rem;
    color: #94d9d4;
    font-weight: 500;
    letter-spacing: .03em;
}

/* card body */
.tl-card-body {
    padding: 20px 22px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.tl-card-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.tl-ctag {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .74rem;
    font-weight: 600;
}
.tl-ctag.spec  { background: #eff6ff; color: #1d4ed8; }
.tl-ctag.lang  { background: #fef3c7; color: #92400e; }
.tl-ctag.mode  { background: #ccfbf1; color: var(--primary-blue-dark); }

.tl-card-meta {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.tl-card-meta-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .83rem;
    color: var(--text-light);
}

.tl-card-meta-row i {
    width: 18px;
    text-align: center;
    color: var(--primary-blue);
    font-size: .8rem;
}

/* fee */
.tl-card-fee {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: var(--light-bg);
    border-radius: 10px;
    margin-top: auto;
}

.tl-fee-amount {
    font-family: 'Fraunces', serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-dark);
}

.tl-fee-label {
    font-size: .72rem;
    color: var(--text-light);
    margin-top: 1px;
}

/* view btn */
.tl-view-btn {
    display: block;
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
    color: var(--card-bg);
    border: none;
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: all .25s;
    letter-spacing: .02em;
    position: relative;
    overflow: hidden;
}

.tl-view-btn::after {
    content: '';
    position: absolute;
    inset: 0;
    background: white;
    opacity: 0;
    transition: opacity .2s;
}
.tl-view-btn:hover::after { opacity: .1; }
.tl-view-btn:hover {
    color: white;
    transform: none;
    box-shadow: 0 6px 20px rgba(3,92,89,.3);
    text-decoration: none;
}
.tl-view-btn i { margin-left: 8px; }

/* ── EMPTY STATE ── */
.tl-empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 80px 20px;
    background: var(--card-bg);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
}

.tl-empty-icon {
    font-size: 3.5rem;
    color: var(--border-light);
    margin-bottom: 20px;
}

.tl-empty h3 {
    font-family: 'Fraunces', serif;
    font-size: 1.6rem;
    color: var(--text-dark);
    margin-bottom: 10px;
}

.tl-empty p { color: var(--text-light); font-size: .95rem; }

/* Pagination */
.pagination-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
}

.pagination li {
    margin: 0 5px;
}

.pagination li a, .pagination li span {
    display: block;
    padding: 8px 14px;
    border-radius: 8px;
    background-color: var(--light-bg);
    color: var(--text-dark);
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.pagination li a:hover {
    background-color: var(--primary-blue);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.pagination li.active span {
    background-color: var(--primary-blue);
    color: #fff;
    font-weight: 700;
}

.pagination li.disabled span {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Responsive */
@media (max-width: 768px) {
    .tl-filter-inner { gap: 8px; }
    .tl-select { min-width: 130px; }
    .tl-hero-title { font-size: 2.5rem; }
    .tl-hero { padding: 80px 0 60px; }
}

@media (max-width: 640px) {
    .tl-filter-wrap { padding: 8px 12px; }
    .tl-filter-inner { gap: 6px; }
    .tl-filter-label { font-size: 13px; }
    .tl-search { flex: 1; min-width: 120px; }
    .tl-select {
        flex: 1 1 calc(50% - 6px);
        min-width: 0;
        font-size: 12px;
        padding: 6px 8px;
    }
    .tl-filter-reset { font-size: 12px; padding: 6px 10px; }
}

@media (max-width: 480px) {
    .tl-hero-title { font-size: 2rem; }
    .tl-hero { padding: 60px 0 40px; }
    .tl-hero-sub { font-size: 1rem; }
    .tl-grid { gap: 20px; }
}
</style>
@endsection

@section('content')

<!-- ── HERO SECTION (Matching Cookie Policy) ── -->
<section class="tl-hero">
    <div class="tl-hero-inner">
        <div class="tl-hero-badge">
            <i class="fas fa-user-md"></i> Our Specialists
        </div>
        <h1 class="tl-hero-title">Find Your Perfect Counsellor</h1>
        <p class="tl-hero-sub">Browse our certified professionals and filter by your preferences to find the right match for your journey.</p>
    </div>
</section>

<!-- ── FILTER BAR ── -->
<div class="tl-filter-wrap">
    <div class="tl-filter-inner">
        <span class="tl-filter-label"><i class="fas fa-sliders-h"></i> Filter</span>

        <!-- Search -->
        <div class="tl-search">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search by name...">
        </div>

        <!-- Gender -->
        <select class="tl-select" id="filterGender">
            <option value="">All Genders</option>
            @foreach($filters['genders'] as $g)
                @if($g)<option value="{{ strtolower($g) }}">{{ ucfirst($g) }}</option>@endif
            @endforeach
        </select>

        <!-- Specialization -->
        <select class="tl-select" id="filterSpec">
            <option value="">All Specializations</option>
            @foreach($filters['specializations'] as $s)
                @if($s)<option value="{{ strtolower($s) }}">{{ ucfirst($s) }}</option>@endif
            @endforeach
        </select>

        <!-- Language -->
        <select class="tl-select" id="filterLang">
            <option value="">All Languages</option>
            @foreach($filters['languages'] as $l)
                @if($l)<option value="{{ strtolower($l) }}">{{ ucfirst($l) }}</option>@endif
            @endforeach
        </select>

        <!-- Session Mode -->
        <select class="tl-select" id="filterMode">
            <option value="">All Modes</option>
            @foreach($filters['modes'] as $m)
                @if($m)<option value="{{ strtolower($m) }}">{{ ucfirst($m) }}</option>@endif
            @endforeach
        </select>

        <!-- Experience -->
        <select class="tl-select" id="filterExp">
            <option value="">Any Experience</option>
            <option value="0-2">0–2 Years</option>
            <option value="3-5">3–5 Years</option>
            <option value="6-10">6–10 Years</option>
            <option value="10+">10+ Years</option>
        </select>

        <button class="tl-filter-reset" id="resetBtn">
            <i class="fas fa-times"></i> Reset
        </button>
    </div>
</div>

<!-- ── RESULTS BAR ── -->
<div class="tl-results-bar">
    <div class="tl-results-count">
        Showing <strong id="resultCount">{{ $therapists->count() }}</strong> Counsellors
    </div>
    <div class="tl-active-filters" id="activeFilters"></div>
</div>

<!-- ── GRID ── -->
<div class="tl-grid-wrap">
    <div class="tl-grid" id="therapistGrid">
        @forelse($therapists as $index => $therapist)
        @php
            $t        = $therapist;
            $firstName = ucfirst($t->first_name ?? 'N/A');
            $lastName  = ucfirst($t->last_name  ?? '');
            $fullName  = "$firstName $t->middle_name $lastName";
            $photo     = !empty($t->profile_photo)
                            ? asset('public/'.$t->profile_photo)
                            : 'https://ui-avatars.com/api/?name='.urlencode($firstName).'&background=0d9488&color=fff&size=200';
            $slug      = 'dr-' . Str::slug("$firstName $lastName");
            $spec      = $t->specialization ?? '';
            $lang      = $t->language ?? '';
            $mode      = $t->mode_session ?? '';
            $gender    = strtolower($t->gender ?? '');
            $exp       = (int)($t->experience ?? 0);
            $style     = $t->therapy_style ?? '';
            $fee       = $t->fee ?? '';
            $currency  = $t->currency ?? 'AED';
            $therapistId = $therapist->user_id ?? $t->id;
        @endphp
        <div class="tl-card"
            style="animation-delay: {{ $index * 0.04 }}s"
            data-name="{{ strtolower($fullName) }}"
            data-gender="{{ $gender }}"
            data-spec="{{ strtolower($spec) }}"
            data-lang="{{ strtolower($lang) }}"
            data-mode="{{ strtolower($mode) }}"
            data-exp="{{ $exp }}">

            <!-- Top -->
            <div class="tl-card-top">
                <div class="tl-card-photo-wrap">
                    <img src="{{ $photo }}" alt="{{ $fullName }}" class="tl-card-photo">
                    <div class="tl-card-avail {{ $t->status == 1 ? 'online' : 'offline' }}"
                         title="{{ $t->status == 1 ? 'Available' : 'Unavailable' }}">
                    </div>
                </div>
                <div class="tl-card-name">{{ $fullName }}</div> 
                @if($style)
                    <div class="tl-card-style">{{ $style }}</div>
                @endif
            </div>

            <!-- Body -->
            <div class="tl-card-body">
                <!-- Tags -->
                <div class="tl-card-tags">
                    @if($spec)
                        @foreach(array_slice(explode(',', $spec), 0, 2) as $s)
                            <span class="tl-ctag spec">{{ trim($s) }}</span>
                        @endforeach
                    @endif

                    @php
                        $langArray = json_decode($lang, true);
                        $displayLangs = !empty($langArray) ? array_slice($langArray, 0, 3) : [];
                        $joinedLangs = implode(', ', $displayLangs);
                    @endphp

                    @if($joinedLangs)
                        <span class="tl-ctag lang"><i class="fas fa-language"></i> {{ $joinedLangs }}</span>
                    @endif

                    @if($mode)
                        <span class="tl-ctag mode"><i class="fas fa-laptop"></i> {{ ucfirst($mode) }}</span>
                    @endif
                </div>

                <!-- Meta -->
                <div class="tl-card-meta">
                    @if($exp)
                    <div class="tl-card-meta-row">
                        <i class="fas fa-briefcase"></i>
                        {{ $exp }} years experience
                    </div>
                    @endif
                    @if($gender)
                    <div class="tl-card-meta-row">
                        <i class="fas fa-{{ $gender == 'male' ? 'mars' : 'venus' }}"></i>
                        {{ ucfirst($gender) }}
                    </div>
                    @endif
                </div>

                <!-- Fee -->
                @if($fee)
                <div class="tl-card-fee">
                    <div>
                        <div class="tl-fee-amount">{{ $currency }} {{ number_format((float)$fee, 0) }}</div>
                        <div class="tl-fee-label">per session</div>
                    </div>
                    <i class="fas fa-tag" style="color:var(--primary-blue); font-size:1.1rem;"></i>
                </div>
                @endif
            </div>

            <!-- CTA -->
            <a href="{{ route('therapist.detail', [$therapistId, $slug]) }}"
               class="tl-view-btn">
                View Profile <i class="fas fa-arrow-right"></i>
            </a> 
        </div>
        @empty
        <div class="tl-empty">
            <div class="tl-empty-icon"><i class="fas fa-user-slash"></i></div>
            <h3>No Counsellors Found</h3>
            <p>Our team is growing. Check back soon!</p>
        </div>
        @endforelse
    </div>
    
    <div class="pagination-wrapper">
        {{ $therapists->links('pagination::bootstrap-5') }}
    </div>
    
    <!-- JS empty state -->
    <div id="noResults" style="display:none;" class="tl-empty" style="margin-top:24px;">
        <div class="tl-empty-icon"><i class="fas fa-filter"></i></div>
        <h3>No results match your filters</h3>
        <p>Try adjusting or resetting your filters.</p>
    </div>
</div>

<script>
(function () {
    const grid    = document.getElementById('therapistGrid');
    const noRes   = document.getElementById('noResults');
    const countEl = document.getElementById('resultCount');
    const chips   = document.getElementById('activeFilters');

    const search  = document.getElementById('searchInput');
    const fGender = document.getElementById('filterGender');
    const fSpec   = document.getElementById('filterSpec');
    const fLang   = document.getElementById('filterLang');
    const fMode   = document.getElementById('filterMode');
    const fExp    = document.getElementById('filterExp');
    const resetBtn= document.getElementById('resetBtn');

    function expMatch(cardExp, filterVal) {
        if (!filterVal) return true;
        const e = parseInt(cardExp) || 0;
        if (filterVal === '0-2')  return e >= 0  && e <= 2;
        if (filterVal === '3-5')  return e >= 3  && e <= 5;
        if (filterVal === '6-10') return e >= 6  && e <= 10;
        if (filterVal === '10+')  return e > 10;
        return true;
    }

    function applyFilters() {
        const sVal = search.value.toLowerCase().trim();
        const gVal = fGender.value.toLowerCase();
        const spVal= fSpec.value.toLowerCase();
        const lVal = fLang.value.toLowerCase();
        const mVal = fMode.value.toLowerCase();
        const eVal = fExp.value;

        const cards = grid.querySelectorAll('.tl-card');
        let visible = 0;

        cards.forEach(card => {
            const name = card.dataset.name  || '';
            const gen  = card.dataset.gender|| '';
            const spec = card.dataset.spec  || '';
            const lang = card.dataset.lang  || '';
            const mode = card.dataset.mode  || '';
            const exp  = card.dataset.exp   || '0';

            const show =
                (!sVal  || name.includes(sVal)) &&
                (!gVal  || gen === gVal) &&
                (!spVal || spec.includes(spVal)) &&
                (!lVal  || lang.includes(lVal)) &&
                (!mVal  || mode.includes(mVal)) &&
                expMatch(exp, eVal);

            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        countEl.textContent = visible;
        if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';

        // Active filter chips
        if (chips) {
            chips.innerHTML = '';
            const active = [
                { val: sVal,  label: `"${sVal}"`,        id: 'search' },
                { val: gVal,  label: ucFirst(gVal),       id: 'gender' },
                { val: spVal, label: ucFirst(spVal),      id: 'spec'   },
                { val: lVal,  label: ucFirst(lVal),       id: 'lang'   },
                { val: mVal,  label: ucFirst(mVal),       id: 'mode'   },
                { val: eVal,  label: `Exp: ${eVal} yrs`,  id: 'exp'    },
            ];

            active.filter(f => f.val).forEach(f => {
                const chip = document.createElement('div');
                chip.className = 'tl-filter-chip';
                chip.innerHTML = `${f.label} <button onclick="clearFilter('${f.id}')" title="Remove">✕</button>`;
                chips.appendChild(chip);
            });
        }
    }

    window.clearFilter = function(id) {
        if (id === 'search') search.value = '';
        if (id === 'gender') fGender.value = '';
        if (id === 'spec')   fSpec.value = '';
        if (id === 'lang')   fLang.value = '';
        if (id === 'mode')   fMode.value = '';
        if (id === 'exp')    fExp.value = '';
        applyFilters();
    };

    function ucFirst(str) {
        return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    }

    [search, fGender, fSpec, fLang, fMode, fExp].forEach(el => {
        if (el) {
            el.addEventListener('input', applyFilters);
            el.addEventListener('change', applyFilters);
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (search) search.value = '';
            if (fGender) fGender.value = '';
            if (fSpec) fSpec.value = '';
            if (fLang) fLang.value = '';
            if (fMode) fMode.value = '';
            if (fExp) fExp.value = '';
            applyFilters();
        });
    }
    
    applyFilters();
})();
</script>
@endsection