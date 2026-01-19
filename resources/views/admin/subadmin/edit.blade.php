@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Edit User</h1>
  <ol class="breadcrumb mb-4">
    <!-- <li class="breadcrumb-item active">Update Subadmin</li> -->
  </ol>
  <div class="container-fluid px-4">

    <div class="card mt-4">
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

        <form method="POST" action="{{ route('admin.update.user',$subadmin->id ) }}" enctype="multipart/form-data" id="userEdit">
          @csrf
          @method('PUT')
          <!-- <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" id="full_name" value="{{-- $subadmin->name --}}" required class="form-control" />
            <span style="color:red;">{{-- $errors->first('name') --}}</span>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email" id="email" value="{{-- $subadmin->email --}}" required class=" form-control" />
            <span style="color:red;">{{-- $errors->first('email') --}}</span>
          </div>
          <div class="col-md-3 mb-3">
            <label>Status</label>
            <input type="checkbox" name="status" value="A"@if($subadmin->status=='A') checked @endif />
          </div> -->
          <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" id="first_name" value="{{ $subadmin->first_name }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('first_name') }}</span>
          </div>
          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" id="last_name" value="{{ $subadmin->last_name }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('last_name') }}</span>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email" id="email" value="{{ $subadmin->email }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('email') }}</span>
          </div>
          <div class="mb-3">
            <label>Phone</label>
            <input type="tel" name="phone" id="phone" value="{{ $subadmin->phone }}" maxlength="10" pattern="[0-9]{10}" class="form-control" inputmode="numeric" />
            <span style="color:red;">{{ $errors->first('phone') }}</span>
          </div>
          <div class="mb-3">
            <label>User Type</label>
            <select name="usertype" id="usertype" required class="form-control">
              <option value="">Select Usertype</option>
              <option value="doctor"@if($subadmin->role=='doctor') selected @endif>Doctor</option>
              <option value="patient"@if($subadmin->role=='patient') selected @endif>Patient</option>
              <option value="medicine_partner"@if($subadmin->role=='medicine_partner') selected @endif>Medicine Partner</option>
            </select>
            <span style="color:red;">{{ $errors->first('usertype') }}</span>
          </div>
          <div class="row">
            <div class="col-md-6">
              <input type="submit" class="btn btn-primary" name="update_subadmin" value="Update" />
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');

    if (phoneInput) {
      phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    }
  });
</script>