<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>List Of Watchers</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel='stylesheet' href="{{asset('css/Profile.css')}}"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3>List of Watchers</h3>
          </div>
          <div class="card-body">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>       
                  <th>Processing</th>                             
                </tr>
              </thead>
              <tbody>
              @foreach ($watchers as $watcher)             
                <tr>
                  <td>{{ $watcher->id }}</td>
                  <td>{{ $watcher->name }}</td>
                  <td>{{ $watcher->email }}</td>        
                  <td class="d-flex">
                    <a href="{{route('WatcherEdit',$watcher->id)}}" class="btn btn-sm btn-primary mr-1">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{route('delete_watcher',$watcher->id)}}" class="btn btn-sm btn-danger mr-1" onclick="return confirmDeleteUser('{{ $watcher->id }}')">
                      <i class="fas fa-trash-alt"></i>
                    </a>

                    <form id="delete-user-form" method="POST" action="{{ route('delete_watcher',$watcher->id) }}">
                          @csrf
                          <input type="hidden" name="user_id" id="user_id">
                      </form>

                      <script>
                          function confirmDeleteUser(userId) {
                              if (confirm("Are you sure you want to delete this user {{$watcher->name}}?")) {
                                  document.getElementById("user_id").value = userId;
                                  document.getElementById("delete-user-form").submit();
                                  return true;
                              } else {
                                  return false;
                              }
                          }
                      </script>                   
                  </td>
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
