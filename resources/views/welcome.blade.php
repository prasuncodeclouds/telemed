<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>TeleMed</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #6FC276;
      color: #fff;
    }

    .hero {
      min-height: calc(100vh - 72px);
      display: flex;
      align-items: center;
      justify-content: center;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="#">
      TeleMed
    </a>

    <div class="ms-auto d-flex gap-2">
      <a href="{{ route('patient.login') }}" class="btn btn-outline-light">
        Patient Login
      </a>
      <a href="{{ route('doctor.login') }}" class="btn btn-danger">
        Doctor Login
      </a>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero text-center">
    <div>
      <h1 class="fw-bold mb-3">Welcome to TeleMed</h1>
      <p class="text-muted mb-4">
        Online consultation platform for patients and doctors
      </p>

      <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('patient.login') }}" class="btn btn-primary btn-lg">
          I am a Patient
        </a>
        <a href="{{ route('doctor.login') }}" class="btn btn-outline-light btn-lg">
          I am a Doctor
        </a>
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>