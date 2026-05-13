{{-- =============================================

     FILE: resources/views/homenew/blog.blade.php

     Well Mindly – Blog / Insights Page

     EXACT FIGMA MATCH

     ============================================= --}}

@extends('homenew.template.layout')



@section('title', 'Insights for a Balanced Life – Well Mindly')



@section('metadata')

<style>

/* ══════════════════════════════════════════

   BLOG PAGE – Exact Figma Match

   Prefix: bl- (no conflict)

══════════════════════════════════════════ */



/* ── HERO ── */

.bl-hero {

    text-align: center;

    padding: 100px 40px 60px;

   /* background: linear-gradient(160deg, #e0f7f5 0%, #eef6f5 60%, #f4f0fc 100%);*/

}

.bl-hero h1 {

   font-family: 'Newsreader', serif;

    font-size: clamp(2.6rem, 6vw, 4.2rem);

    font-weight: 400;

	font-style: italic;

    line-height: 1.1;

    margin-bottom: 18px;

}

.bl-hero h1 em {

    font-family: 'Newsreader', serif;

    font-style: italic;

    font-weight: 400;

    color: #00696d;

}

.bl-hero p {

    font-size: 0.97rem;

    line-height: 1.75;

    max-width: 500px;

    margin: 0 auto;

}



/* ── FEATURED CARD ── */

.bl-featured-wrap {

    max-width: 1300px;

    margin: 0 auto;

    padding: 48px 60px 0;

}

.bl-featured {

   background: 

    linear-gradient(135deg, #f4d5fe 0%, white 50%, #73c9cd 100%);

    border-radius: 24px;

    display: grid;

    grid-template-columns: 380px 1fr;

    overflow: hidden;

    min-height: 460px;

}

.bl-featured-img {

   /* background: linear-gradient(145deg, #d6c2ea 0%, #b8e8e6 100%); */

    display: flex;

    align-items: flex-end;

    justify-content: center;

    overflow: hidden;

    min-height: 320px;

}

.bl-featured-img img {

    width: 90%;

	    height: 100%;

    max-width: 325px;

    object-fit: contain;

}

.bl-featured-body {

    padding: 44px 48px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    background: linear-gradient(135deg, transparent 0%, rgba(196,234,233,0.3) 100%);

}

.bl-featured-tag {

    display: inline-block;

    background: #f3d2fe;

    color: #a78bc4;

    font-size: 0.72rem;

    font-weight: 700;

    letter-spacing: 0.08em;

    text-transform: uppercase;

    padding: 5px 16px;

    border-radius: 50px;

    margin-bottom: 20px;

    width: fit-content;

}

.bl-featured-body h2 {

    font-family: 'Playfair Display', Georgia, serif;

    font-style: italic;

    font-size: clamp(1.6rem, 2.8vw, 3.2rem);

    font-weight: 600;

    color: #0e6b5e;

    line-height: 1.25;

    margin-bottom: 16px;

}

.bl-featured-body p {

    font-size: 0.93rem;

    line-height: 1.75;

    margin-bottom: 28px;

    max-width: 440px;

}

.bl-btn-read {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    background: #0e6b5e;

    color: #fff;

    font-family: 'DM Sans', sans-serif;

    font-size: 0.9rem;

    font-weight: 600;

    padding: 18px 28px;

    border-radius: 50px;

    text-decoration: none;

    width: fit-content;

    transition: background 0.2s, transform 0.2s;

}

.bl-btn-read:hover { background: #0a4f46; transform: translateY(-2px); }

.bl-btn-read svg { flex-shrink: 0; }



/* ── MAIN CONTENT AREA (posts + sidebar) ── */

.bl-main {

    max-width: 1250px;

    margin: 0 auto;

    padding: 48px 60px 60px;

    display: grid;

    grid-template-columns: 1fr 300px;

    gap: 48px;

    align-items: start;

}



/* ── FILTER TABS ── */

.bl-filters {

    display: flex;

    gap: 10px;

    flex-wrap: wrap;

    margin-bottom: 32px;

}

.bl-filter-btn {

    background: #fff;

    border: 1.5px solid #dde8e8;

    color: #3d6060;

    font-family: 'DM Sans', sans-serif;

    font-size: 0.85rem;

    font-weight: 500;

    padding: 7px 20px;

    border-radius: 50px;

    cursor: pointer;

    transition: all 0.2s;

}

.bl-filter-btn.active,

.bl-filter-btn:hover {

    background: #0e6b5e;

    border-color: #0e6b5e;

    color: #fff;

}



/* ── POSTS GRID ── */

.bl-posts-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 24px;

}

.bl-post-card {

    background: #fff;

    border-radius: 16px;

    overflow: hidden;

    cursor: pointer;

    transition: transform 0.2s, box-shadow 0.2s;

}

.bl-post-card:hover {

    transform: translateY(-3px);

    box-shadow: 0 8px 28px rgba(19,185,221,0.10);

}

.bl-post-thumb {

    width: 100%;

    height: 215px;

    overflow: hidden;

}

.bl-post-thumb img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;

    transition: transform 0.3s;

}

