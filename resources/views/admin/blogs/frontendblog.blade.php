@if($viewType === 'listing')

<!-- HERO -->
<section class="py-5 text-center text-white" style="background: linear-gradient(90deg, #6366F1, #8B5CF6);">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Our Blog</h1>
        <p class="lead">Insights, Stories & Latest Updates</p>
    </div>
</section>

<!-- BLOG LIST -->
<section class="py-5">
    <div class="container">

        @if($blogs->count())
        <div class="row g-4">
            @foreach($blogs as $blog)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    @if($blog->display_image)
                    <img src="{{ asset($blog->display_image) }}" class="card-img-top" alt="Blog Image" style="height: 250px; object-fit: cover;">
                    @else
                    <img src="https://via.placeholder.com/400x250" class="card-img-top" alt="Placeholder Image">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ route('blog.show',$blog->id) }}" class="text-decoration-none text-dark">
                                {{ Str::limit($blog->page_title,60) }}
                            </a>
                        </h5>
                        <p class="card-text text-muted flex-grow-1">
                            {{ Str::limit($blog->page_headline,100) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <small class="text-muted">
                                <i class="far fa-calendar me-1"></i>{{ $blog->created_at->format('M d, Y') }}
                            </small>
                 
							<a href="{{ route('blog.show', ['id' => $blog->id, 'slug' => Str::slug($blog->page_headline)]) }}">
    {{ $blog->page_headline }}
</a>

                        </div>
                    </div>
                </div>
            </div>  
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $blogs->links() }}
        </div>

        @else
        <div class="text-center py-5">
            <i class="fas fa-blog display-1 text-secondary mb-3"></i>
            <h3>No Blogs Found</h3>
            <p class="text-muted">Check back soon for new content!</p>
        </div>
        @endif

    </div>
</section>

@else

<!-- SINGLE BLOG -->
<section class="py-5 text-center text-white" style="background: linear-gradient(90deg, #6366F1, #8B5CF6);">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">{{ $blog->page_headline }}</h1>
        <p class="lead">{{ $blog->page_title }}</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <a href="{{ route('blogs') }}" class="btn btn-primary mb-4">
            <i class="fas fa-arrow-left me-2"></i> Back to Blogs
        </a>

        <div class="card shadow-sm border-0">
            @if($blog->display_image)
            <img src="{{ asset($blog->display_image) }}" class="card-img-top" style="height: 400px; object-fit: cover;" alt="Blog Image">
            @endif

            <div class="card-body">
                <div class="mb-3 text-muted small d-flex flex-wrap gap-3">
                    <span><i class="fas fa-calendar-alt me-1"></i>{{ $blog->created_at->format('F d, Y') }}</span>
                    <span><i class="fas fa-clock me-1"></i>{{ $blog->created_at->diffForHumans() }}</span>
                    <span><i class="fas fa-eye me-1"></i>{{ rand(100,1000) }} Views</span>
                </div>

                <div>
                    {!! $blog->content !!}
                </div>

                <div class="mt-4 border-top pt-3">
                    <h5 class="fw-semibold mb-3">Share this post:</h5>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-primary btn-sm"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-info btn-sm text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-primary btn-sm"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-success btn-sm"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endif
