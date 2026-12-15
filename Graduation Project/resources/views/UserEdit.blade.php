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
            <h3>Profile Of User {{$user->name}} </h3>
          </div>
          <div class="card-body">
            <form id="userProfileForm" action="{{route('UserUpdate',$user->id)}}" method="POST">
              @csrf
              @method('PUT')
              <div class="form-group">
                <label for="userId">User ID:</label>
                <p id="userId" class="form-control-static" >{{ $user->id}}</p>
                <input type="hidden" name="id"  disabled>
              </div>
              <div class="form-group">
                <label for="userName">Name:</label>
                <input type="text"  name="name" class="form-control" value="{{ $user->name}}" >
              </div>
              <div class="form-group">
                <label for="userEmail">Email:</label>
                <input type="email"  name="email" class="form-control" value="{{ $user->email}}">
              </div>
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="userBuilding">Building No.:</label>
                  <input type="text" name="number_building" class="form-control" value="{{ $user->number_building}}">
                </div>
                <div class="form-group col-md-4">
                  <label for="userStreet">Street:</label>
                  <input type="text"  name="street" class="form-control" value="{{ $user->street}}">
                </div>
                <div class="form-group col-md-4">
                  <label for="userCity">City:</label>
                  <input type="text" name="city" class="form-control"value="{{ $user->city}}" >
                </div>
              </div>
              <div class="form-group text-center">
                
                <button type="submit" class="btn btn-success" id="saveButton">Save Changes</button>
                
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
