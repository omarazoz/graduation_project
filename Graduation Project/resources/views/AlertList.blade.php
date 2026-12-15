<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Alert List</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{asset('css/Profile.css')}}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card">
          <div class="card-header">
            <h3>Alert List</h3>
          </div>
          <div class="card-body">
            <table class="table">
              <thead>
                <tr>
                  <th>User Name</th>
                  <th>User ID</th>
                  <th>Camera IP</th>
                  <th>Time</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>John Doe</td>
                  <td>1234</td>
                  <td>192.168.1.1</td>
                  <td>2023-04-15 10:30:00</td>
                  <td>
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="status1" name="status1" checked>
                      <label class="custom-control-label" for="status1"></label>
                    </div>
                  </td>
                  <td>
                    <a href="{{route('Alerts')}}">
                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#locationModal1">Location</button>
                    </a>
                </td>
                </tr>
                <tr>
                  <td>Jane Smith</td>
                  <td>5678</td>
                  <td>192.168.1.2</td>
                  <td>2023-04-14 15:45:00</td>
                  <td>
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="status2" name="status2">
                      <label class="custom-control-label" for="status2"></label>
                    </div>
                  </td>
                  <td>
                  <a href="{{route('Alerts')}}">
                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#locationModal2">Location</button>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
