@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Product</h1>

  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Product Management</li>
  </ol>

  <div class="card mt-4">
    <div class="card-header">
      Product Listing <a href="{{ url('admin/add-product') }}" class="btn btn-primary btn-sm float-end">
        Add Product </a>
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
            <th>Category Name</th>
            <th>Product Name</th>
            <th>Slug</th>
            <th>SKU</th>
            <th>Image</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Action</th>

          </tr>
        </thead>
        <tbody>
          @if( count($products) > 0 )
          @foreach( $products as $val )
          <tr>
            <td> {{ $val->id }} </td>
            <td> {{ $val->category->name ?? 'No Category' }} </td>
            <td> {{ $val->product_name }} </td>
            <td> {{ $val->product_slug }} </td>
            <td> {{ $val->sku_code }} </td>
            <td>
              @if($val->product_image)
              <img src="{{ asset('uploads/product/'.$val->product_image) }}" alt="{{ $val->name }}" width="50"
                height="50"> </img>
              @else
              <img src="{{ asset('uploads/no-image-found.jpg') }}" alt="{{ $val->name }}" width="50"
                height="50"> </img>
              @endif    
            </td>
            <td> {{ $val->product_stock }} </td>
            <td>
              @php
              $statuslink = route('admin.reset-product-status', encrypt($val->id));
              @endphp
              @if($val->status ==1)
              <button type="button" class="btn btn-block btn-success btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Active</button>
              @else
              <button type="button" class="btn btn-block btn-warning btn-xs changeStatus" data-redirect-url="{{ $statuslink }}" id="status{{ $val->id }}">Inactive</button>
              @endif
              {{-- $val->status ==1 ? 'Show':'Hidden' --}}
            </td>
            <td> <a href="{{ url('admin/edit-product/'. $val->id) }}" class="btn btn-success"> Edit </a> | <a href="{{ url('admin/delete-product/'. $val->id) }}" class="btn btn-danger" onclick="return confirm('Are you want to delete this category ?');"> Delete </a>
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