@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Questions</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Question Management</li>
  </ol>

  <div class="card mt-4">
    <div class="card-header">
      Question Listing <a href="{{ route('admin.add-question') }}" class="btn btn-primary btn-sm float-end">
        Add Question </a>
    </div>
    <div class="card-body">
      @if(Session::has('success'))
      <div class="alert alert-success alert-dismissable">
        <span style="color:green;">{{ Session::get('success') }}</span>
      </div>
      @endif
      @if(Session::has('error'))
      <div class="alert alert-danger alert-dismissable">
        <span style="color:red;">{{ Session::get('error') }}</span>
      </div>
      @endif
      <table class="table table-bordered" id="datatablesSimple">
        <thead>
          <tr>
            <th>ID</th>
            <th>Questionnaire</th>
            <th>Question Text</th>
            <th>Step Order</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @if( count($questions) > 0 )
          @foreach( $questions as $question )
          <tr>
            <td> {{ $question->id }} </td>
            <td> {{ $question->questionnaire->title ?? 'N/A' }} </td>
            <td> {{ $question->question_text }} </td>
            <td> {{ $question->step_order }} </td>
            <td>
              @php
              $statuslink = route('admin.reset-question-status', encrypt($question->id));
              @endphp
              @if($question->status =='active')
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $question->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $question->id }}">Inactive</button>
              @endif
            </td>
            <td> {{ $question->created_at->format('d M Y H:i') }} </td>
            <td>
              <a href="{{ route('admin.edit-question', $question->id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="{{ route('admin.delete.question', $question->id) }}"
                onclick="return confirm('Are you sure you want to delete this question?');"
                class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          @endforeach
          @else
          <tr>
            <td colspan="7" class="text-center">No questions found</td>
          </tr>
          @endif
        </tbody>
      </table>
      <div class="d-flex justify-content-center mt-4">
        {{ $questions->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
