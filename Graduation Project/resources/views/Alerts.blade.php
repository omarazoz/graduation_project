<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Alert Page</title>
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    .map {
      height: 300px;
      margin-top: 20px;
    }
    .card{
        height: 350px;;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3>Alert Information</h3>
          </div>
          <div class="card-body">
            <p><strong>User Name:</strong> John Doe</p>
            <p><strong>User ID:</strong> 1234</p>
            <p><strong>Camera IP:</strong> 192.168.1.1</p>
            <p><strong>Time:</strong> 2023-04-16 12:34:56</p>
            <p><strong>Status:</strong> Pending</p>
            <div class="col-md-6 offset-md-3 text-center">
                <button type="submit" class="btn btn-info" >User Full Information</button>
              </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3>Location</h3>
          </div>
          <div class="card-body">
          <iframe
            width="100%"
            height="300"
            frameborder="0"
            style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=Eiffel+Tower"
            allowfullscreen>
          </iframe>
            <div id="map"  class="map"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    // Add your map code here
  </script>
</body>
</html>
