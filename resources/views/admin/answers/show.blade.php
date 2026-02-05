@extends('admin.layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">{{ $panel_title ?? 'Answer Details' }}</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.answer') }}">Answers</a></li>
    <li class="breadcrumb-item active">View</li>
  </ol>

  <div class="card mb-4">
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-3">
          <strong>ID:</strong>
        </div>
        <div class="col-md-9">
          {{ $answer->id }}
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Status:</strong>
        </div>
        <div class="col-md-9">
          @if($answer->status == 'active')
            <span class="badge bg-success">Active</span>
          @else
            <span class="badge bg-danger">Inactive</span>
          @endif
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Question:</strong>
        </div>
        <div class="col-md-9">
          @if($answer->question)
            <a href="{{ route('admin.show-question', $answer->question->id) }}">
              {{ $answer->question->questionnaire->title ?? 'N/A' }} - {{ $answer->question->question_text }}
            </a>
          @else
            N/A
          @endif
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Answer Text:</strong>
        </div>
        <div class="col-md-9">
          {{ $answer->answer_text }}
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Is Correct:</strong>
        </div>
        <div class="col-md-9">
          @if($answer->is_correct)
            <i class="fas fa-check-circle text-success"></i> Yes
          @else
            <i class="fas fa-times-circle text-danger"></i> No
          @endif
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Mapped Medicine:</strong>
        </div>
        <div class="col-md-9">
          @if($answer->mappedMedicine)
            <a href="{{ route('admin.show-medicine', $answer->mappedMedicine->id) }}">
              {{ $answer->mappedMedicine->name }}
            </a>
          @else
            N/A
          @endif
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Created At:</strong>
        </div>
        <div class="col-md-9">
          {{ $answer->created_at->format('M d, Y H:i A') }}
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
          <strong>Updated At:</strong>
        </div>
        <div class="col-md-9">
          {{ $answer->updated_at->format('M d, Y H:i A') }}
        </div>
      </div>

      <div class="mb-3">
        <a href="{{ route('admin.edit-answer', $answer->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('admin.delete-answer', $answer->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
        <a href="{{ route('admin.answer') }}" class="btn btn-secondary">Back</a>
      </div>
    </div>
  </div>
</div>
@endsection
