<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Car</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
</head>
<body>


  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3>Add Car </h3>
          </div>
          <div class="card-body">
            <form id="userProfileForm" action="{{route('AddCar')}}" method="POST"> 
              @csrf            
              <div class="card-header">
                <h3>Add Details Of Car </h3>
              </div>

              <div class="form-group">
                <label for="carnumber">Car Number:</label>
                <input type="number"  name="car_number" class="form-control" >
              </div>
              <div class="form-group">
                <label for="userName">Car Type:</label>
                <input type="text"  name="type" class="form-control" >
              </div>
              <div class="form-group">
                <label for="userName">Car Color:</label>
                <input type="text"  name="color" class="form-control" >
              </div>
              <div class="form-group">
                <label for="userName">Camera Ip:</label>
                <input type="text"  name="car_cams_ip" class="form-control" >
                @error('car_cams_ip')
                  <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                  </span>
                  @enderror
              </div>
              <div class="form-group text-center">                
                <button type="submit" class="btn btn-success" id="saveButton">Submit</button>                
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
  <!-- <script>
    $(document).ready(function() {
      // Handle the Edit button click
      $("#editButton").click(function() {
        // Enable the form fields for editing
        $("#userName").prop("disabled", false);
        $("#userEmail").prop("disabled", false);
        $("#userBuilding").prop("disabled", false);
      }}
  </script> -->
