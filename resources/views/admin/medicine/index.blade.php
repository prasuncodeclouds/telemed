@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Medicines</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Medicine Management</li>
  </ol>

  <div class="card mt-4">
    <div class="card-header">
      Medicine Listing <a href="{{ route('admin.add-medicine') }}" class="btn btn-primary btn-sm float-end">
        Add Medicine </a>
    </div>
    <div class="card-body">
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
            <th>Medicine Partner</th>
            <th>Category</th>
            <th>Name</th>
            <th>Dosage</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @if( count($medicines) > 0 )
          @foreach( $medicines as $val )
          <tr>
            <td> {{ $val->id }} </td>
            <td> {{ $val->partner->name ?? 'N/A' }} </td>
            <td> {{ $val->category->name ?? 'N/A' }} </td>
            <td> {{ $val->name }} </td>
            <td> {{ $val->dosage }} </td>
            <td> Rs. {{ number_format($val->price, 2) }} </td>
            <td>
              @php
              $statuslink = route('admin.reset-medicine-status', encrypt($val->id));
              @endphp
              @if($val->status =='active')
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Inactive</button>
              @endif
            </td>
            <td> 
              <a href="{{ route('admin.edit-medicine', $val->id) }}" class="btn btn-success btn-sm"> Edit </a> | 
              <a href="{{ route('admin.delete.medicine', $val->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this medicine?');"> Delete </a>
            </td>
          </tr>
          @endforeach
          @else
          <tr>
            <td colspan="8" class="text-center">No medicines found</td>
          </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection