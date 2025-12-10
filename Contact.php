<div class="col-md-6">
    <!-- Google Map - Tripureshwor -->
    <div id="gmap_canvas" style="height:500px;width:100%;"></div>

    <script>
        function initMap() {
            var tripureshwor = {lat: 27.7037, lng: 85.3208}; // Coordinates for Tripureshwor
            var map = new google.maps.Map(document.getElementById('gmap_canvas'), {
                zoom: 16,
                center: tripureshwor
            });

            var marker = new google.maps.Marker({
                position: tripureshwor,
                map: map,
                title: "Tripureshwor, Kathmandu"
            });

            var infowindow = new google.maps.InfoWindow({
                content: "<b>Tripureshwor, Kathmandu</b><br/>Tripureshwor 11, Kathmandu, Nepal"
            });

            marker.addListener('click', function() {
                infowindow.open(map, marker);
            });

            // Open info window by default
            infowindow.open(map, marker);
        }
    </script>

    <!-- Load Google Maps API with callback -->
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
    </script>
</div>
