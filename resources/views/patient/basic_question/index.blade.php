@extends('patient.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Basic Question</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Basic Question</li>
  </ol>
  <style>
    body {
      background: #f7f9fc;
    }

    .app-card {
      max-width: 420px;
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

    .field-label {
      font-weight: 600;
      margin-bottom: 8px;
    }

    .input-pill {
      border-radius: 12px;
      padding: 14px 15px;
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

  <div class="app-card d-flex flex-column">
    <h4 class="fw-bold mb-1">Tell us about you</h4>
    <p class="text-muted mb-4">This helps personalize your experience</p>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('patient.basicQuestion.post') }}" method="POST">
      @csrf

      <div class="mb-4">
        <div class="field-label">Gender</div>
        <label class="goal-option">
          <input type="radio" name="gender" value="male" {{ old('gender') === 'male' ? 'checked' : '' }} required>
          <span>Male</span>
        </label>
        <label class="goal-option">
          <input type="radio" name="gender" value="female" {{ old('gender') === 'female' ? 'checked' : '' }} required>
          <span>Female</span>
        </label>
      </div>

      <div class="mb-3">
        <label class="field-label" for="age">Age</label>
        <input class="form-control input-pill" type="number" id="age" name="age" min="1" max="120" value="{{ old('age') }}" placeholder="e.g. 30" required />
      </div>

      <div class="mb-3">
        <label class="field-label" for="weight">Weight</label>
        <input class="form-control input-pill" type="number" id="weight" name="weight" min="1" step="0.1" value="{{ old('weight') }}" placeholder="e.g. 70" required />
      </div>

      <div class="mb-3">
        <label class="field-label" for="height">Height</label>
        <input class="form-control input-pill" type="number" id="height" name="height" min="1" step="0.1" value="{{ old('height') }}" placeholder="e.g. 170" required />
      </div>

      <div class="mt-auto pt-3">
        <button type="submit" class="btn btn-primary w-100 continue-btn">
          Continue
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

