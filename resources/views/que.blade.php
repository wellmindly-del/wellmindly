@extends('template.layout')
    <!-- Hero Section -->

 @section('metadata')
<style>
    /* Base styles (desktop-first, adapt downwards) */
    .nav-link {
        color: white !important;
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
@endsection

@section('main')

    <section class="space-section"></section>

    <section class="que-section">
        <div class="container">
            <div class="question-container">
                <div class="question-header">
                    <h2>Help us match you to the right therapist</h2>
                    <p>It's important to have a therapist who you can establish a personal connection with. The
                        following questions are designed to match you to a licensed therapist based on your therapy
                        needs and personal preferences.</p>
                </div>

                <div class="question-box">
                    <div class="navigation-arrows">
                        <button class="nav-arrow left" onclick="previousQuestion()">
                            <img src="assets/img/left-arrow.png" alt="Left Arrow" height="55">
                        </button>
                        <button class="nav-arrow right" onclick="nextQuestion()">
                            <img src="assets/img/right-arrow.png" alt="Right Arrow" height="55">
                        </button>
                    </div>

                    <h3 class="question-title">What is your gender identity?</h3>

                    <div class="option-buttons">
                        <button class="option-btn" onclick="selectOption('woman')">Woman</button>
                        <button class="option-btn" onclick="selectOption('man')">Man</button>
                        <button class="option-btn" onclick="selectOption('others')">Others</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection