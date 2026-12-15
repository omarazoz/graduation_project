<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>List of Employees</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="Profile.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3>List of Employees</h3>
          </div>
          <div class="card-body">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Password</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1234</td>
                  <td>John Doe</td>
                  <td>johndoe@example.com</td>
                  <td>********</td>
                  <td class="d-flex">
                    <a href="EmployeeEdit.html" class="btn btn-sm btn-primary mr-1">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-danger mr-1">
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </td>
                </tr>
                <tr>
                  <td>5678</td>
                  <td>Jane Smith</td>
                  <td>janesmith@example.com</td>
                  <td>********</td>
                  <td class="d-flex">
                    <a href="EmployeeEdit.html" class="btn btn-sm btn-primary mr-1">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-danger mr-1">
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </td>
                </tr>
                <tr>
                  <td>9012</td>
                  <td>Bob Johnson</td>
                  <td>bjohnson@example.com</td>
                  <td>********</td>
                  <td class="d-flex">
                    <a href="EmployeeEdit.html" class="btn btn-sm btn-primary mr-1">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-danger mr-1">
                      <i class="fas fa-trash-alt"></i>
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
  
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/1234567890.js" crossorigin="anonymous"></script>
</body>
</html>
