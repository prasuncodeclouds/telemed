@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">{{ $page_title ?? 'Add Question' }}</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">{{ $panel_title ?? 'Add Question' }}</li>
  </ol>

  <div class="card mb-4">
    <div class="card-header">
      <i class="fas fa-plus"></i> {{ $panel_title ?? 'Add Question' }}
    </div>
    <div class="card-body">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form method="POST" action="{{ route('admin.add-question.post') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
          <label class="form-label" for="questionnaire_id">Questionnaire <span class="text-danger">*</span></label>
          <select class="form-control" id="questionnaire_id" name="questionnaire_id" required>
            <option value="">Select Questionnaire</option>
            @foreach($questionnaires as $questionnaire)
            <option value="{{ $questionnaire->id }}" {{ old('questionnaire_id') == $questionnaire->id ? 'selected' : '' }}>
              {{ $questionnaire->title }}
            </option>
            @endforeach
          </select>
          @error('questionnaire_id')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group mb-3">
          <label class="form-label" for="question_text">Question Text <span class="text-danger">*</span></label>
          <textarea class="form-control" id="question_text" name="question_text" rows="4" required>{{ old('question_text') }}</textarea>
          @error('question_text')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group mb-3">
          <label class="form-label" for="step_order">Step Order <span class="text-danger">*</span></label>
          <input type="number" class="form-control" id="step_order" name="step_order" min="1" required value="{{ old('step_order') }}">
          @error('step_order')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group mb-3">
          <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
          <select class="form-control" id="status" name="status" required>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
          @error('status')
          <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add Question</button>
        <a href="{{ route('admin.question') }}" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </div>
</div>
@endsection
