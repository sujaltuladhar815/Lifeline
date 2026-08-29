var map, marker;

    document.getElementById("address").addEventListener("click", function() {
      document.getElementById("mapContainer").style.display = "block";

      if (!map) {
        map = L.map('map').setView([27.7172, 85.3240], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        map.on('click', function(e) {
          var lat = e.latlng.lat;
          var lng = e.latlng.lng;

          if (marker) {
            marker.setLatLng(e.latlng);
          } else {
            marker = L.marker(e.latlng).addTo(map);
          }
          document.getElementById("latitude").value = lat;
          document.getElementById("longitude").value = lng;

          document.getElementById("address").value = "Location is selected";
        });
      }
    });