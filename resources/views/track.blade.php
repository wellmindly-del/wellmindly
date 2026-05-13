<!DOCTYPE html>
<html>
<head>
  <title>Live Tracker</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_KEY"></script>
</head>
<body>

<h2 style="text-align:center;">Live Location Tracker</h2>

<div id="map" style="height:500px;"></div>

<script>
let map;

function initMap(lat, lng) {
    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: { lat: lat, lng: lng }
    });

    new google.maps.Marker({
        position: { lat: lat, lng: lng },
        map: map
    });
}

// 📍 Get user location
navigator.geolocation.watchPosition(function(position) {

    let lat = position.coords.latitude;
    let lng = position.coords.longitude;

    initMap(lat, lng);

    // 🔄 send to backend
    fetch('/store-location', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ lat: lat, lng: lng })
    });

});
</script>

</body>
</html>