@extends('patient.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Questionnaire</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Questionnaire</li>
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

    <!-- Header -->
    <!-- <div class="d-flex align-items-center mb-3">
        <a href="javascript:history.back()" class="text-decoration-none me-2">← Back</a>
        <div class="fw-bold mx-auto">PEPTIVO</div>
      </div> -->

    <!-- Progress bar -->
    <!-- <div class="progress mb-4" style="height:6px;">
        <div class="progress-bar bg-primary" style="width:20%"></div>
      </div> -->

    <!-- Title -->
    <h4 class="fw-bold mb-1">What is your primary health goal?</h4>
    <p class="text-muted mb-4">Select the one that matters most to you</p>

    <!-- Form -->
    <form action="{{ route('patient.questionnaire.post') }}" method="POST">
      @csrf

      @foreach($questionnaire as $question)
      <label class="goal-option">
        <input type="radio" name="questionnaire_id" value="{{ $question->id }}">
        <span>{{ $question->title }}</span>
      </label>
      @endforeach

      <div class="mt-auto pt-3">
        <button type="submit" class="btn btn-primary w-100 continue-btn">
          Continue →
        </button>
      </div>
    </form>
  </div>
  <!-- </body>
  </html> -->
</div>
@endsection