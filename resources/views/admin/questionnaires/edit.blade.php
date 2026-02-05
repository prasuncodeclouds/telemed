@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Edit Questionnaire</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('admin.questionnaire') }}">Questionnaires</a></li>
    <li class="breadcrumb-item active">Edit</li>
  </ol>

  <div class="card">
    <div class="card-header">
      Edit Questionnaire: {{ $questionnaire->title }}
    </div>
    <div class="card-body">
      @if ($errors->any())
      <div class="alert alert-danger alert-dismissable">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form method="POST" action="{{ route('admin.update.put.questionnaire', $questionnaire->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                 value="{{ old('title', $questionnaire->title) }}" placeholder="Enter questionnaire title" required>
          @error('title')
          <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
          <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="">Select Status</option>
            <option value="active" {{ old('status', $questionnaire->status) == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $questionnaire->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
          @error('status')
          <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Questionnaire
          </button>
          <a href="{{ route('admin.questionnaire') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancel
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
