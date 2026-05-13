@extends('ftemplate.layout')
@section('title') Customer Registration - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  @endsection
@section('metadata')
@endsection
<style>
/* ===== Animated Gradient Background ===== */
body {
    margin: 0;
    overflow-x: hidden;
    background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #00f5ff);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    height: 100vh;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ===== Floating Stars ===== */
.stars span {
    position: absolute;
    display: block;
    width: 3px;
    height: 3px;
    background: white;
    animation: floatStars 10s linear infinite;
}

@keyframes floatStars {
    from { transform: translateY(100vh); opacity: 1; }
    to { transform: translateY(-10vh); opacity: 0; }
}

/* ===== Glass Card ===== */
.glass-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 40px rgba(0,255,255,0.3);
    transition: transform 0.3s ease;
}

.glass-card:hover {
    transform: translateY(-8px);
}

/* ===== Neon Button ===== */
.neon-btn {
    background: linear-gradient(45deg, #00f5ff, #6f42c1);
    border: none;
    color: white;
    box-shadow: 0 0 20px #00f5ff;
    transition: 0.3s;
}

.neon-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 40px #00f5ff;
}

/* ===== Wave Effect ===== */
.wave {
    position: absolute;
    bottom: 0;
    width: 200%;
    height: 200px;
    background: rgba(255,255,255,0.05);
    border-radius: 45%;
    animation: waveMove 10s linear infinite;
}

@keyframes waveMove {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}
</style>

@section('main')

<div class="container-fluid position-relative d-flex justify-content-center align-items-center vh-100 text-center text-white overflow-hidden">

    <!-- Floating Stars -->
    <div class="stars">
        <span style="left:10%; animation-duration:8s;"></span>
        <span style="left:20%; animation-duration:12s;"></span>
        <span style="left:35%; animation-duration:6s;"></span>
        <span style="left:50%; animation-duration:15s;"></span>
        <span style="left:65%; animation-duration:9s;"></span>
        <span style="left:80%; animation-duration:7s;"></span>
        <span style="left:90%; animation-duration:11s;"></span>
    </div>

    <!-- 3D Wave -->
    <div class="wave"></div>

    <!-- Content Card -->
    <div class="glass-card p-5 col-md-6">

        <h1 class="fw-bold display-4 mb-4">
            WELCOME!
        </h1>

        <p class="lead mb-4">
            College life can be exciting, stressful, and everything in between.
            This space is here to support your everyday wellbeing — on your terms.
        </p>

        <a href="{{ route('onboarding.consent') }}">
            <button class="btn neon-btn px-5 py-3 rounded-pill">
                Continue →
            </button>
        </a>

    </div>

</div>


<!-- Mouse Parallax Script -->
<script>
document.addEventListener("mousemove", function(e) {
    let x = (window.innerWidth - e.pageX * 2) / 100;
    let y = (window.innerHeight - e.pageY * 2) / 100;
    document.querySelector(".glass-card").style.transform =
        `translate(${x}px, ${y}px)`;
});
</script>



