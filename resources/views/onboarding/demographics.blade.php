@extends('ftemplate.layout')
@section('title') Customer Registration - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  @endsection
@section('metadata')
@endsection
<style>
/* Animated Gradient Background */
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(-45deg, #141e30, #243b55, #0f2027, #00c6ff);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    overflow-x: hidden;
    color: white;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Floating Particles */
.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: white;
    border-radius: 50%;
    opacity: 0.6;
    animation: floatUp 10s linear infinite;
}

@keyframes floatUp {
    from { transform: translateY(100vh); opacity: 1; }
    to { transform: translateY(-10vh); opacity: 0; }
}

/* Glass Card */
.glass-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 50px rgba(0,255,255,0.25);
    transition: transform 0.3s ease;
    max-height: 90vh; /* scrollable card */
    overflow-y: auto;
    padding-bottom: 2rem;
}

/* Neon Buttons */
.neon-btn {
    background: linear-gradient(45deg, #00f5ff, #6f42c1);
    border: none;
    color: white;
    box-shadow: 0 0 20px #00f5ff;
    transition: 0.3s;
}

.neon-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 40px #00f5ff;
}

/* Form Labels */
.form-label {
    color: #e0e0e0;
    font-weight: 600;
}

/* Input/Select/Textarea */
.form-control {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}
.form-control::placeholder {
    color: #ccc;
}

/* Hide scrollbar but still scrollable */
.glass-card::-webkit-scrollbar {
    width: 6px;
}
.glass-card::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.3);
    border-radius: 3px;
}
</style>

@section('main')
Ahhh samajh gaya bhai 😅
Issue ye hai ki form ka card full height me start ho raha hai (pt-5 vh-100) aur scroll properly handle nahi ho raha, isliye footer ke upar overlap kar raha hai.
Solution: card ko vertically center karenge lekin scrollable banayenge, aur vh-100 sirf background container ke liye rakhenge.

Main tumhare code ko refined, scroll-friendly, cinematic version bana deta hoon:

💎 Refined Demographics Form – Bootstrap + Neon + Scrollable
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Animated Gradient Background */
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(-45deg, #141e30, #243b55, #0f2027, #00c6ff);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    overflow-x: hidden;
    color: white;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Floating Particles */
.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: white;
    border-radius: 50%;
    opacity: 0.6;
    animation: floatUp 10s linear infinite;
}

@keyframes floatUp {
    from { transform: translateY(100vh); opacity: 1; }
    to { transform: translateY(-10vh); opacity: 0; }
}

/* Glass Card */
.glass-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 50px rgba(0,255,255,0.25);
    transition: transform 0.3s ease;
    max-height: 90vh; /* scrollable card */
    overflow-y: auto;
    padding-bottom: 2rem;
}

/* Neon Buttons */
.neon-btn {
    background: linear-gradient(45deg, #00f5ff, #6f42c1);
    border: none;
    color: white;
    box-shadow: 0 0 20px #00f5ff;
    transition: 0.3s;
}

.neon-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 40px #00f5ff;
}

/* Form Labels */
.form-label {
    color: #e0e0e0;
    font-weight: 600;
}

/* Input/Select/Textarea */
.form-control {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
}
.form-control::placeholder {
    color: #ccc;
}

/* Hide scrollbar but still scrollable */
.glass-card::-webkit-scrollbar {
    width: 6px;
}
.glass-card::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.3);
    border-radius: 3px;
}
</style>

<div class="container-fluid position-relative d-flex justify-content-center align-items-start py-5" style="min-height:100vh;">

    <!-- Floating Particles -->
    <div class="particle" style="left:10%; animation-duration:8s;"></div>
    <div class="particle" style="left:25%; animation-duration:10s;"></div>
    <div class="particle" style="left:40%; animation-duration:12s;"></div>
    <div class="particle" style="left:60%; animation-duration:9s;"></div>
    <div class="particle" style="left:80%; animation-duration:14s;"></div>

    <!-- Glass Card Form -->
    <div class="glass-card col-md-8 p-5">

        <h2 class="fw-bold display-5 mb-3 text-center">
            Tell us about yourself
        </h2>

        <p class="text-center mb-4 lead">
            This helps us personalize your wellbeing support. All data is private.
        </p>

        <form method="POST" action="{{ route('onboarding.demographics.save') }}">
            @csrf

            <div class="row g-3">
                <!-- Form fields as before -->
                <div class="col-md-6">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Student Status</label>
                    <select name="student_status" class="form-control">
                        <option value="">Select</option>
                        <option value="local">Local</option>
                        <option value="international">International</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Education Level</label>
                    <select name="education_level" class="form-control">
                        <option value="">Select</option>
                        <option value="UG">UG</option>
                        <option value="PG">PG</option>
                        <option value="Doctoral">Doctoral</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Year of Study</label>
                    <input type="text" name="year_of_study" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Field of Study</label>
                    <input type="text" name="field_of_study" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Living Arrangement</label>
                    <select name="living_arrangement" class="form-control">
                        <option value="">Select</option>
                        <option value="family">With Family</option>
                        <option value="hostel">Hostel</option>
                        <option value="shared">Shared Housing</option>
                        <option value="alone">Alone</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Language Preference</label>
                    <select name="language_preference" class="form-control">
                        <option value="">Select</option>
                        <option value="english">English</option>
                        <option value="arabic">Arabic</option>
                        <option value="bilingual">Bilingual</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Physical History (Optional)</label>
                    <textarea name="physical_history" class="form-control"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Mental History (Optional)</label>
                    <textarea name="mental_history" class="form-control"></textarea>
                </div>
				
				<!-- Emergency Contact Section -->
<div class="col-12 mt-4">
    <h4 class="fw-bold text-center mb-3">Emergency Contact</h4>
</div>

<div class="col-md-4">
    <label class="form-label">Name of Significant Other</label>
    <input type="text" name="emergency_contact_name" class="form-control">
</div>

<div class="col-md-4">
    <label class="form-label">Location</label>
    <input type="text" name="emergency_contact_location" class="form-control">
</div>

<div class="col-md-4">
    <label class="form-label">Phone Number</label>
    <input type="text" name="emergency_contact_number" class="form-control">
</div>



            </div>

            <button type="submit" class="btn neon-btn w-100 mt-4 py-3 rounded-pill">
                Save & Continue
            </button>
        </form>
    </div>
</div>

<!-- Mouse Parallax Effect -->
<script>
document.addEventListener("mousemove", function(e) {
    let x = (window.innerWidth - e.pageX * 2) / 100;
    let y = (window.innerHeight - e.pageY * 2) / 100;
    document.querySelector(".glass-card").style.transform = `translate(${x}px, ${y}px)`;
});
</script>