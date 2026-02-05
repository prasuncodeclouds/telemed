@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Medicine Category</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Medicine Category Management</li>
  </ol>

  <div class="card mt-4">
    <div class="card-header">
      Medicine Category Listing <a href="{{ url('admin/add-medicine-category') }}" class="btn btn-primary btn-sm float-end">
        Add Medicine Category </a>
    </div>
    <div class="card-body">
      <!-- @if( session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
            @endif -->
      @if(Session::has('success'))
      <div class="alert alert-success alert-dismissable __web-inspector-hide-shortcut__">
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
            <th>Medicine Partner Name</th>
            <th>Name</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @if( count($medicineCategory) > 0 )
          @foreach( $medicineCategory as $val )
          <tr>
            <td> {{ $val->id }} </td>
            <td> {{ $val->user->name ?? 'N/A' }} </td>
            <td> {{ $val->name }} </td>
            <td>
              @php
              $statuslink = route('admin.reset-medicine-category-status', encrypt($val->id));
              @endphp
              @if($val->status =='active')
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Inactive</button>
              @endif
              {{-- $val->status ==1 ? 'Show':'Hidden' --}}
            </td>
            <td> <a href="{{ url('admin/edit-medicine-category/'. $val->id) }}" class="btn btn-success"> Edit </a> | <a href="{{ url('admin/delete-medicine-category/'. $val->id) }}" class="btn btn-danger" onclick="return confirm('Are you want to delete this medicine category ?');"> Delete </a>
            </td>

          </tr>
          @endforeach
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection