<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
    <style>
      body { background: #f4f6f9; }
      .card { border-radius: 12px; transition: 0.3s; }
      .card:hover { transform: scale(1.05); }
      .btn i { margin-right: 5px; }
    </style>
  </head>
  <body>


    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Clinic Management System</a>
      </div>
    </nav>


    <div class="container text-center mb-5">
      <h1 class="fw-bold text-primary">👋 Hello </h1>
      <p class="text-muted">Choose what you want to do:</p>
    </div>


    <div class="container">
      <div class="row g-4 justify-content-center">

        <div class="col-md-4">
          <div class="card shadow-sm text-center p-4">
            <i class="fa-solid fa-syringe fa-3x text-primary mb-3"></i>
            <h4>Patients List</h4>
            <p class="text-muted">See all Patients you added.</p>
            <a href="{{ route('patients.index') }}" class="btn btn-primary">
              <i class="fa fa-arrow-right"></i> Go
            </a>
          </div>
        </div>


        <div class="col-md-4">
          <div class="card shadow-sm text-center p-4">
            <i class="fa fa-plus fa-3x text-success mb-3"></i>
            <h4>Add New Patients</h4>
            <p>Create a new patient entery</p>
            <a href="{{ route('patients.create') }}" class="btn btn-success">
              <i class="fa fa-plus"></i> Add
            </a>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>
