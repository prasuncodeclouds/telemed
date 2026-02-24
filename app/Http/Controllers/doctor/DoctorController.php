<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Order, Question, Medicine};

use Auth;
use Redirect;
use Validator;
use Hash;

class DoctorController extends Controller
{
  private $data = [];
  public function index(Request $request)
  {
    //dd('test doctor');
    $this->data['page_title'] = 'Control Panel:Login';
    $this->data['panel_title'] = 'Control Panel:Login';
    if (Auth::guard('doctor')->check()) {
      //dd('check authorization');
      // If admin is logged in, redirect him to dashboard page //
      return \Redirect::route('doctor.dashboard');
    } else {
      return view('doctor.login.doctor_login', $this->data);
    }
  }
  public function verifylogin(Request $request)
  {
    //dd('test verify doctor');
    if (Auth::guard('doctor')->check()) {
      //dd('check authorization1');
      // If admin is logged in, redirect him/her to dashboard page //
      return Redirect::Route('doctor.dashboard');
    } else {
      //dd('test doctor');
      try {
        if ($request->isMethod('post')) {
          // Checking validation
          $validationCondition = array(
            'email' => 'required',
            'password' => 'required',
          );
          $Validator = Validator::make($request->all(), $validationCondition);

          if ($Validator->fails()) {
            // If validation error occurs, load the error listing
            return Redirect::route('doctor.login')->withErrors($Validator);
          } else {
            $rememberMe = false; // set default boolean value for remember me

            if ($request->input('remember_me')) // if user checked remember me
              $rememberMe = true; // set user value

            $email = $request->input('email');
            $password = $request->input('password');

            /* Check if user with same email exists, who is:-
                    1. Blocked or Not
                      */
            $userExists = User::where(
              array(
                'email' => $email,
                'status' => 'active',
              )
            )->where('role', 'doctor')->count();

            //dd($userExists);

            if ($userExists > 0) {
              // if user exists, check the password
              $auth = auth()->guard('doctor')->attempt([
                'email' => $email,
                'password' => $password,
              ], $rememberMe);
              //dd($auth);
              if ($auth) {
                return Redirect::Route('doctor.dashboard');
              } else {
                $request->session()->flash('error', 'Invalid Password');
                return Redirect::Route('doctor.login');
              }
            } else {
              $request->session()->flash('error', 'You are not an authorized user');
              return Redirect::Route('doctor.login');
            }
          }
        }
      } catch (Exception $e) {
        return Redirect::Route('doctor.login')->with('error', $e->getMessage());
      }
    }
  }
  public function dashboardView()
  {
    $this->data['page_title'] = 'Doctor | Dashboard';
    $this->data['panel_title'] = 'Doctor Dashboard';

    // $this->data['total_branch'] = Branch::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();
    // $this->data['total_tender'] = Tender::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();

    $this->data['total_user'] = User::get()->count();
    $loginUserId = Auth::guard('doctor')->user()->id;
    //dd($loginUserId);
    //Auth::guard('admin')->user();
    //dd(Auth::guard('admin')->user());
    //$this->data['total_task_logedin_user'] = Todo::where('user_id', '=', $loginUserId)->count();

    return view('doctor.dashboard.index', $this->data);
  }
  public function logout()
  {
    //dd('test logout');
    if (Auth::guard('doctor')->logout()) {
      return Redirect::Route('doctor.login');
    } else {
      return Redirect::Route('doctor.dashboard');
    }
  }
  public function doctorApproval()
  {
    $this->data['page_title'] = 'Doctor | Doctor Approval';
    $this->data['panel_title'] = 'Doctor Approval';
    $loginUserId = Auth::guard('doctor')->user()->id;
    //dd($loginUserId);
    $this->data['orders'] = Order::with('patient')->where('doctor_id', $loginUserId)->get();
    //dd($this->data['orders']);
    return view('doctor.doctorApproval.index', $this->data);
  }
  public function changeApprovedStatus(Request $request)
  {
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong. Please try again later.";

    $approvalId = decrypt($request->encryptCode);
    //dd($approvalId);
    $orderObj = Order::findOrFail($approvalId);
    $updateStatus = $orderObj->doctor_approval == 'pending' ? 'approved' : 'pending';
    $orderObj->doctor_approval = $updateStatus;
    $saveResponse = $orderObj->save();
    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Approval status changed successfully.";
    }

    return $response;
  }
}
