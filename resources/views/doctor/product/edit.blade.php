@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Update Product</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Update Product</li>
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

        <form method="POST" action="{{ route('admin.update.put.product',$product->id ) }}"
          enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label>Category</label>
            <select name="category_id" id="category_id" required class="form-control">
              <option value="">Select Category</option>
              @foreach($getAllCategory as $val)
              <option value="{{ $val->id }}" @if($val->id==$product->category_id) selected @endif>{{$val->name}}</option>
              @endforeach
            </select>
            <span style="color:red;">{{ $errors->first('usertype') }}</span>
          </div>
          <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="product_name" value="{{ $product->product_name }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('product_name') }}</span>
          </div>
          <div class="mb-3">
            <label>Product Slug</label>
            <input type="text" name="product_slug" value="{{ $product->product_slug }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('product_slug') }}</span>
          </div>
          <div class="mb-3">
            <label>SKU</label>
            <input type="text" name="sku" value="{{ $product->sku_code }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('sku') }}</span>
          </div>
          <div class="mb-3">
            <label>Product Stock</label>
            <input type="number" name="product_stock" value="{{ $product->product_stock }}" required class="form-control" />
            <span style="color:red;">{{ $errors->first('product_stock') }}</span>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" required>{{ $product->description }}</textarea>
            <span style="color:red;">{{ $errors->first('description') }}</span>
          </div>
          <div class="mb-3">
            @if($product->product_image)
            <img src="{{ asset('uploads/product/'.$product->product_image) }}" alt="{{ $product->product_name }}" width="100"
              height="100"> </img>
            @else
            <img src="{{ asset('uploads/no-image-found.jpg') }}" alt="{{ $product->product_name }}" width="100"
              height="100"> </img>
            @endif
            <br />
            <label>Product Image</label>
            <input type="file" name="image" class="form-control" />
            <input type="hidden" name="product_old_image" id="product_old_image" value="{{ $product->product_image }}">
          </div>

          <h6>SEO Tags</h6>
          <div class="mb-3">
            <label>Meta Title</label>
            <input type="text" name="meta_title" value="{{ $product->meta_title }}" class="form-control" />
          </div>

          <div class="mb-3">
            <label>Meta Description</label>
            <textarea name="meta_description" rows="3" class="form-control"> {{ $product->meta_description }}
            </textarea>
          </div>

          <div class="mb-3">
            <label>Meta Keywords</label>
            <textarea name="meta_keyword" rows="3" class="form-control">{{ $product->meta_keyword }}</textarea>
          </div>

          <h6>Status Mode</h6>
          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Status</label>
              <input type="checkbox" name="status" value="1" @if($product->status==1) checked @endif />
            </div>
            <div class="col-md-6">
              <input type="submit" class="btn btn-primary" name="update_product" value="Update Product" />
            </div>
          </div>
        </form>

      </div>


    </div>

  </div>
</div>

@endsection