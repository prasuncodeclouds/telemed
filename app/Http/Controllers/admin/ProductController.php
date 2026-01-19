<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\{Product, Category};

use Auth;
use Redirect;
use Validator;

class ProductController extends Controller
{
  public function index()
  {
    $this->data['page_title'] = 'Admin | Product';
    //$products = Product::get();
    $products = Product::with(['category' => function ($q) {
      $q->where('status', 1);
    }])->get();
    $this->data['products'] = $products;
    return view('admin.product.index', $this->data);
  }
  public function create()
  {
    //dd('test');
    $this->data['page_title'] = 'Admin | Add Product';
    $this->data['panel_title'] = 'Admin Add Product';
    $getAllCategory = Category::where('status', 1)->get();
    //dd($getAllCategory);
    $this->data['getAllCategory'] = $getAllCategory;
    return view('admin.product.create', $this->data);
  }
  public function store(Request $request)
  {
    //dd($request->all());  
    $validator = Validator::make(
      $request->all(),
      [
        'category_id'       => 'required',
        'product_name'      => 'required|string|max:200',
        'product_slug'      => 'required|string|max:200',
        'sku'               => 'required|string|max:200',
        'product_stock'     => 'required|integer|min:0',
        'description'       => 'required',
        'image'             => 'nullable|mimes:jpeg,jpg,png',
        'meta_title'        => 'nullable|string|max:200',
        'meta_description'  => 'nullable|string',
        'meta_keyword'      => 'nullable|string',
        'status'            => 'nullable'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long',
        'product_slug.max' => 'slug can be maximum :max chars long',
        'sku.max' => 'SKU can be maximum:max chars long',

      ]
    );
    if ($validator->fails()) {
      /*echo 'Failed';
      exit();*/
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $category_id = $request->category_id;
      $product_name = $request->product_name;
      $product_slug = $request->product_slug;
      $sku = $request->sku;
      $product_stock = $request->product_stock;
      $description = $request->description;
      //$slug = $request->slug;
      //$description = $request->description;

      if ($request->hasFile('image')) :
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path() . '/uploads/product', $filename);
      //$image = $filename;
      endif;
      if (!empty($filename)) {
        $image = $filename;
      } else {
        $image = "";
      }
      $meta_title = $request->meta_title;
      $meta_description = $request->meta_description;
      $meta_keyword = $request->meta_keyword;
      //$navbar_status = $request->navbar_status == true ? '1' : '0';
      //dd($navbar_status);
      $status = $request->status == true ? '1' : '0';
      $created_by = Auth::guard('admin')->user()->id;

      $product = Product::create([
        'category_id' => $category_id,
        'product_name' => $product_name,
        'product_slug' => $product_slug,
        'sku_code' => $sku,
        'product_image' => $image,
        'product_stock' => $product_stock,
        'description' => $description,
        'meta_title' => $meta_title,
        'meta_description' => $meta_description,
        'meta_keyword' => $meta_keyword,
        //'navbar_status'=>$navbar_status,
        'status' => $status,
        'created_by' => $created_by
      ]);
      if ($product != null) {

        $successMsg = 'Product Added Successfully';
        return Redirect('admin/product')
          ->withSuccess($successMsg);
      } else {
        $errMsg = array();
        $errMsg['registrationerror'] = 'Something went wrong, please try again';
        return Redirect::back()
          ->withErrors($errMsg)
          ->withInput();
      }
    }
  }
  public function edit($product_id)
  {
    $this->data['page_title'] = 'Admin | Update Product';
    $product = Product::find($product_id);
    $this->data['product'] = $product;
    $getAllCategory = Category::where('status', 1)->get();
    $this->data['getAllCategory'] = $getAllCategory;
    return view('admin.product.edit', $this->data);
  }
  public function update(Request $request, $product_id)
  {
    //dd($product_id);
    $validator = Validator::make(
      $request->all(),
      [
        'category_id'       => 'required',
        'product_name'      => 'required|string|max:200',
        'product_slug'      => 'required|string|max:200',
        'sku'               => 'required|string|max:200',
        'product_stock'     => 'required|integer|min:0',
        'description'       => 'required',
        'image'             => 'nullable|mimes:jpeg,jpg,png',
        'meta_title'        => 'nullable|string|max:200',
        'meta_description'  => 'nullable|string',
        'meta_keyword'      => 'nullable|string',
        'status'            => 'nullable'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long',
        'product_slug.max' => 'slug can be maximum :max chars long',
        'sku.max' => 'SKU can be maximum:max chars long',
      ]
    );
    if ($validator->fails()) {
      /*echo 'Failed';
      exit();*/
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $category_id = $request->category_id;
      $product_name = $request->product_name;
      $product_slug = $request->product_slug;
      $sku = $request->sku;
      $product_stock = $request->product_stock;
      $description = $request->description;
      $product_old_image = $request->product_old_image;

      if ($request->hasFile('image')) :
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path() . '/uploads/product', $filename);
      //$image = $filename;
      endif;
      if (!empty($filename) && File::exists(public_path("uploads/product/" . $product_old_image))) {
        //$file_path = public_path().'/uploads/category/'.$category_old_image;
        File::delete(public_path("uploads/product/" . $product_old_image));
      }

      if (!empty($filename)) {
        $image = $filename;
        //dd($image);
      } else {
        $image = $product_old_image;
      }
      $meta_title = $request->meta_title;
      $meta_description = $request->meta_description;
      $meta_keyword = $request->meta_keyword;
      //$navbar_status = $request->navbar_status == true ? '1' : '0';
      //dd($navbar_status);
      $status = $request->status == true ? '1' : '0';
      $updated_by = Auth::guard('admin')->user()->id;

      $productUpdate = Product::where('id', $product_id)->update([
        'category_id' => $category_id,
        'product_name' => $product_name,
        'product_slug' => $product_slug,
        'sku_code' => $sku,
        'product_image' => $image,
        'product_stock' => $product_stock,
        'description' => $description,
        'meta_title' => $meta_title,
        'meta_description' => $meta_description,
        'meta_keyword' => $meta_keyword,
        'status' => $status,
        'created_by' => $updated_by
      ]);
      if ($productUpdate != null) {

        $successMsg = 'Product Update Successfully';
        return Redirect('admin/product')
          ->withSuccess($successMsg);
      } else {
        $errMsg = array();
        $errMsg['registrationerror'] = 'Something went wrong, please try again';
        return Redirect::back()
          ->withErrors($errMsg)
          ->withInput();
      }
    }
  }
  public function delete($product_id)
  {
    Product::find($product_id)->delete();
    $successMsg = "Product deleted successfully!";
    return Redirect::back()
      ->withSuccess($successMsg);
  }
  public function resetProductStatus(Request $request)
  {
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong.Please try again later.";

    $productId = decrypt($request->encryptCode); // get user-id After Decrypt with salt key.
    //dd($productId);
    $productObj = Product::findOrFail($productId);
    $updateStatus = $productObj->status == '1' ? '0' : '1';
    $productObj->status = $updateStatus;
    //$userObj->updated_at = Carbon::now();
    //$userObj->updated_by = Auth::guard('admin')->user()->id;
    $saveResponse = $productObj->save();
    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Succressfuuly changed status.";
    }
    return $response;
  }
}
