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
            <div class="table-responsive">
                <table class="table">

                    <thead>
                    <tr>
                        <th>Alert ID</th>
                        <th>User Name</th>
                        <th>User ID</th>
                        <th>Camera IP</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Location</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alerts->sortByDesc('alertId') as $alert)
                        <tr>
                            <td>{{ $alert->alertId }}</td>
                            <td>{{ $alert->name }}</td>
                            <td>{{ $alert->user_id }}</td>
                            <td>{{ $alert->car_cams_ip }}</td>
                            <td>{{ $alert->alert_created_at }}</td>
                            <td>{{ $alert->status }}</td>
                            <td>
                                <a href="{{route('Alerts',$alert->alertId)}}">
                                    <button type="button" class="btn btn-info location-btn"  >Location</button>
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
</div>
</body>
</html>
