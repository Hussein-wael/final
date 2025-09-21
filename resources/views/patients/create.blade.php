<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
    <style>
      body { background: #f4f6f9; }
      .card { border-radius: 12px; }
      .btn i { margin-right: 5px; }
    </style>
  </head>
  <body>


    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
      <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('patients.index') }}">Clinic Management System</a>
      </div>
    </nav>


    <div class="container text-center mb-3">
      <h2 class="fw-bold text-primary"> Add a New Patient</h2>
      <p class="text-muted">Fill in the details below to Add a new Patient.</p>
    </div>


    <div class="container">
      <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body">
          <h2 class="card-title mb-4"><i class="fa fa-plus"></i> Add New Patient</h2>
          <form method="POST" action="{{ route('patients.store') }}">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Patient Name</label>
              <input type="text" name="name" class="form-control" id="name" required />
            </div>
            <div class="mb-3">
              <label for="price" class="form-label">Age</label>
              <input type="number" step="0.01" name="age" class="form-control" id="age" required />
            </div>
            <div class="mb-3">
              <label for="model" class="form-label">Illness</label>
              <input type="text" name="illness" class="form-control" id="illness" required />
            </div>
            <div class="mb-3">
              <label for="model" class="form-label">Treatments</label>
            <textarea name="treatments" rows="4"  class="form-control bg-dark text-light border-0"></textarea>
            </div>
            
            <a href="{{ route('patients.index') }}" class="btn btn-secondary me-2">
              <i class="fa fa-arrow-left"></i> Back
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fa fa-save"></i> Submit
            </button>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>
