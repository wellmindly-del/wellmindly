@extends('homenew.template.layout')
@if($viewType === 'listing')
    @section('title', 'Blogs - Mindly')
@else
    @section('title', $blog->page_headline . ' - Mindly')
@endif
@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --blue: #2563eb;
        --blue-dark: #1d4ed8;
        --indigo: #4f46e5;
        --light-bg: #f0f4ff;
        --card-bg: #ffffff;
        --text-dark: #0f172a;
        --text-mid: #334155;
        --text-light: #64748b;
        --border: #e2e8f0;
        --shadow: 0 4px 24px rgba(15,23,42,0.08);
        --shadow-hover: 0 16px 48px rgba(37,99,235,0.18);
        --grad: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); 
    }

    * { box-sizing: border-box; }



    /* ─── HERO ─── */
    .blog-hero {
       /* background: var(--grad); */
        background: #00696d;
        padding: 120px 0 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .blog-hero::after {
        content: '';
        position: absolute;
        bottom: -1px; left: 0; right: 0;
        height: 60px;
        background: var(--light-bg);
        clip-path: ellipse(55% 100% at 50% 100%);
    }
    .hero-content { position: relative; z-index: 2; color: white; }
    .hero-content h1 {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(2.2rem, 5vw, 3.6rem);
        font-weight: 400;
        margin: 0 0 16px;
        line-height: 1.15;
    }
    .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.88;
        max-width: 520px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* ─── LISTING SECTION ─── */
    .blog-listing-section {
        background: var(--light-bg);
        padding: 64px 0 80px;
    }

    .section-title {
        font-family: 'DM Serif Display', serif;
        font-size: 2rem;
        font-weight: 400;
        color: var(--text-dark);
        text-align: center;
        margin: 0 0 48px;
    }

    /* ─── GRID — FIXED 3 COLUMNS ─── */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        align-items: start;         /* cards stay top-aligned, no stretching */
    }

    @media (max-width: 1024px) {
        .blog-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .blog-grid { grid-template-columns: 1fr; gap: 20px; }
    }

    /* ─── ANCHOR WRAPPER ─── */
    .blog-grid > a {
        display: block;             /* fills grid cell exactly */
        text-decoration: none;
        color: inherit;
        height: 100%;
    }

    /* ─── CARD ─── */
    .blog-card {
        background: var(--card-bg);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .blog-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-hover);
        border-color: var(--blue);
    }

    /* ─── IMAGE ─── */
    .blog-card-image {
        height: 210px;
        overflow: hidden;
        background: var(--grad);
        flex-shrink: 0;
    }
    .blog-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .blog-card:hover .blog-card-image img { transform: scale(1.04); }
    .blog-card-image .no-img {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.4rem;
        color: rgba(255,255,255,0.7);
    }

    /* ─── CONTENT ─── */
    .blog-card-content {
        padding: 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .blog-card-title {
        font-family: 'DM Serif Display', serif;
        font-size: 1.15rem;
        font-weight: 400;
        color: var(--text-dark);
        line-height: 1.4;
        margin: 0;
    }
    .blog-card-excerpt {
        font-size: 0.9rem;
        color: var(--text-light);
        line-height: 1.6;
        margin: 0;
        flex: 1;
    }

    /* ─── META ROW ─── */
    .blog-card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 16px;
        border-top: 1px solid var(--border);
        margin-top: auto;
        gap: 12px;
    }
    .blog-date {
        font-size: 0.82rem;
        color: var(--text-light);
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .read-more-btn {
        background: var(--grad);
        color: white;
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .read-more-btn:hover { opacity: 0.88; transform: translateY(-1px); color: white; }

    /* ─── NO BLOGS ─── */
    .no-blogs {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: var(--shadow);
    }
    .no-blogs-icon { font-size: 3.5rem; color: var(--blue); opacity: 0.4; margin-bottom: 16px; }
    .no-blogs h3 { font-family: 'DM Serif Display', serif; font-size: 1.8rem; font-weight: 400; color: var(--text-dark); margin-bottom: 12px; }
    .no-blogs p { color: var(--text-light); max-width: 460px; margin: 0 auto; line-height: 1.6; }

    /* ─── PAGINATION ─── */
    .blog-pagination { display: flex; justify-content: center; margin-top: 48px; }
    .blog-pagination .pagination-nav { width: 100%; }
    .blog-pagination nav { display: flex; flex-direction: column; align-items: center; gap: 20px; }
    .blog-pagination nav > div { display: flex !important; align-items: center; justify-content: center; flex-wrap: wrap; gap: 10px; }
    .blog-pagination .sm\:hidden { display: none !important; }
    .blog-pagination .hidden.sm\:flex-1 { display: flex !important; flex-direction: column; align-items: center; gap: 20px; width: 100%; }
    .blog-pagination p.text-sm { color: var(--text-light) !important; font-size: 0.9rem !important; text-align: center; }
    .blog-pagination p.text-sm span { color: var(--text-dark) !important; font-weight: 600 !important; }
    .blog-pagination .inline-flex,
    .blog-pagination span.relative.z-0 { display: flex !important; gap: 6px !important; box-shadow: none !important; flex-wrap: wrap; justify-content: center; }
    .blog-pagination .inline-flex > a,
    .blog-pagination .inline-flex > span,
    .blog-pagination span.relative.z-0 > a,
    .blog-pagination span.relative.z-0 > span > span,
    .blog-pagination span.relative.z-0 > span[aria-current="page"] > span {
        display: flex !important; align-items: center !important; justify-content: center !important;
        min-width: 42px !important; height: 42px !important; margin: 0 !important;
        background: white !important; border: 1.5px solid var(--border) !important;
        border-radius: 10px !important; color: var(--text-dark) !important;
        text-decoration: none !important; font-weight: 600 !important; font-size: 0.9rem !important;
        transition: all 0.2s ease !important; cursor: pointer;
    }
    .blog-pagination span.relative.z-0 > a:hover,
    .blog-pagination .inline-flex > a:hover { border-color: var(--blue) !important; color: var(--blue) !important; }
    .blog-pagination span[aria-current="page"] > span { background: var(--blue) !important; color: white !important; border-color: var(--blue) !important; }
    .blog-pagination span[aria-disabled="true"] > span,
    .blog-pagination .cursor-default { background: #f8fafc !important; color: #cbd5e1 !important; border-color: var(--border) !important; cursor: not-allowed !important; pointer-events: none; }
    .blog-pagination .rounded-l-md, .blog-pagination .rounded-r-md { border-radius: 10px !important; }
    .blog-pagination svg { width: 18px !important; height: 18px !important; }
    .blog-pagination .-ml-px { margin-left: 0 !important; }

    @media (max-width: 640px) {
        .blog-pagination .sm\:hidden { display: flex !important; gap: 12px; }
        .blog-pagination .hidden.sm\:flex-1 { display: none !important; }
        .blog-pagination .sm\:hidden > a,
        .blog-pagination .sm\:hidden > span {
            display: flex !important; align-items: center !important; justify-content: center !important;
            padding: 10px 18px !important; background: white !important;
            border: 1.5px solid var(--border) !important; border-radius: 10px !important;
            color: var(--text-dark) !important; font-weight: 600 !important; font-size: 0.88rem !important;
            transition: all 0.2s ease !important; margin: 0 !important;
        }
        .blog-pagination .sm\:hidden > a:hover { border-color: var(--blue) !important; color: var(--blue) !important; }
        .blog-pagination .sm\:hidden > span { background: #f8fafc !important; color: #cbd5e1 !important; cursor: not-allowed !important; }
    }

    /* ─── SINGLE POST ─── */
    .single-blog-section { padding: 72px 0; background: linear-gradient(135deg, #e0f7f7 0%, #f4fbfb 45%, #ede8f7 100%); }
    .single-blog-container { max-width: 860px; margin: 0 auto; padding: 0 20px; }
    .back-btn {
        display: inline-flex; align-items: center; gap: 8px;
        background: #caabd5; color: white;
        padding: 10px 24px; border-radius: 20px;
        text-decoration: none; font-weight: 600; font-size: 0.9rem;
        margin-bottom: 36px; transition: opacity 0.2s, transform 0.2s;
    }
    .back-btn:hover { opacity: 0.88; transform: translateY(-1px); color: white; }
    .single-blog-header { text-align: center; margin-bottom: 44px; }
    .single-blog-title {
        font-family: 'DM Serif Display', serif;
        font-size: clamp(1.9rem, 4vw, 2.8rem);
        font-weight: 400; color: var(--text-dark);
        line-height: 1.25; margin-bottom: 16px;
    }
    .single-blog-subtitle { font-size: 1.15rem; color: var(--text-light); line-height: 1.6; max-width: 640px; margin: 0 auto; }
    .single-blog-meta { display: flex; gap: 24px; justify-content: center; margin: 24px 0; flex-wrap: wrap; }
    .meta-item { display: flex; align-items: center; gap: 7px; color: var(--text-light); font-size: 0.9rem; }
    .meta-item i { color: var(--blue); }
    .single-blog-image { border-radius: 16px; overflow: hidden; margin-bottom: 40px; box-shadow: var(--shadow); }
    .single-blog-image img { width: 100%; height: auto; display: block; }
    .single-blog-content { font-size: 1.05rem; line-height: 1.85; color: var(--text-mid); margin-bottom: 48px; }
    .single-blog-content h2 { font-family: 'DM Serif Display', serif; font-size: 1.9rem; font-weight: 400; margin: 40px 0 18px; color: var(--text-dark); }
    .single-blog-content h3 { font-family: 'DM Serif Display', serif; font-size: 1.4rem; font-weight: 400; margin: 30px 0 14px; color: var(--text-dark); }
    .single-blog-content p { margin-bottom: 20px; }
    .single-blog-content ul, .single-blog-content ol { margin-bottom: 20px; padding-left: 22px; }
    .single-blog-content li { margin-bottom: 8px; }
    .share-section { background: var(--light-bg); border-radius: 16px; padding: 28px; text-align: center; }
    .share-title { font-size: 1.1rem; font-weight: 600; color: var(--text-dark); margin-bottom: 18px; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .share-buttons { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
    .share-btn {
        width: 46px; height: 46px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.1rem; border: none; cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .share-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.18); }
    .share-btn.facebook { background: #1877f2; }
    .share-btn.twitter { background: #1da1f2; }
    .share-btn.linkedin { background: #0077b5; }
    .share-btn.whatsapp { background: #25d366; }

    /* ─── ANIMATION ─── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .blog-grid > a {
        animation: fadeUp 0.5s ease both;
    }
	
	.share-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 10px 16px;
    border-radius: 8px;
    border: none;

    cursor: pointer;
    transition: all 0.3s ease;
}

/* Twitter / X button */
.share-btn.twitter {
    background-color: #000; /* X ka black */
    color: #fff;
}

/* SVG icon */
.share-btn.twitter svg {
    width: 18px;
    height: 18px;
    fill: #fff;
}

/* Hover effect */
.share-btn.twitter:hover {
    background-color: #222;
    transform: translateY(-2px);
}

/* Optional: click effect */
.share-btn.twitter:active {
    transform: scale(0.96);
}

/* Premium CTA Section */
.blog-cta {
  margin-top: 25px;
  padding: 15px 25px;
  border-radius: 24px;
  text-align: center;
  background: linear-gradient(
    135deg,
    rgba(255, 240, 246, 0.9),
    rgba(245, 247, 255, 0.95)
  );
  border: 1px solid rgba(255, 255, 255, 0.6);
  backdrop-filter: blur(14px);
  box-shadow:
    0 10px 30px rgba(255, 105, 180, 0.12),
    0 4px 12px rgba(124, 58, 237, 0.08);
  position: relative;
  overflow: hidden;
}

/* Soft animated blush glow */
.blog-cta::before {
  content: "";
  position: absolute;
  width: 280px;
  height: 280px;
  background: radial-gradient(
    circle,
    rgba(255, 182, 193, 0.35),
    transparent 70%
  );
  top: -120px;
  left: -80px;
  animation: blushMove 6s ease-in-out infinite alternate;
}

.blog-cta::after {
  content: "";
  position: absolute;
  width: 220px;
  height: 220px;
  background: radial-gradient(
    circle,
    rgba(186, 104, 200, 0.18),
    transparent 70%
  );
  bottom: -100px;
  right: -70px;
  animation: blushMove2 7s ease-in-out infinite alternate;
}

@keyframes blushMove {
  from {
    transform: translateY(0px) translateX(0px);
  }
  to {
    transform: translateY(20px) translateX(15px);
  }
}

@keyframes blushMove2 {
  from {
    transform: translateY(0px) translateX(0px);
  }
  to {
    transform: translateY(-15px) translateX(-10px);
  }
}

.cta-text {
  font-size: 1.15rem;
  color: #4b4453;
  margin-bottom: 22px;
  font-weight: 600;
  position: relative;
  z-index: 2;
  line-height: 1.6;
}

/* Premium Button */
.cta-button {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 16px 34px;
  border-radius: 999px;
  background: linear-gradient(
    135deg,
    #ff4f9a,
    #7c3aed
  );
  color: white;
  font-size: 1rem;
  font-weight: 700;
  text-decoration: none;
  letter-spacing: 0.3px;
  overflow: hidden;
  transition: all 0.35s ease;
  box-shadow:
    0 10px 25px rgba(255, 79, 154, 0.28),
    0 4px 12px rgba(124, 58, 237, 0.2);
  z-index: 2;
}

/* Gloss effect */
.cta-button::before {
  content: "";
  position: absolute;
  top: 0;
  left: -120%;
  width: 60%;
  height: 100%;
  background: rgba(255,255,255,0.35);
  transform: skewX(-25deg);
  transition: 0.6s;
}

.cta-button:hover::before {
  left: 130%;
}

.cta-button:hover {
  transform: translateY(-4px) scale(1.03);
  box-shadow:
    0 16px 40px rgba(255, 79, 154, 0.35),
    0 8px 18px rgba(124, 58, 237, 0.28);
}

.cta-button:active {
  transform: scale(0.98);
}

/* Pulse glow */
.cta-glow {
  position: absolute;
  inset: 0;
  border-radius: inherit;
  box-shadow: 0 0 30px rgba(255,255,255,0.4);
  opacity: 0;
  transition: opacity 0.4s ease;
}

.cta-button:hover .cta-glow {
  opacity: 1;
}
</style>
@endsection

@section('content')

@if($viewType === 'listing')
<!-- Blog Listing Page -->
<section class="blog-hero">
    <div class="container">
        <div class="hero-content">
            <h1>Mindly Insights & Stories</h1>
            <p class="hero-subtitle">Discover articles, research, and stories about mental wellness, therapy insights, and mindfulness practices.</p>
        </div>
    </div>
</section>

<section class="blog-listing-section">
    <div class="container">
        <h2 class="section-title">Latest Blog Posts</h2>

        @if($blogs->count())
        <div class="blog-grid">
            @foreach($blogs as $index => $blog)
            <a href="{{ route('blog.show', $blog->id) }}" style="animation-delay: {{ $index * 0.07 }}s">
                <article class="blog-card">
                    <div class="blog-card-image">
                        @if($blog->display_image)
                            <img src="{{ asset('public/'.$blog->display_image) }}" alt="{{ $blog->page_title }}">
                        @else
                            <div class="no-img"><i class="fas fa-newspaper"></i></div>
                        @endif
                    </div>
                    <div class="blog-card-content">
                        <h3 class="blog-card-title">{{ Str::limit($blog->page_title, 65) }}</h3>
                        <p class="blog-card-excerpt">{{ Str::limit($blog->page_headline, 110) }}</p>
                        <div class="blog-card-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i>
                                {{ $blog->created_at->format('M d, Y') }}
                            </div>
                            <span class="read-more-btn">
                                Read More <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </article>
            </a>
            @endforeach
        </div>

        <div class="blog-pagination">
            <div class="pagination-nav">
                {{ $blogs->links() }}
            </div>
        </div>

        @else
        <div class="no-blogs">
            <div class="no-blogs-icon"><i class="fas fa-newspaper"></i></div>
            <h3>No Blog Posts Yet</h3>
            <p>We're working on creating valuable content about mental wellness. Check back soon for insightful articles and stories.</p>
        </div>
        @endif
    </div>
</section>

@else
<!-- Single Blog Post Page -->
<section class="blog-hero">
    <div class="container">
        <div class="hero-content">
            <h1>{{ $blog->page_headline }}</h1>
            <p class="hero-subtitle">{{ $blog->page_title }}</p>
        </div>
    </div>
</section>

<section class="single-blog-section">
    <div class="container single-blog-container">
        <a href="{{ route('blogs') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Blogs
        </a>

        <div class="single-blog-header">
            <h1 class="single-blog-title">{{ $blog->page_headline }}</h1>
            <p class="single-blog-subtitle">{{ $blog->page_title }}</p>
            <div class="single-blog-meta">
                <div class="meta-item">
                    <i class="far fa-calendar"></i>
                    {{ $blog->created_at->format('F d, Y') }}
                </div>
                <div class="meta-item">
                    <i class="far fa-clock"></i>
                    {{ $blog->created_at->diffForHumans() }}
                </div>
                <div class="meta-item">
                    <i class="far fa-eye"></i>
                    {{ rand(100, 1000) }} Views
                </div>
            </div>
        </div>

        @if($blog->display_image)
        <div class="single-blog-image">
            <img src="{{ asset('public/'.$blog->display_image) }}" alt="{{ $blog->page_headline }}">
        </div>
        @endif

                    <!-- CTA Section -->
            <div class="blog-cta">
            <p class="cta-text">Feeling this right now? Start a 2-minute check-in.</p>
            
            <a href="{{ route('participation.consent') }}" class="cta-button">
                Start Your Check-In
                <span class="cta-glow"></span>
            </a>
            </div>

        <div class="single-blog-content">
            {!! $blog->content !!}
        </div>


                    <!-- CTA Section -->
            <div class="blog-cta">
            <p class="cta-text">Feeling this right now? Start a 2-minute check-in.</p>
            
            <a href="{{ route('participation.consent') }}" class="cta-button">
                Start Your Check-In
                <span class="cta-glow"></span>
            </a>
            </div>

        <div class="share-section">
            <h4 class="share-title"><i class="fas fa-share-alt"></i> Share This Post</h4>
            <div class="share-buttons">
                <button class="share-btn facebook" id="fbShareBtn"><i class="fab fa-facebook-f"></i></button>
                <button class="share-btn twitter"  id="twShareBtn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M453.2 112L523.8 112L369.6 288.2L551 528L409 528L297.7 382.6L170.5 528L99.8 528L264.7 339.5L90.8 112L236.4 112L336.9 244.9L453.2 112zM428.4 485.8L467.5 485.8L215.1 152L173.1 152L428.4 485.8z"/></svg></button>
                <button class="share-btn linkedin"  id="lnShareBtn"><i class="fab fa-linkedin-in"></i></button>
                <button class="share-btn whatsapp"  id="waShareBtn"><i class="fab fa-whatsapp"></i></button>
            </div>
        </div>
    </div>
</section>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const url   = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.querySelector('.single-blog-title')?.textContent || '');
    document.getElementById('fbShareBtn')?.addEventListener('click', () => window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank'));
    document.getElementById('twShareBtn')?.addEventListener('click', () => window.open(`https://twitter.com/intent/tweet?text=${title}&url=${url}`, '_blank'));
    document.getElementById('lnShareBtn')?.addEventListener('click', () => window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank'));
    document.getElementById('waShareBtn')?.addEventListener('click', () => window.open(`https://wa.me/?text=${title}%20${url}`, '_blank'));
});
</script>
@endsection