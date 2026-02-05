@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">{{ $panel_title ?? 'Answers' }}</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Answers</li>
  </ol>
  <div class="card mb-4">
    <div class="card-header">
      Answer Listing <a href="{{ route('admin.add-answer') }}" class="btn btn-primary btn-sm float-end">
        Add Answer </a>
    </div>
    <div class="card-body">
      <table id="datatablesSimple" class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Answer Text</th>
            <!-- <th>Correct</th> -->
            <th>Mapped Medicine</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($answers as $answer)
          <tr>
            <td>{{ $answer->id }}</td>
            <td>{{ $answer->question->question_text ?? 'N/A' }}</td>
            <td>{{ $answer->answer_text }}</td>
            {{--<td>
              @if($answer->is_correct)
              <i class="fas fa-check-circle text-success"></i>
              @else
              <i class="fas fa-times-circle text-danger"></i>
              @endif
            </td>--}}
            <td>{{ $answer->mappedMedicine->name ?? 'N/A' }}</td>
            <td>
              @php
              $statuslink = route('admin.reset-answer-status', encrypt($answer->id));
              @endphp
              @if($answer->status == 'active')
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $answer->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $answer->id }}">Inactive</button>
              @endif
            </td>
            <td>{{ $answer->created_at->format('M d, Y') }}</td>
            <td>
              {{--<a href="{{ route('admin.show-answer', $answer->id) }}" class="btn btn-sm btn-info" title="View">
                <i class="fas fa-eye"></i>
              </a>--}}
              <a href="{{ route('admin.edit-answer', $answer->id) }}" class="btn btn-sm btn-warning" title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <a href="{{ route('admin.delete.answer', $answer->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete">
                <i class="fas fa-trash"></i>
              </a>
            </td>
          </tr>
          {{--@empty
          <tr>
            <td colspan="8" class="text-center">No answers found.</td>
          </tr>
          @endforelse --}}
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
<!-- <script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('#datatablesSimple');
    if (table) {
        new simpleDatatables.DataTable(table, {
            perPage: 10,
            searchable: true,
            fixedHeight: false
        });
    }
});
</script> -->
