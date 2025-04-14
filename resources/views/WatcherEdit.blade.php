<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Profile</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">

</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3>Employee Profile Of {{ $watcher->name }}</h3>
          </div>
          <div class="card-body">
            <form action="{{route('WatcherUpdate',$watcher->id)}}" method="POST">
              @csrf
              @method('PUT')
              <div class="form-group">
                <label for="id">ID</label>
                <input type="text" class="form-control" id="id" name="id" value="{{ $watcher->id}}" disabled>
              </div>
              <div class="form-group">
                <label for="name">Name</label>
                <input type="name" class="form-control" id="name" name="name" value="{{ $watcher->name}}">
              </div>
              <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $watcher->email}}">
              </div>
              <div class="col-md-6 offset-md-3 text-center">
                <button type="submit" class="btn btn-success" id="saveButton">Save Changes</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
