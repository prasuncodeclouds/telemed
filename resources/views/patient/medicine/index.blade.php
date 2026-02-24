@extends('patient.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Medicines</h1>
  
  <style>
    body {
      background: #f7f9fc;
    }

    .app-card {
      max-width: 1000px;
      margin: auto;
      min-height: 100vh;
      background: #fff;
      padding: 20px;
    }

    .goal-option {
      border: 1px solid #dee2e6;
      border-radius: 12px;
      padding: 14px 15px;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: .2s ease;
    }

    .goal-option:hover {
      background: #f1f6ff;
      border-color: #0d6efd;
    }

    .goal-option input {
      margin-right: 12px;
    }

    .continue-btn {
      background: #8fd3f4;
      border: none;
      border-radius: 14px;
      padding: 14px;
      font-size: 18px;
    }

    .continue-btn:hover {
      background: #74c3ec;
    }
  </style>
  <!-- <!DOCTYPE html>
  <html lang="en">
  <body> -->
  <div class="app-card d-flex flex-column">
      <div class="row">
        @foreach($medicines as $medicine)
          
    <div class="col-md-6">
      <div class="card product-card border-0 h-100">
          <div class="card-body text-center p-4">

            <div class="m">
              <img src="{{ asset('assets/uploads/product/' . $medicine->product_image) }}" class="img-fluid d-block mx-auto product-image mb-3" style="max-height: 200px;">
            </div>
              <h4 class="fw-semibold">{{ $medicine->name }}</h4>

              

              <div class="mb-3">
                  <span class="badge bg-success">Available</span>
              </div>

              <div class="mb-3">
                  <span class="fw-bold price-badge">${{ $medicine->price }}</span>
              </div>

              <!-- Semaglutide -->
              <a href="{{ route('patient.checkout', $medicine->id) }}" class="btn btn-primary w-100">
                  Select &amp; Continue
              </a>

          </div>
      </div>
    </div>
      @endforeach
      </div>
      

  </div>
  <!-- </body>
  </html> -->
</div>
@endsection