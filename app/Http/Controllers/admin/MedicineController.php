<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{MedicineCategory, User, Medicine};
use Auth;
use Redirect;
use Validator;

class MedicineController extends Controller
{
  private $data = [];

  public function index()
  {
    $this->data['page_title'] = 'Admin | Medicines';
    $medicines = Medicine::with(['partner', 'category'])->get();
    $this->data['medicines'] = $medicines;
    return view('admin.medicine.index', $this->data);
  }

  public function create()
  {
    $this->data['page_title'] = 'Admin | Add Medicine';
    $this->data['panel_title'] = 'Admin Add Medicine';
    $medicinePartners = User::where('status', 'active')->where('role', 'medicine_partner')->get();
    $medicineCategories = MedicineCategory::where('status', 'active')->get();
    $this->data['medicinePartners'] = $medicinePartners;
    $this->data['medicineCategories'] = $medicineCategories;
    return view('admin.medicine.create', $this->data);
  }

  public function store(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'medicine_partner_id' => 'required|exists:users,id',
        'category_id'         => 'required|exists:medicine_categories,id',
        'name'                => 'required|string|max:200',
        'dosage'              => 'required|string|max:100',
        'price'               => 'required|numeric|min:0',
        'status'              => 'nullable'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long',
        'dosage.max' => 'dosage can be maximum :max chars long',
        'price.numeric' => 'price must be a valid number',
        'price.min' => 'price must be greater than 0'
      ]
    );

    if ($validator->fails()) {
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $medicine = Medicine::create([
        'medicine_partner_id' => $request->medicine_partner_id,
        'category_id' => $request->category_id,
        'name' => $request->name,
        'dosage' => $request->dosage,
        'price' => $request->price,
        'status' => 'active'
      ]);

      if ($medicine != null) {
        $successMsg = 'Medicine Added Successfully';
        return Redirect('admin/medicine')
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

  public function edit($medicine_id)
  {
    //dd($medicine_id);
    $this->data['page_title'] = 'Admin | Update Medicine';
    $this->data['panel_title'] = 'Admin Update Medicine';
    $medicinePartners = User::where('status', 'active')->where('role', 'medicine_partner')->get();
    //$medicineCategories = MedicineCategory::where('status', 'active')->get();
    //dd($medicineCategories);
    $medicine = Medicine::find($medicine_id);
    //dd($medicine);
    $medicinePartnerId = $medicine->medicine_partner_id;
    //dd($medicinePartnerId);
    $medicineCategories = MedicineCategory::where('status', 'active')
      ->where('user_id', $medicinePartnerId)
      ->get();
    $this->data['medicinePartners'] = $medicinePartners;
    $this->data['medicineCategories'] = $medicineCategories;
    $this->data['medicine'] = $medicine;
    return view('admin.medicine.edit', $this->data);
  }

  public function update(Request $request, $medicine_id)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'medicine_partner_id' => 'required|exists:users,id',
        'category_id'         => 'required|exists:medicine_categories,id',
        'name'                => 'required|string|max:200',
        'dosage'              => 'required|string|max:100',
        'price'               => 'required|numeric|min:0'
      ],
      [
        'required' => 'The :attribute field is required',
        'name.max' => 'name can be maximum :max chars long',
        'dosage.max' => 'dosage can be maximum :max chars long',
        'price.numeric' => 'price must be a valid number',
        'price.min' => 'price must be greater than 0'
      ]
    );

    if ($validator->fails()) {
      return Redirect::back()
        ->withErrors($validator)
        ->withInput();
    } else {
      $medicineUpdate = Medicine::where('id', $medicine_id)->update([
        'medicine_partner_id' => $request->medicine_partner_id,
        'category_id' => $request->category_id,
        'name' => $request->name,
        'dosage' => $request->dosage,
        'price' => $request->price
      ]);

      if ($medicineUpdate != null) {
        $successMsg = 'Medicine Updated Successfully';
        return Redirect('admin/medicine')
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

  public function delete($medicine_id)
  {
    Medicine::find($medicine_id)->delete();
    $successMsg = "Medicine Deleted Successfully!";
    return Redirect::back()
      ->withSuccess($successMsg);
  }

  public function resetMedicineStatus(Request $request)
  {
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong. Please try again later.";

    $medicineId = decrypt($request->encryptCode);
    $medicineObj = Medicine::findOrFail($medicineId);
    $updateStatus = $medicineObj->status == 'active' ? 'inactive' : 'active';
    $medicineObj->status = $updateStatus;
    $saveResponse = $medicineObj->save();

    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Status changed successfully.";
    }

    return $response;
  }

  public function getMedicineCategories($partner_id)
  {
    $medicineCategories = MedicineCategory::where('status', 'active')
      ->where('user_id', $partner_id)
      ->get(['id', 'name']);
    
    return response()->json([
      'success' => true,
      'categories' => $medicineCategories
    ]);
  }
}
