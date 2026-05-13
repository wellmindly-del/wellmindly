
@extends('template.layout')

@section('title') FAQ - Mindly  @endsection
@section('metadata')
<style>
    /* Base styles (desktop-first, adapt downwards) */
    .nav-link {
        color: white;
    }

    .navbar.scrolled {
        background-color: #03222D !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    }

    @media (max-width: 480px) {
        .navbar-collapse {
            background: #063446;
            padding-bottom: 20px;
        }
    }
</style>

@enssection
@endsection
@section('main')

    <section class="space-section"></section>

    <!-- Hero Section -->
<section class="faq-hero-section">
  <div class="container">
    <h2 class="faq-title">Frequently asked questions</h2>
    <div class="faq-underline"></div>

    <div class="faq">
      <div class="faq-item">
        <button class="faq-question">
          Lorem Ipsum Dolar Sit?
          <span class="faq-icon">&#9662;</span>
        </button>
        <div class="faq-answer">
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla facilisi.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Lorem Ipsum Dolar Sit?
          <span class="faq-icon">&#9662;</span>
        </button>
        <div class="faq-answer">
          <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Lorem Ipsum Dolar Sit?
          <span class="faq-icon">&#9662;</span>
        </button>
        <div class="faq-answer">
          <p>Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit.</p>
        </div>
      </div>

      <!-- Add more items as needed -->
    </div>
  </div>
</section>



@endsection