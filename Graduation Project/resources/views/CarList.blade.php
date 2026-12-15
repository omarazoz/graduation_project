<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>List of Cars</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3>List of Cars</h3>
          </div>         
          <div class="card-body">
          <!-- <div class="form-group text-center">  
          <a href="#">
              <button type="button" class="btn btn-info" data-toggle="modal">Add New Car</button>
          </a>                          
          </div> -->
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Car No.</th>
                  <th>Color</th>
                  <th>Model</th>
                  <th>Camera IP</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($user->CarCam as $carCam)
                <tr>
                  <td>{{ $carCam->car_number }}</td>
                  <td>{{ $carCam->color }}</td>
                  <td> {{ $carCam->type }}</td>
                  <td> {{ $carCam->car_cams_ip}}</td>
                </tr>               
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
