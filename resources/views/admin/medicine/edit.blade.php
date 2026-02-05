@extends('admin.layouts.after-login-layout')
@section('unique-content')
<div class="container-fluid px-4">
  <h1 class="mt-4">Update Medicine</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Update Medicine</li>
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

        <form method="POST" action="{{ route('admin.update.put.medicine', $medicine->id) }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          
          <div class="mb-3">
            <label>Medicine Partner Name</label>
            <select name="medicine_partner_id" id="medicine_partner_id" class="form-control" required>
              <option value="">--Select Medicine Partner--</option>
              @foreach($medicinePartners as $partner)
              <option value="{{ $partner->id }}" @if($medicine->medicine_partner_id == $partner->id) selected @endif>{{ $partner->name }}</option>
              @endforeach
            </select>
            <span style="color:red;">{{ $errors->first('medicine_partner_id') }}</span>
          </div>

          <div class="mb-3">
            <label>Medicine Category</label>
            <select name="category_id" id="category_id" class="form-control" required data-selected="{{ $medicine->category_id }}">
              <option value="">--Select Medicine Category--</option>
              @foreach($medicineCategories as $category)
              <option value="{{ $category->id }}" @if($medicine->category_id == $category->id) selected @endif>{{ $category->name }}</option>
              @endforeach
            </select>
            <span style="color:red;">{{ $errors->first('category_id') }}</span>
          </div>

          <div class="mb-3">
            <label>Medicine Name</label>
            <input type="text" name="name" value="{{ $medicine->name }}" required class="form-control" placeholder="Enter medicine name" />
            <span style="color:red;">{{ $errors->first('name') }}</span>
          </div>

          <div class="mb-3">
            <label>Dosage</label>
            <input type="text" name="dosage" value="{{ $medicine->dosage }}" required class="form-control" placeholder="e.g., 500mg, 10ml" />
            <span style="color:red;">{{ $errors->first('dosage') }}</span>
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $medicine->price }}" required class="form-control" step="0.01" min="0" placeholder="Enter price" />
            <span style="color:red;">{{ $errors->first('price') }}</span>
          </div>

          <div class="row">
            <div class="col-md-6">
              <input type="submit" class="btn btn-primary" value="Update Medicine" />
              <a href="{{ route('admin.medicine') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
<script>
// $(document).ready(function() {
//   $('#medicine_partner_id').change(function() {
//     var partnerId = $(this).val();
    
//     if (partnerId) {
//       $.ajax({
//         url: "{{-- route('admin.get-medicine-categories', '') --}}" + '/' + partnerId,
//         type: 'GET',
//         dataType: 'json',
//         success: function(response) {
//           if (response.success) {
//             var categorySelect = $('#category_id');
//             var selectedCategoryId = categorySelect.data('selected');
//             categorySelect.empty();
//             categorySelect.append('<option value="">--Select Medicine Category--</option>');
            
//             $.each(response.categories, function(key, category) {
//               var isSelected = selectedCategoryId == category.id ? 'selected' : '';
//               categorySelect.append('<option value="' + category.id + '" ' + isSelected + '>' + category.name + '</option>');
//             });
//           }
//         },
//         error: function(error) {
//           console.log('Error:', error);
//           alert('Error loading categories. Please try again.');
//         }
//       });
//     } else {
//       $('#category_id').empty().append('<option value="">--Select Medicine Category--</option>');
//     }
//   });
// });
$('#medicine_partner_id').change(function () {
    var partnerId = $(this).val();

    if (partnerId) {
        $.ajax({
            url: "/admin/get-medicine-categories/" + partnerId,
            type: "GET",
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    var categorySelect = $('#category_id');
                    categorySelect.empty();
                    categorySelect.append('<option value="">--Select Medicine Category--</option>');

                    $.each(response.categories, function (key, category) {
                        categorySelect.append(
                            '<option value="' + category.id + '">' + category.name + '</option>'
                        );
                    });
                }
            }
        });
    }
});
</script>
@endsection