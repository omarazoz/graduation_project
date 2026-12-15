<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
</head>
<body>


  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h3>Add User </h3>
          </div>
          <div class="card-body">
            <form id="userProfileForm" action="{{route('AddUser')}}" method="POST">
              @csrf
              <div class="form-group">
                <label for="userName">Name:</label>
                <input type="text"  name="name" class="form-control" value="{{ old('name') }}" required>
              </div>
              <div class="form-group">
                <label for="userEmail">Email:</label>
                <input type="email"  name="email" class="form-control" value="{{ old('email') }}" required>
                @if($errors->has('email'))
                <span class="text-danger">{{$errors->first('email')}}</span>
                @endif
              </div>
              <div class="form-group">
                <label for="password">Password:</label>
                <input type="password"  name="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}" required>
                  @error('password')
                  <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                  </span>
                  @enderror
              </div>
              <div class="form-group">
                <label for="password">Confirm Password:</label>
                <input type="password"  name="password_confirmation" class="form-control @error('password') is-invalid @enderror"  required>                 
              </div>
              <div class="form-group">
                  <label for="phone">Number Phone</label>
                  <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" required>
              </div>
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="userBuilding">Building No:</label>
                  <input type="text" name="number_building" class="form-control" value="{{ old('numer_building') }}" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="userStreet">Street:</label>
                  <input type="text"  name="street" class="form-control" value="{{ old('street') }}" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="userCity">City:</label>
                  <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                </div>
              </div>
              <div class="card-header">
                <h3>Add Details Of Car </h3>
              </div>

              <div class="form-group">
                <label for="carnumber">Car Number:</label>
                <input type="number"  name="car_number" class="form-control" value="{{ old('car_number') }}" required>
              </div>
              <div class="form-group">
                <label for="userName">Car Type:</label>
                <input type="text"  name="type" class="form-control" value="{{ old('type') }}" required>
              </div>
              <div class="form-group">
                <label for="userName">Car Color:</label>
                <input type="text"  name="color" class="form-control" value="{{ old('color') }}" required>
              </div>

              <div class="form-group">
              <label for="userName">Camera Ip:</label>
              <input type="text" name="car_cams_ip" class="form-control" value="{{ old('car_cams_ip') }}" required>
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
  </script>
