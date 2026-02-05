@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">{{ $page_title ?? 'Question Details' }}</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">{{ $panel_title ?? 'Question Details' }}</li>
  </ol>

  <div class="card mb-4">
    <div class="card-header">
      <i class="fas fa-eye"></i> {{ $panel_title ?? 'Question Details' }}
    </div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-6">
          <h5>ID</h5>
          <p>{{ $question->id }}</p>
        </div>
        <div class="col-md-6">
          <h5>Status</h5>
          <p>
            <span class="badge {{ $question->status == 'active' ? 'bg-success' : 'bg-danger' }}">
              {{ ucfirst($question->status) }}
            </span>
          </p>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <h5>Questionnaire</h5>
          <p>{{ $question->questionnaire->title ?? 'N/A' }}</p>
        </div>
        <div class="col-md-6">
          <h5>Step Order</h5>
          <p>{{ $question->step_order }}</p>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-12">
          <h5>Question Text</h5>
          <p>{{ $question->question_text }}</p>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <h5>Created At</h5>
          <p>{{ $question->created_at->format('d M Y H:i') }}</p>
        </div>
        <div class="col-md-6">
          <h5>Updated At</h5>
          <p>{{ $question->updated_at->format('d M Y H:i') }}</p>
        </div>
      </div>

      <div class="mt-4">
        <a href="{{ route('admin.edit-question', $question->id) }}" class="btn btn-warning">
          <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('admin.question') }}" class="btn btn-secondary">Back</a>
      </div>
    </div>
  </div>
</div>
@endsection
