<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\File;
use App\Models\{MedicineCategory, User, MedicinePartner};
use Auth;
use Redirect;
use Validator;

class MedicineCategoryController extends Controller
{
  public function index()
  {
    $this->data['page_title'] = 'Admin | Medicine Category';
    $medicineCategory = MedicineCategory::with('user')->get();
    $this->data['medicineCategory'] = $medicineCategory;
    return view('admin.medicine-category.index', $this->data);
  }
  public function create()
  {
    //dd('test');
    $this->data['page_title'] = 'Admin | Add Medicine Category';
    $this->data['panel_title'] = 'Admin Add Medicine Category';
    $medicinePartners = User::where('status', 'active')->where('role', 'medicine_partner')->get();
    $this->data['medicinePartners'] = $medicinePartners;
    return view('admin.medicine-category.create', $this->data);
  }
  public function store(Request $request)
  {
    //dd($request->all());  
    $validator = Validator::make(
      $request->all(),
      [
        'medicine_partner_id' => 'required',
        'name'                => 'required|string|max:200',
        'status'              => 'nullable'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long',
      ]
    );
    if ($validator->fails()) {
      /*echo 'Failed';
      exit();*/
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $medicine_partner_id = $request->medicine_partner_id;
      $name = $request->name;
      //$user = auth('admin')->user();
      //dd($user);
      $medicineCategory = MedicineCategory::create([
        'user_id' => $medicine_partner_id,
        'name' => $name
      ]);
      if ($medicineCategory != null) {
        $successMsg = 'Medicine Category Added Successfully';
        return Redirect('admin/medicine-category')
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
  public function edit($medicine_category_id)
  {
    //dd($medicine_category_id);
    $this->data['page_title'] = 'Admin | Update Medicine Category';
    $medicinePartners = User::where('status', 'active')->where('role', 'medicine_partner')->get();
    $this->data['medicinePartners'] = $medicinePartners;
    $medicineCategory = MedicineCategory::find($medicine_category_id);
    $this->data['medicineCategory'] = $medicineCategory;
    return view('admin.medicine-category.edit', $this->data);
  }
  public function update(Request $request, $medicine_category_id)
  {
    //dd($medicine_category_id);
    $validator = Validator::make(
      $request->all(),
      [
        'medicine_partner_id' => 'required',
        'name'                => 'required|string|max:200'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long'
      ]
    );
    if ($validator->fails()) {
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $medicine_partner_id = $request->medicine_partner_id;
      $name = $request->name;

      $categoryUpdate = MedicineCategory::where('id', $medicine_category_id)->update([
        'user_id' => $medicine_partner_id,
        'name' => $name
      ]);
      if ($categoryUpdate != null) {
        $successMsg = 'Medicine Category Updated Successfully';
        return Redirect('admin/medicine-category')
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
  public function delete($category_id)
  {
    // $deleted_by = Auth::guard('admin')->user()->id;
    // $deleteCategory = Category::where('id', $category_id)->update([
    //   'is_deleted' =>'1',
    //   'deteted_by'=>$deleted_by
    // ]); 
    MedicineCategory::find($category_id)->delete();
    $successMsg = "Medicine Category Deleted Successfully!";
    return Redirect::back()
      ->withSuccess($successMsg);
  }
  public function resetMedicineCategoryStatus(Request $request)
  {
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong.Please try again later.";

    $categoryId = decrypt($request->encryptCode); // get user-id After Decrypt with salt key.
    //dd($categoryId);
    $medicineCategoryObj = MedicineCategory::findOrFail($categoryId);
    $updateStatus = $medicineCategoryObj->status == 'active' ? 'inactive' : 'active';
    $medicineCategoryObj->status = $updateStatus;
    //$userObj->updated_at = Carbon::now();
    //$userObj->updated_by = Auth::guard('admin')->user()->id;
    $saveResponse = $medicineCategoryObj->save();
    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Succressfuuly changed status.";
    }
    return $response;
  }
}
