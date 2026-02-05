@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Questionnaires</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Questionnaire Management</li>
  </ol>

  <div class="card mt-4">
    <div class="card-header">
      Questionnaire Listing <a href="{{ route('admin.add-questionnaire') }}" class="btn btn-primary btn-sm float-end">
        Add Questionnaire </a>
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
            <th>Title</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @if( count($questionnaires) > 0 )
          @foreach( $questionnaires as $questionnaire )
          <tr>
            <td> {{ $questionnaire->id }} </td>
            <td> {{ $questionnaire->title }} </td>
            <!-- <td>
              <span class="badge {{-- $questionnaire->status == 'active' ? 'bg-success' : 'bg-danger' --}}">
                {{-- ucfirst($questionnaire->status) --}}
              </span>
            </td> -->
            <td>
              @php
              $statuslink = route('admin.reset-questionnaire-status', encrypt($questionnaire->id));
              @endphp
              @if($questionnaire->status =='active')
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $questionnaire->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $questionnaire->id }}">Inactive</button>
              @endif
            </td>
            <td> {{ $questionnaire->created_at->format('d M Y H:i') }} </td>
            <td>
              <a href="{{ route('admin.edit-questionnaire', $questionnaire->id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="{{ route('admin.delete.questionnaire', $questionnaire->id) }}"
                onclick="return confirm('Are you sure you want to delete this questionnaire?');"
                class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          @endforeach
          @else
          <tr>
            <td colspan="5" class="text-center">No questionnaires found</td>
          </tr>
          @endif
        </tbody>
      </table>
      <div class="d-flex justify-content-center mt-4">
        {{ $questionnaires->links() }}
      </div>
    </div>
  </div>
</div>
@endsection