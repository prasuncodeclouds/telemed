@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">{{ $panel_title ?? 'Edit Answer' }}</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.answer') }}">Answers</a></li>
    <li class="breadcrumb-item active">Edit</li>
  </ol>

  <div class="card mb-4">
    <div class="card-body">
      <form action="{{ route('admin.update.put.answer', $answer->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
          <label for="question_id" class="form-label">Question <span class="text-danger">*</span></label>
          <select class="form-control @error('question_id') is-invalid @enderror" id="question_id" name="question_id" required>
            <option value="">Select Question</option>
            @foreach($questions as $question)
              <option value="{{ $question->id }}" @selected(old('question_id', $answer->question_id) == $question->id)>
                {{ $question->questionnaire->title }} - {{ $question->question_text }}
              </option>
            @endforeach
          </select>
          @error('question_id')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="answer_text" class="form-label">Answer Text <span class="text-danger">*</span></label>
          <textarea class="form-control @error('answer_text') is-invalid @enderror" id="answer_text" name="answer_text" rows="4" required>{{ old('answer_text', $answer->answer_text) }}</textarea>
          @error('answer_text')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        {{--<div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="is_correct" name="is_correct" value="1" @checked(old('is_correct', $answer->is_correct))>
          <label class="form-check-label" for="is_correct">
            Is Correct Answer
          </label>
          @error('is_correct')
            <span class="invalid-feedback d-block">{{ $message }}</span>
          @enderror
        </div>--}}

        <div class="mb-3">
          <label for="mapped_medicine_id" class="form-label">Mapped Medicine</label>
          <select class="form-control @error('mapped_medicine_id') is-invalid @enderror" id="mapped_medicine_id" name="mapped_medicine_id" required>
            <option value="">Select Medicine</option>
            @foreach($medicines as $medicine)
              <option value="{{ $medicine->id }}" @selected(old('mapped_medicine_id', $answer->mapped_medicine_id) == $medicine->id)>
                {{ $medicine->name }}
              </option>
            @endforeach
          </select>
          @error('mapped_medicine_id')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
          <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="active" @selected(old('status', $answer->status) == 'active')>Active</option>
            <option value="inactive" @selected(old('status', $answer->status) == 'inactive')>Inactive</option>
          </select>
          @error('status')
            <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <button type="submit" class="btn btn-primary">Update Answer</button>
          <a href="{{ route('admin.answer') }}" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
