<!DOCTYPE html>
<html lang="en">
<head>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @include('homenew.template.metadata')
	<title>@yield('title', get_website_data('websitetitle', 'text')->data ?? 'Mindly')</title>
    @yield('metadata')
    <script src="{{ asset('public/assets/js/swiper-bundle.min.js') }}"></script> 
		    
    <style>
    .popup {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 15px 20px;
      border-radius: 5px;
      color: #fff;
      font-weight: bold;
      display: none;
      z-index: 99999;
      animation: fadeInOut 3s forwards;
    }
    .success { background: #28a745; }  
    .error   { background: #dc3545; } 

    @keyframes fadeInOut {
      0% { opacity: 0; transform: translateY(-20px); }
      10% { opacity: 1; transform: translateY(0); }
      90% { opacity: 1; }
      100% { opacity: 0; transform: translateY(-20px); }
    }
	
	
	.neon-university {
    color: #ffffff !important;
    padding: 10px 22px;
    border-radius: 14px;
    background: linear-gradient(135deg, #15d5cf, #4f46e5);
    box-shadow:
0 0 8px rgba(56, 189, 248, 0.8),
0 0 18px rgba(14, 165, 233, 0.6);

    font-weight: 600;
    transition: all 0.35s ease;
    position: relative;
}

/* Hover glow */
.neon-university:hover {
    color: #fff !important;
    box-shadow:
  0 0 12px rgba(219, 39, 119, 1),
0 0 30px rgba(190, 24, 93, 1);

    transform: scale(1.08);
    text-decoration: none;
}

	
	.neon-universityd {
    color: #ffffff !important;
    text-align:center;
    border-radius: 14px;
    background: linear-gradient(135deg, #15d5cf, #4f46e5);
    box-shadow:
0 0 8px rgba(56, 189, 248, 0.8),
0 0 18px rgba(14, 165, 233, 0.6);

    font-weight: 600;
    transition: all 0.35s ease;
    position: relative;
}

/* Hover glow */
.neon-universityd:hover {
    color: #fff !important;
    box-shadow:
  0 0 12px rgba(219, 39, 119, 1),
0 0 30px rgba(190, 24, 93, 1);

    transform: scale(1.08);
    text-decoration: none;
}


/* Dropdown Box */
.custom-login-dropdown {
    padding: 10px;
    border-radius: 12px;
    width: 220px;
}



  </style>
  @yield('stylesheet')
</head>
<body>
<div id="popup" class="popup"></div>
    <header>
    	 @include('homenew.template.header')
         @yield('header')
    </header>

    <main>
        @yield('main')
    </main>

    <footer>
    	@include('homenew.template.footer')
        @yield('footer')
    </footer>
	 
	  @include('ftemplate.scriptjs')
	  @yield('jsscript')

    <script>
    @if (session('success'))
         showPopup('success', ' {{ session('success') }}')
    @endif
    @if (session('error'))
         showPopup('error', ' {{ session('error') }}')
    @endif
    function showPopup(type, message) {
        const popup = document.getElementById('popup');
        popup.className = 'popup ' + type;
        popup.innerText = message;
        popup.style.display = 'block';
        setTimeout(() => popup.style.display = 'none', 3000);
    }
   
  </script>
  
<script>

function changeState(countrySelect) {

    if (!countrySelect.value) return;



    var formData = new FormData();

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 

                    || document.querySelector('input[name="_token"]')?.value;

    if(csrfToken) formData.append('_token', csrfToken);



    formData.append('type', 'state');

    formData.append('iso', countrySelect.value);



    fetch("{{ route('getajaxdataregistration') }}", {

        method: 'POST',

        body: formData,

        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }

    })

    .then(res => res.json())

    .then(data => {

        if(data.success && data.data.states){

            let stateSelect = document.getElementById("state");

            stateSelect.innerHTML = '<option value="">-- Select State --</option>';

            data.data.states.forEach(state => {

                let option = document.createElement("option");

                option.value = state.iso2;

                option.textContent = state.name;

                stateSelect.appendChild(option);

            });

            // Clear city dropdown

            document.getElementById("city").innerHTML = '<option value="">-- Select City --</option>';

        }

    })

    .catch(err => console.error(err));

}



function changeCity(stateSelect) {

    if (!stateSelect.value) return;



    var formData = new FormData();

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 

                    || document.querySelector('input[name="_token"]')?.value;

    if(csrfToken) formData.append('_token', csrfToken);



    formData.append('type', 'city');

    formData.append('iso', stateSelect.value);



    fetch("{{ route('getajaxdataregistration') }}", {

        method: 'POST',

        body: formData,

        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }

    })

    .then(res => res.json())

    .then(data => {

        if(data.success && data.data.cities){

            let citySelect = document.getElementById("city");

            citySelect.innerHTML = '<option value="">-- Select City --</option>';

            data.data.cities.forEach(city => {

                let option = document.createElement("option");

                option.value = city.name;

                option.textContent = city.name;

                citySelect.appendChild(option);

            });

        }

    })

    .catch(err => console.error(err));

}
function refreshCSRF() {
 
    fetch('/refresh-csrf')
    .then(res => res.json())
    .then(data => {
        document.querySelector('input[name="_token"]').value = data.csrf;
        document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.csrf);
        $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': data.csrf
            }
        });
    });
}
</script>

</body>
</html>
