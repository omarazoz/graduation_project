<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alert Page</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .map {
            height: 600px;
            width: 900px;
            margin-top: 20px;
        }

        .card {
            height: 500px;
            width: 800px;
        }
    </style>
</head>
<body>
    <div class="container" >
        <div id="map" class="map"></div>
    </div>


    <script>
        function initMap() {
            // The location of Uluru
            const position = { lat:{{ $alerts->lat }} , lng: {{ $alerts->long }} };

            // The map, centered at Uluru
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 18,
                center: position,
            });

            // The marker, positioned at Uluru
            const marker = new google.maps.Marker({
                position: position,
                map: map,
            });
        }
    </script>

    <!-- Replace "YOUR_API_KEY" with your actual Google Maps API key -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBz3QChku4CYOXaak5UfnhO48rwzdSbDZw&callback=initMap" async defer></script>
</body>
</html>
