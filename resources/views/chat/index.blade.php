@extends('ftemplate.layout')
@section('main')
@section('stylesheet')
<link href="{{ asset('public/assets/css/chat.css') }}" rel="stylesheet">
@endsection


<section class="space-section"></section>
<section class="therapy-messege-section">
<main class="page">   
    <!-- Progress bar -->
    <div class="progress" id="progressbar">
      <div class="step active"></div>
      <div class="step"></div>
      <div class="step"></div>
      <div class="step"></div>
      <div class="step"></div>
      <div class="step"></div>
      <div class="step"></div>
    </div>

    <!-- Heading + Description -->
    <h1>Help us match you to the <span>right therapist</span></h1>
    <p class="subtitle">
      It’s important to have a therapist who you can establish a personal connection with.
      The following questions are designed to help match you to a licensed therapist based
      on your needs and personal preferences.
    </p>

    <div id="main-question">
        @include('chat.card')
    </div>
  </main>
</section>

<section class="reviews-section">
    <div class="wrapper">

      <!-- Slider -->
      <div class="review-slider">
        <button class="arrow arrow-left" aria-label="Previous slide">‹</button>

        <div class="viewport">
          <div class="track"><!-- slides injected by JS --></div>
        </div>

        <button class="arrow arrow-right" aria-label="Next slide">›</button>
      </div>

      <!-- dots -->
      <div class="dots" role="tablist" aria-label="Review slides"></div>

      <!-- footer note -->
      <p class="footer-note">
        If you are in a crisis or any other person may be in danger - don't use this site.
        <a href="#">These resources</a> can provide you with immediate help.
      </p>
    </div>
  </section>

  <script src="{{ asset('public/assets/js/chat.js') }}"></script>
<script>
function nextdata(id,value,name='') {

   var valuedata =  getValueByName(name); 
  
   var url = '{{url('chatnext')}}/'+id+'?value='+value;
   if(name){
       setCookie(name,valuedata);
    }

    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('main-question').innerHTML = data;
        var element = document.getElementById('progressbar'); // your target ID
        var topPos = element.offsetTop; // distance from top of page

        window.scrollTo({
            top: topPos,
            behavior: 'smooth'
        });
       
    })
    .catch(err => console.error('Error fetching table:', err));
}

function getValueByName(name) {
  var elements = document.getElementsByName(name);

  if (!elements || elements.length === 0) return null; // no element found

  // Collect values
  let values = [];
  elements.forEach(el => {
    // handle input types correctly
    if (el.type === "checkbox" || el.type === "radio") {
      if (el.checked) values.push(el.value);
    } else {
      values.push(el.value);
    }
  });

  // If only one value, return as string; else as JSON string
  if (values.length === 1) {
    return values[0];
  } else {
    return JSON.stringify(values);
  }
}

function prevdata(id) {
   var url = '{{url('chatprev')}}/'+id;
    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('main-question').innerHTML = data;
        var element = document.getElementById('progressbar'); // your target ID
        var topPos = element.offsetTop; // distance from top of page

        window.scrollTo({
            top: topPos,
            behavior: 'smooth'
        });
    })
    .catch(err => console.error('Error fetching table:', err));
}

</script>
@endsection 