.bl-post-card:hover .bl-post-thumb img { transform: scale(1.04); }

.bl-post-body { padding: 20px 20px 24px; }

.bl-post-date {

    font-size: 0.55rem;

    font-weight: 400;

    letter-spacing: 0.06em;

    text-transform: uppercase;

	color: black !important;

    margin-bottom: 10px;

}

.bl-post-title {

    font-size: 0.9rem;

    font-weight: 500;

	font-family: 'Newsreader', serif;

    color: black !important;

    line-height: 1.35;

    margin-bottom: 10px;

}

.bl-post-excerpt {

    font-size: 0.55rem;

    color: #8c9595 !important;

    line-height: 1.85;

}



/* ── PAGINATION ── */

.bl-pagination {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 18px;

    margin-top: 36px;

    font-size: 0.9rem;

    color: #3d6060;

}

.bl-pg-btn {

    width: 32px;

    height: 32px;

    border-radius: 50%;

    border: 1.5px solid #cddede;

    background: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    cursor: pointer;

    color: #3d6060;

    transition: all 0.2s;

    text-decoration: none;

}

.bl-pg-btn:hover { background: #13b9dd; border-color: #13b9dd; color: #fff; }



/* ── SIDEBAR ── */

.bl-sidebar {}



/* Search box */

.bl-search-box {

    background: #f1f4f4;

    border-radius: 32px;

    padding: 22px 22px;

    margin-bottom: 24px;

    box-shadow: 0 2px 12px rgba(19,185,221,0.05);

}

.bl-search-label {

    font-size: 0.72rem;

    font-weight: 700;

    letter-spacing: 0.14em;

    text-transform: uppercase;

    color: #1a787b;

    margin-bottom: 14px;

}

.bl-search-row {

    display: flex;

    align-items: center;

    background: #ffffff;

    border-radius: 50px;

    padding: 10px 18px;

    gap: 8px;

}

.bl-search-row input {

    flex: 1;

    border: none;

    background: transparent;

    outline: none;

    font-family: 'DM Sans', sans-serif;

    font-size: 0.88rem;

    color: #1a3a3a;

}

.bl-search-row input::placeholder { color: #b0c4c4; }

.bl-search-row svg { color: #6a9090; flex-shrink: 0; }



/* Recent posts */

.bl-sidebar-box {

    background: #f1f4f4;

    border-radius: 32px;

    padding: 22px 22px;

    margin-bottom: 24px;

    box-shadow: 0 2px 12px rgba(19,185,221,0.05);

}

.bl-sidebar-label {

    font-size: 0.72rem;

    font-weight: 700;

    letter-spacing: 0.14em;

    text-transform: uppercase;

    color:#1a787b;

    margin-bottom: 18px;

}

.bl-recent-item {

    display: flex;

    gap: 14px;

    align-items: flex-start;

    margin-bottom: 16px;

}

.bl-recent-item:last-child { margin-bottom: 0; }

.bl-recent-thumb {

    width: 52px;

    height: 52px;

    border-radius: 10px;

    overflow: hidden;

    flex-shrink: 0;

    background: #e0f7f7;

}

.bl-recent-thumb img {

    width: 100%;

    height: 100%;

    object-fit: cover;

}

.bl-recent-cat {

    font-size: 0.7rem;

    font-weight: 400;

    letter-spacing: 0.08em;

    text-transform: uppercase;

    color: black !important;

    margin-bottom: 4px;

}

.bl-recent-title {

    font-size: 0.85rem;

    font-weight: 500;

    color: black !important;

    line-height: 1.35;

}



/* Tags */

.bl-tags-wrap {

    display: flex;

    flex-wrap: wrap;

    gap: 8px;

    margin-top: 4px;

}

.bl-tag {

    display: inline-block;

    background: #ffffff;

    border: 1px solid #dde8e8;

    color: black !important;

    font-size: 0.8rem;

    padding: 5px 14px;

    border-radius: 50px;

    cursor: pointer;

    transition: all 0.2s;

    text-decoration: none;

}

.bl-tag:hover { background: #e0f7f7; border-color: #13b9dd; color: #0e6b5e; }



/* Mindful Mondays widget */

.bl-mindful-box {

    background: #f3d2fe;

    border-radius: 16px;

    padding: 26px 22px;

    position: relative;

    overflow: hidden;

}

/*.bl-mindful-box::before {

    content: '✉';

    position: absolute;

    top: 16px;

    right: 16px;

    font-size: 2rem;

    opacity: 0.15;

}

*/

.bl-mindful-title {

    font-family: 'Newsreader', serif;

    font-style: italic;

    font-size: 1.2rem;

    color: #795e84;

    margin-bottom: 10px;

}

.bl-mindful-desc {

    font-size: 0.83rem;

    color: #795e84;

    line-height: 1.65;

    margin-bottom: 18px;

}

.bl-mindful-input {

    width: 100%;

    border: none;

    border-radius: 25px;

    padding: 11px 14px;

    font-family: 'DM Sans', sans-serif;

    font-size: 0.85rem;

    color: #1a3a3a;

    outline: none;

    margin-bottom: 10px;

    background: rgba(255,255,255,0.8);

    box-sizing: border-box;

}

.bl-mindful-input::placeholder { color: #b0c4c4; }

.bl-mindful-btn {

    width: 100%;

    background: #0e6b5e;

    color: #fff;

    border: none;

    border-radius: 50px;

    padding: 12px;

    font-family: 'DM Sans', sans-serif;

    font-size: 0.9rem;

    font-weight: 600;

    cursor: pointer;

    transition: background 0.2s;

}

.bl-mindful-btn:hover { background: #0a4f46; }



/* ── REVEAL ── */

.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }

.reveal.visible { opacity: 1; transform: translateY(0); }



/* ── RESPONSIVE ── */

@media (max-width: 1024px) {

    .bl-featured-wrap { padding: 40px 40px 0; }

    .bl-main          { padding: 40px 40px 48px; gap: 32px; }

}

@media (max-width: 860px) {

    .bl-hero          { padding: 80px 24px 44px; }

    .bl-featured-wrap { padding: 32px 24px 0; }

    .bl-featured      { grid-template-columns: 1fr; }

    .bl-featured-img  { min-height: 220px; }

    .bl-featured-body { padding: 28px 24px; }

    .bl-main          { grid-template-columns: 1fr; padding: 32px 24px 48px; }

    .bl-posts-grid    { grid-template-columns: 1fr; }

}

/* ── RESPONSIVE ENHANCEMENTS ── */

/* Mobile First approach – overwriting existing desktop styles */



/* Tablet & Medium Screens (max-width: 1024px) */

@media (max-width: 1024px) {

    .bl-featured-wrap {

        padding: 40px 30px 0;

    }

    

    .bl-main {

        padding: 40px 30px 48px;

        gap: 40px;

    }

    

    .bl-featured-body {

        padding: 36px 32px;

    }

    

    .bl-featured-body h2 {

        font-size: 2rem;

    }

    

    .bl-posts-grid {

        gap: 20px;

    }

}



/* Small Tablet & Large Phones (max-width: 860px) */

@media (max-width: 860px) {

    .bl-hero {

        padding: 70px 20px 40px;

    }

    

    .bl-hero h1 {

        font-size: 2.2rem;

        margin-bottom: 12px;

    }

    

    .bl-hero p {

        font-size: 0.9rem;

        max-width: 90%;

    }

    

    .bl-featured-wrap {

        padding: 30px 20px 0;

    }

    

    .bl-featured {

        grid-template-columns: 1fr;

        border-radius: 20px;

        min-height: auto;

    }

    

    .bl-featured-img {

        min-height: 240px;

        order: 2;

    }

    

    .bl-featured-img img {

        width: 85%;

        max-width: 260px;

    }

    

    .bl-featured-body {

        padding: 28px 24px;

        order: 1;

    }

    

    .bl-featured-body h2 {

        font-size: 1.8rem;

    }

    

    .bl-main {

        grid-template-columns: 1fr;

        padding: 30px 20px 48px;

        gap: 48px;

    }

    

    .bl-posts-grid {

        grid-template-columns: 1fr;

        gap: 24px;

    }

    

    .bl-post-thumb {

        height: 200px;

    }

    

    .bl-filters {

        margin-bottom: 28px;

        justify-content: center;

    }

    

    .bl-filter-btn {

        padding: 6px 16px;

        font-size: 0.8rem;

    }

    

    /* Sidebar adjustments */

    .bl-sidebar {

        max-width: 400px;

        margin: 0 auto;

        width: 100%;

    }

    

    .bl-search-box,

    .bl-sidebar-box,

    .bl-mindful-box {

        padding: 20px;

    }

    

    /* Pagination */

    .blad-pagination {

        gap: 12px;

        margin-top: 32px;

    }

    

    .blad-pg-btn {

        width: 34px;

        height: 34px;

        font-size: 16px;

    }

}



/* Mobile Phones (max-width: 600px) */

@media (max-width: 600px) {

    .bl-hero {

        padding: 50px 16px 30px;

    }

    

    .bl-hero h1 {

        font-size: 1.8rem;

    }

    

    .bl-hero p {

        font-size: 0.85rem;

        max-width: 100%;

        padding: 0 8px;

    }

    

    .bl-featured-wrap {

        padding: 20px 16px 0;

    }

    

    .bl-featured-img {

        min-height: 180px;

    }

    

    .bl-featured-img img {

        width: 80%;

        max-width: 200px;

    }

    

    .bl-featured-body {

        padding: 20px 18px;

    }

    

    .bl-featured-tag {

        font-size: 0.65rem;

        padding: 4px 12px;

        margin-bottom: 12px;

    }

    

    .bl-featured-body h2 {

        font-size: 1.4rem;

        margin-bottom: 12px;

    }

    

    .bl-featured-body p {

        font-size: 0.85rem;

        margin-bottom: 20px;

        max-width: 100%;

    }

    

    .bl-btn-read {

        padding: 12px 20px;

        font-size: 0.85rem;

    }

    

    .bl-main {

        padding: 24px 16px 40px;

        gap: 40px;

    }

    

    .bl-filters {

        gap: 8px;

        margin-bottom: 24px;

    }

    

    .bl-filter-btn {

        padding: 5px 12px;

        font-size: 0.75rem;

    }

    

    .bl-posts-grid {

        gap: 20px;

    }

    

    .bl-post-thumb {

        height: 180px;

    }

    

    .bl-post-body {

        padding: 16px 16px 20px;

    }

    

    .bl-post-date {

        font-size: 0.65rem;

        margin-bottom: 8px;

    }

    

    .bl-post-title {

        font-size: 0.95rem;

        margin-bottom: 8px;

    }

    

    .bl-post-excerpt {

        font-size: 0.8rem;

    }

    

    /* Sidebar */

    .bl-search-box,

    .bl-sidebar-box,

    .bl-mindful-box {

        padding: 16px;

    }

    

    .bl-search-label,

    .bl-sidebar-label {

        font-size: 0.65rem;

        margin-bottom: 12px;

    }

    

    .bl-search-row {

        padding: 8px 14px;

    }

    

    .bl-search-row input {

        font-size: 0.8rem;

    }

    

    .bl-recent-item {

        gap: 12px;

    }

    

    .bl-recent-thumb {

        width: 44px;

        height: 44px;

    }

    

    .bl-recent-cat {

        font-size: 0.6rem;

    }

    

    .bl-recent-title {

        font-size: 0.8rem;

    }

    

    .bl-tag {

        font-size: 0.7rem;

        padding: 4px 10px;

    }

    

    .bl-mindful-title {

        font-size: 1rem;

    }

    

    .bl-mindful-desc {

        font-size: 0.75rem;

        margin-bottom: 14px;

    }

    

    .bl-mindful-input {

        padding: 9px 12px;

        font-size: 0.8rem;

    }

    

    .bl-mindful-btn {

        padding: 10px;

        font-size: 0.85rem;

    }

    

    /* Pagination */

    .blad-pagination {

        gap: 8px;

        margin-top: 28px;

    }

    

    .blad-pg-btn {

        width: 30px;

        height: 30px;

        font-size: 14px;

    }

    

    .blad-pg-info {

        font-size: 0.8rem;

    }

}



/* Very Small Devices (max-width: 380px) */

@media (max-width: 380px) {

    .bl-hero h1 {

        font-size: 1.5rem;

    }

    

    .bl-featured-body h2 {

        font-size: 1.2rem;

    }

    

    .bl-filter-btn {

        padding: 4px 10px;

        font-size: 0.7rem;

    }

    

    .bl-post-title {

        font-size: 0.9rem;

    }

    

    .blad-pagination {

        gap: 6px;

        flex-wrap: wrap;

    }

    

    .blad-pg-btn {

        width: 28px;

        height: 28px;

        font-size: 12px;

    }

}



/* Landscape Mode for Mobile */

@media (max-width: 860px) and (orientation: landscape) {

    .bl-hero {

        padding: 40px 20px 30px;

    }

    

    .bl-featured-img {

        min-height: 200px;

    }

    

    .bl-featured-img img {

        max-height: 180px;

        width: auto;

    }

    

    .bl-posts-grid {

        grid-template-columns: repeat(2, 1fr);

    }

    

    .bl-post-thumb {

        height: 160px;

    }

}



/* Large Desktop (min-width: 1400px) – optional refinement */

@media (min-width: 1400px) {

    .bl-featured-wrap {

        max-width: 1400px;

    }

    

    .bl-main {

        max-width: 1350px;

    }

    

    .bl-posts-grid {

        gap: 30px;

    }

    

    .bl-post-thumb {

        height: 240px;

    }

}



/* High-resolution Retina screens */

@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {

    .bl-post-thumb img,

    .bl-recent-thumb img,

    .bl-featured-img img {

        image-rendering: -webkit-optimize-contrast;

        image-rendering: crisp-edges;

    }

}



/* Accessibility – Reduced Motion */

@media (prefers-reduced-motion: reduce) {

    .reveal {

        transition: none !important;

        opacity: 1 !important;

        transform: none !important;

    }

    

    .bl-post-card:hover {

        transform: none !important;

    }

    

    .bl-post-card:hover .bl-post-thumb img {

        transform: none !important;

    }

    

    .bl-btn-read:hover {

        transform: none !important;

    }

}



/* Print Styles */

@media print {

    .bl-hero,

    .bl-featured,

    .bl-posts-grid,

    .bl-sidebar {

        break-inside: avoid;

    }

    

    .bl-btn-read,

    .bl-filter-btn,

    .blad-pagination,

    .bl-mindful-box {

        display: none;

    }

    

    .bl-post-card {

        break-inside: avoid;

        page-break-inside: avoid;

    }

}



</style>

<style>

/* PAGINATION FIXED UI */

.blad-pagination {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 18px;

    margin-top: 40px;

    font-size: 0.9rem;

}



.blad-pg-btn {

    width: 38px;

    height: 38px;

    border-radius: 50%;

    border: 1.5px solid #cddede;

    background: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    cursor: pointer;

    color: #3d6060;

    font-size: 18px;

    text-decoration: none;

    transition: all 0.2s ease;

}



.blad-pg-btn:hover {

    background: #13b9dd;

    border-color: #13b9dd;

    color: #fff;

}



.blad-pg-btn.disabled {

    opacity: 0.4;

    cursor: not-allowed;

    pointer-events: none;

}



.blad-pg-info {

    font-weight: 500;

    color: #3d6060;

}



.blad-pg-btn.active {

    background: #0e6b5e;

    border-color: #0e6b5e;

    color: #fff;

    font-weight: 600;

}



.bl-mindful-box img {

    width: 60px; /* Icon size */

	float: right;

       margin: -53px -24px;

 /* Margin for spacing */

}

</style>



<style>

.category-tag {

    display: inline-block;

    padding: 1px 5px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 600;

    color: #ff2e63;

    background: rgba(255, 46, 99, 0.1);

    border: 1px solid rgba(255, 46, 99, 0.3);

    transition: all 0.3s ease;

    position: relative;

}



/* Hover effect */

.category-tag:hover {

    background: linear-gradient(135deg, #ff2e63, #ff6a88);

    color: #fff;

    box-shadow: 0 6px 18px rgba(255, 46, 99, 0.4);

    transform: translateY(-2px);

}



/* Subtle fade animation */

.category-tag {

    animation: fadeIn 0.5s ease-in-out;

}



@keyframes fadeIn {

    from {

        opacity: 0;

        transform: translateY(6px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}

</style>

@endsection



@section('hero')

{{-- ── HERO ── --}}

<section class="bl-hero">

    <h1 class="a1">Insights for a <em>Balanced</em> Life</h1>

    <p class="a2">

        Blog is actually useful and student-friendly. Keep it. 
        
        Current titles like “Thoughts at 2 AM” are strong.  

    </p>

</section>

@endsection



@section('content')



{{-- ══ FEATURED POST ══ --}}

<div class="bl-featured-wrap reveal">

    <div class="bl-featured">

        <div class="bl-featured-img">

            <img src="{{ asset('public/assets/wellmindly/news.png') }}" alt="Featured post illustration">

        </div>

        <div class="bl-featured-body">

            <span class="bl-featured-tag">Featured Insight</span>



				@if($featured)

					

				<h2>{{ $featured->page_headline }}</h2>

          <p>{{ Str::limit($featured->page_title, 120) }}</p>

           <!-- <h2>Navigating Academic Stress with Mindfulness</h2>

            <p>

                In an era of constant performance pressure, learning how to

                remain anchored in the present moment is the ultimate

                competitive advantage for modern students.

            </p>-->

            <a href="{{ route('blog.show', $featured->id) }}" class="bl-btn-read">

                Read More

                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>

            </a>

			@endif

        </div>

    </div>

</div>



{{-- ══ MAIN: POSTS + SIDEBAR ══ --}}

<div class="bl-main">



    {{-- LEFT: Filter + Posts grid --}}

    <div class="bl-posts-area">



        {{-- Filter tabs --}}

        <div class="bl-filters reveal">

		{{-- @php $filters = ['All','Mindfulness','Stress','University Life','Mental Health']; @endphp --}}

		

		<div class="bl-filters reveal">



    {{-- All --}}

		{{-- <a href="{{ route('blogs') }}" 

       class="bl-filter-btn {{ request('category_id') ? '' : 'active' }}">

        All

    </a> --}}

	

	{{-- All --}}

<a href="{{ route('blogs', array_filter(['search' => request('search')])) }}" 

   class="bl-filter-btn {{ request('category') ? '' : 'active' }}">

    All

</a>



    {{-- Categories --}}

		{{--   @foreach($categories as $cat)

        <a href="{{ route('blogs', ['category' => $cat->slug]) }}" 

           class="bl-filter-btn {{ request('category') == $cat->slug ? 'active' : '' }}">

            {{ $cat->name }}

        </a>

    @endforeach --}}

	

	{{-- Categories --}}

@foreach($categories as $cat)

    <a href="{{ route('blogs', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}" 

       class="bl-filter-btn {{ request('category') == $cat->slug ? 'active' : '' }}">

        {{ $cat->name }}

    </a>

@endforeach



</div>



{{--   @foreach($filters as $i => $f)

                <button class="bl-filter-btn {{ $i === 0 ? 'active' : '' }}">{{ $f }}</button>

            @endforeach --}}

        </div>



        {{-- Posts grid --}}

        <div class="bl-posts-grid">

		{{-- @php

                $posts = [

                    [

                        'date'    => 'May 12, 2024',

                        'title'   => 'The Art of Digital Detox in Dorm Life',

                        'excerpt' => 'Small changes to your phone habits that can drastically improve your nightly sleep quality.',

                        'img'     => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80',

                    ],

                    [

                        'date'    => 'May 08, 2024',

                        'title'   => 'Journaling: A Mirror for Your Inner Self',

                        'excerpt' => 'How five minutes of daily writing can help you process complex academic emotions.',

                        'img'     => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&q=80',

                    ],

                    [

                        'date'    => 'May 05, 2024',

                        'title'   => 'Morning Rituals for Early Lectures',

                        'excerpt' => 'Transitioning from grogginess to clarity with these science-backed morning habits.',

                        'img'     => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=400&q=80',

                    ],

                    [

                        'date'    => 'April 28, 2024',

                        'title'   => 'The Power of Social Connectivity',

                        'excerpt' => 'Why finding your "tribe" is the single most important factor for university well-being.',

                        'img'     => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=400&q=80',

                    ],

                    [

                        'date'    => 'April 22, 2024',

                        'title'   => 'Sustainable Study Habits',

                        'excerpt' => 'Moving away from burnout culture towards a more rhythmic approach to learning.',

                        'img'     => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&q=80',

                    ],

                    [

                        'date'    => 'April 15, 2024',

                        'title'   => 'Nature\'s Role in Cognitive Recovery',

                        'excerpt' => 'How just ten minutes in green space can reset your focus after a long study session.',

                        'img'     => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=400&q=80',

                    ],

                ];

		@endphp--}}

		 @if($blogs->count())

		@foreach($blogs as $blog)

    <a href="{{ route('blog.show', $blog->id) }}" style="text-decoration:none;">

        <div class="bl-post-card reveal">

            

            <div class="bl-post-thumb">

                @if($blog->display_image)

                    <img src="{{ asset('public/'.$blog->display_image) }}" alt="{{ $blog->page_title }}" loading="lazy">

                @else

                    <img src="https://via.placeholder.com/400x250" loading="lazy">

                @endif

            </div>



            <div class="bl-post-body">

                <div class="bl-post-date">

                    {{ strtoupper($blog->created_at->format('M d, Y')) }}

                </div>



                <div class="bl-post-title">

                    {{ Str::limit($blog->page_title, 70) }}

                </div>



                <p class="bl-post-excerpt">

                    {{ Str::limit($blog->page_headline, 100) }}

                </p>       

					<p class="bl-post-excerpt">

					<span class="category-tag">

						{{ Str::limit($blog->category->name ?? 'N/A', 100) }}


						</span>

					</p>

            </div>



        </div>

    </a>

@endforeach

@else

	      <p style="text-align:center; grid-column: 1 / -1;">

            No blogs found

        </p>

    @endif

	

{{--    @foreach($posts as $post)

                <div class="bl-post-card reveal">

                    <div class="bl-post-thumb">

                        <img src="{{ $post['img'] }}" alt="{{ $post['title'] }}" loading="lazy">

                    </div>

                    <div class="bl-post-body">

                        <div class="bl-post-date">{{ strtoupper($post['date']) }}</div>

                        <div class="bl-post-title">{{ $post['title'] }}</div>

                        <p class="bl-post-excerpt">{{ $post['excerpt'] }}</p>

                    </div>

                </div>

            @endforeach    --}}   



			{{--	@foreach($blogs as $blog)

                <div class="bl-post-card reveal">

                    <div class="bl-post-thumb">

                        <img src="{{ asset('public/'.$blog->display_image) }}" alt="{{ $blog->page_title }}" loading="lazy">

                    </div>

                    <div class="bl-post-body">

                        <div class="bl-post-date">{{ strtoupper($blog['date']) }}</div>

                        <div class="bl-post-title">{{ $blog['title'] }}</div>

                        <p class="bl-post-excerpt">{{ $blog['excerpt'] }}</p>

                    </div>

                </div>

            @endforeach --}}

        </div>



        {{-- Pagination --}}

		

		{{--	<div class="blad-pagination reveal">

    {{ $blogs->links() }}

</div>--}}



<div class="blad-pagination reveal">



    {{-- Prev --}}

    @if ($blogs->onFirstPage())

        <span class="blad-pg-btn disabled">‹</span>

    @else

        <a href="{{ $blogs->previousPageUrl() }}" class="blad-pg-btn">‹</a>

    @endif



    {{-- Page Numbers --}}

    @for ($i = 1; $i <= $blogs->lastPage(); $i++)

        @if ($i == $blogs->currentPage())

            <span class="blad-pg-btn active">{{ $i }}</span>

        @else

            <a href="{{ $blogs->url($i) }}" class="blad-pg-btn">{{ $i }}</a>

        @endif

    @endfor



    {{-- Next --}}

    @if ($blogs->hasMorePages())

        <a href="{{ $blogs->nextPageUrl() }}" class="blad-pg-btn">›</a>

    @else

        <span class="blad-pg-btn disabled">›</span>

    @endif



</div>



       <!-- <div class="bl-pagination reveal">

            <a href="#" class="bl-pg-btn">

                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>

            </a>

            <span>Page 1 of 12</span>

            <a href="#" class="bl-pg-btn">

                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>

            </a>

        </div>-->

    </div>



    {{-- RIGHT: Sidebar --}}

    <aside class="bl-sidebar">



        {{-- Search --}}

			{{--    <div class="bl-search-box reveal">

            <p class="bl-search-label">Search Insights</p>

            <div class="bl-search-row">

                <input type="text" placeholder="What are you seeking?">

                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>

            </div>

        </div> --}} 

		

		{{-- Search --}}

<div class="bl-search-box reveal">

    <p class="bl-search-label">Search Insights</p>

    <form method="GET" action="{{ route('blogs') }}">

        {{-- Category filter preserve karo --}}

        @if(request('category'))

            <input type="hidden" name="category" value="{{ request('category') }}">

        @endif

        <div class="bl-search-row">

            <input 

                type="text" 

                name="search"

                placeholder="What are you seeking?"

                value="{{ request('search') }}"

            >

            <button type="submit" style="background:none; border:none; cursor:pointer; padding:0; display:flex;">

                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6a9090" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                    <circle cx="11" cy="11" r="8"/>

                    <path d="m21 21-4.35-4.35"/>

                </svg>

            </button>

        </div>

    </form>

</div>



        {{-- Recent Posts --}}

        <div class="bl-sidebar-box reveal">

            <p class="bl-sidebar-label">Recent Posts</p>

			

			@foreach($recentBlogs as $r)

    <a href="{{ route('blog.show', $r->id) }}" style="text-decoration:none;">

        <div class="bl-recent-item">

            

            <div class="bl-recent-thumb">

                @if($r->display_image)

                    <img src="{{ asset('public/'.$r->display_image) }}" loading="lazy">

                @else

                    <img src="https://via.placeholder.com/100">

                @endif

            </div>



            <div>

                <div class="bl-recent-cat">BLOG</div>

                <div class="bl-recent-title">

                    {{ Str::limit($r->page_title, 50) }}

                </div>

            </div>



        </div>

    </a>

@endforeach



			{{--  @php

                $recent = [

                    ['cat' => 'Rituals',      'title' => 'The Zen of Brewing Tea',       'img' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=100&q=80'],

                    ['cat' => 'Architecture', 'title' => 'Spaces That Calm the Mind',    'img' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=100&q=80'],

                    ['cat' => 'Health',       'title' => 'Hydration & Brain Function',   'img' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=100&q=80'],

                ];

            @endphp

            @foreach($recent as $r)

                <div class="bl-recent-item">

                    <div class="bl-recent-thumb">

                        <img src="{{ $r['img'] }}" alt="{{ $r['title'] }}" loading="lazy">

                    </div>

                    <div>

                        <div class="bl-recent-cat">{{ strtoupper($r['cat']) }}</div>

                        <div class="bl-recent-title">{{ $r['title'] }}</div>

                    </div>

                </div>

            @endforeach--}}

        </div>



        {{-- Popular Tags --}}

        <div class="bl-sidebar-box reveal">

            <p class="bl-sidebar-label">Popular Tags</p>

            <div class="bl-tags-wrap">

                @php $tags = ['Meditation','Sleep Hygiene','Yoga','Exams','Focus','Anxiety','Productivity']; @endphp

                @foreach($tags as $tag)

                    <a href="#" class="bl-tag">{{ $tag }}</a>

                @endforeach

            </div>

        </div>



        {{-- Mindful Mondays newsletter --}}

     <!--   <div class="bl-mindful-box reveal">

            <div class="bl-mindful-title">Mindful Mondays</div>

			<img src="{{ asset('public/assets/wellmindly/icons/mail.png') }}">

            <p class="bl-mindful-desc">

                Join 15,000+ students receiving weekly reflections on balance, focus, and mental clarity.

            </p>

            <input type="email" class="bl-mindful-input" placeholder="Your email address">

            <button class="bl-mindful-btn">Subscribe</button>

        </div> -->

		

		{{-- Mindful Mondays newsletter --}}

<div class="bl-mindful-box reveal">

    <div class="bl-mindful-title">Mindful Mondays</div>

    <img src="{{ asset('public/assets/wellmindly/icons/mail.png') }}">

    <p class="bl-mindful-desc">

        Join 15,000+ students receiving weekly reflections on balance, focus, and mental clarity.

    </p>

    <input 

        type="email" 

        class="bl-mindful-input" 

        id="blog-newsletter-email"

        placeholder="Your email address"

    >

    <button class="bl-mindful-btn" id="blog-newsletter-btn">Subscribe</button>

    <p id="blog-newsletter-msg" style="

        font-size: 0.78rem;

        margin-top: 8px;

        min-height: 18px;

        display: none;

        color: #795e84;

    "></p>

</div>



    </aside>

</div>



<script>

(function(){

    const els = document.querySelectorAll('.reveal');

    const io = new IntersectionObserver((entries) => {

        entries.forEach((e, i) => {

            if(e.isIntersecting){

                setTimeout(() => e.target.classList.add('visible'), i * 80);

                io.unobserve(e.target);

            }

        });

    }, { threshold: 0.1 });

    els.forEach(el => io.observe(el));



    // Filter tabs

    document.querySelectorAll('.bl-filter-btn').forEach(btn => {

        btn.addEventListener('click', function(){

            document.querySelectorAll('.bl-filter-btn').forEach(b => b.classList.remove('active'));

            this.classList.add('active');

        });

    });

})();

</script>

<script>

document.querySelectorAll('.blad-pg-btn').forEach(btn => {

    btn.addEventListener('click', () => {

        window.scrollTo({

            top: document.querySelector('.bl-posts-grid').offsetTop - 100,

            behavior: 'smooth'

        });

    });

});

</script>





<script>

document.getElementById('blog-newsletter-btn').addEventListener('click', function () {

    const email = document.getElementById('blog-newsletter-email').value.trim();

    const msgEl = document.getElementById('blog-newsletter-msg');

    const btn   = this;



    if (!email) {

        showMsg('Please enter your email address.', '#e74c3c');

        return;

    }



    btn.disabled     = true;

    btn.textContent  = 'Subscribing...';



    fetch("{{ route('newsletter.subscribe') }}", {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}',

        },

        body: JSON.stringify({ 

            email: email, 

            source: 'blog'   // source track hoga - blog se aaya

        }),

    })

    .then(res => res.json())

    .then(data => {

        if (data.success) {

            showMsg(data.message, '#0e6b5e');

            document.getElementById('blog-newsletter-email').value = '';

        } else {

            showMsg(data.message, '#e74c3c');

        }

    })

    .catch(() => {

        showMsg('Something went wrong. Please try again.', '#e74c3c');

    })

    .finally(() => {

        btn.disabled    = false;

        btn.textContent = 'Subscribe';

    });



    function showMsg(text, color) {

        msgEl.textContent   = text;

        msgEl.style.color   = color;

        msgEl.style.display = 'block';

        setTimeout(() => { msgEl.style.display = 'none'; }, 4000);

    }

});

</script> 



@endsection