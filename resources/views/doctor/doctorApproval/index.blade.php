@extends('doctor.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Order Approval</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Order Approval</li>
  </ol>

  <div class="card mt-4">
    <!-- <div class="card-header">
      Medicine Listing <a href="{{-- route('admin.add-medicine') --}}" class="btn btn-primary btn-sm float-end">
        Add Medicine </a>
    </div> -->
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
            <th>Patient ID</th>
            <th>Patient Name</th>
            <th>Total Price</th>
            <th>Payment Status</th>
            <th>Order Status</th>
            <th>Vrio Order ID</th>
            <th>Doctor Approval</th>
          </tr>
        </thead>
        <tbody>
          @if( count($orders) > 0 )
          @foreach( $orders as $val )
          <tr>
            <td> {{ $val->id }} </td>
            <td> {{ $val->patient_id }} </td>
            <td> {{ $val->patient->name ?? 'N/A' }} </td>
            <td> {{ $val->total_amount }} </td>
            <td> {{ $val->payment_status }} </td>
            <td> {{ $val->order_status }} </td>
            <td> {{ $val->vrio_order_id }} </td>
            <td>
              @php
              $statuslink = route('doctor.change-approved-status', encrypt($val->id));
              @endphp
              @if($val->doctor_approval =='approved')
              <button type="button" class="btn btn-block btn-success btn-xs changeApprovalStatus" data-redirect-url="" id="status{{ $val->id }}" disabled>Approved</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeApprovalStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Need To Approval</button>
              @endif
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