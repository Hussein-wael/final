<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Patients List</title>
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
        <a class="navbar-brand fw-bold" href="{{route('patients.index')}}">clinic Management System</a>
        <div>
          <a href="{{ route('patients.create') }}" class="btn btn-light">
            <i class="fa fa-plus"></i> Add patient
          </a>
        </div>
      </div>
    </nav>


    <div class="container text-center mb-3">
      <h2 class="fw-bold text-primary"> Welcome to the clinic system </h2>
      <p class="text-muted">Here you can see, update, or delete your patients and their illness</p>
    </div>


    <div class="container">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="mb-3">📋 Patients List</h3>
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Illness</th>
                <th>Treatments</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($patients as $patient)
              <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->age }}</td>
                <td>{{ $patient->illness }}</td>
                <td>{{$patient->treatments}}</td>

                <td>
                  <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-primary me-1">
                    <i class="fa fa-pen"></i> Update
                  </a>
                  <form method="POST" action="{{ route('patients.destroy', $patient) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                      <i class="fa fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>
