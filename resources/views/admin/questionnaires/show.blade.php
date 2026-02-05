@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Questionnaire Details</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('admin.questionnaires.index') }}">Questionnaires</a></li>
    <li class="breadcrumb-item active">Details</li>
  </ol>

  <div class="card">
    <div class="card-header">
      {{ $questionnaire->title }}
      <a href="{{ route('admin.questionnaires.edit', $questionnaire->id) }}" class="btn btn-warning btn-sm float-end">
        <i class="fas fa-edit"></i> Edit
      </a>
    </div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-6">
          <h6 class="text-muted">ID</h6>
          <p>{{ $questionnaire->id }}</p>
        </div>
        <div class="col-md-6">
          <h6 class="text-muted">Status</h6>
          <p>
            <span class="badge {{ $questionnaire->status == 'active' ? 'bg-success' : 'bg-danger' }}">
              {{ ucfirst($questionnaire->status) }}
            </span>
          </p>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <h6 class="text-muted">Created At</h6>
          <p>{{ $questionnaire->created_at->format('d M Y H:i') }}</p>
        </div>
        <div class="col-md-6">
          <h6 class="text-muted">Updated At</h6>
          <p>{{ $questionnaire->updated_at->format('d M Y H:i') }}</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-header">
      Questions ({{ count($questions) }})
      <a href="{{ route('admin.questionnaires.index') }}" class="btn btn-secondary btn-sm float-end">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </div>
    <div class="card-body">
      @if(count($questions) > 0)
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Question Text</th>
            <th>Order</th>
            <th>Status</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($questions as $question)
          <tr>
            <td>{{ $question->id }}</td>
            <td>{{ $question->question_text }}</td>
            <td>{{ $question->step_order }}</td>
            <td>
              @if($question->trashed())
              <span class="badge bg-danger">Deleted</span>
              @else
              <span class="badge bg-success">Active</span>
              @endif
            </td>
            <td>{{ $question->created_at->format('d M Y H:i') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
      <p class="text-center text-muted">No questions found for this questionnaire.</p>
      @endif
    </div>
  </div>
</div>
@endsection
