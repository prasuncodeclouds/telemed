<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, PasswordReset, Todo};

use Auth;
use Redirect;
use Validator;
use Hash;

class AdminController extends Controller
{
  public function index(Request $request)
  {
    //dd('test');
    $this->data['page_title'] = 'Control Panel:Login';
    $this->data['panel_title'] = 'Control Panel:Login';
    if (Auth::guard('admin')->check()) {
      //dd('check authorization');
      // If admin is logged in, redirect him to dashboard page //
      return \Redirect::route('admin.dashboard');
    } else {
      return view('admin.login.admin_login', $this->data);
    }
  }
  public function verifylogin(Request $request)
  {
    //dd('test');
    if (Auth::guard('admin')->check()) {
      //dd('check authorization1');
      // If admin is logged in, redirect him/her to dashboard page //
      return Redirect::Route('admin.dashboard');
    } else {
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
            return Redirect::route('admin.login')->withErrors($Validator);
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
            )->where('role', 'admin')->count();

            //dd($userExists);

            if ($userExists > 0) {
              // if user exists, check the password
              $auth = auth()->guard('admin')->attempt([
                'email' => $email,
                'password' => $password,
              ], $rememberMe);

              if ($auth) {
                return Redirect::Route('admin.dashboard');
              } else {
                $request->session()->flash('error', 'Invalid Password');
                return Redirect::Route('admin.login');
              }
            } else {
              $request->session()->flash('error', 'You are not an authorized user');
              return Redirect::Route('admin.login');
            }
          }
        }
      } catch (Exception $e) {
        return Redirect::Route('admin.login')->with('error', $e->getMessage());
      }
    }
  }
  public function dashboardView()
  {
    $this->data['page_title'] = 'Admin | Dashboard';
    $this->data['panel_title'] = 'Admin Dashboard';

    // $this->data['total_branch'] = Branch::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();
    // $this->data['total_tender'] = Tender::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();

    $this->data['total_user'] = User::get()->count();
    $loginUserId = Auth::guard('admin')->user()->id;
    //dd($loginUserId);
    //Auth::guard('admin')->user();
    //dd(Auth::guard('admin')->user());
    //$this->data['total_task_logedin_user'] = Todo::where('user_id', '=', $loginUserId)->count();

    return view('admin.dashboard.index', $this->data);
  }
  public function logout()
  {
    //dd('test logout');
    if (Auth::guard('admin')->logout()) {
      return Redirect::Route('admin.login');
    } else {
      return Redirect::Route('admin.dashboard');
    }
  }
  public function showChangePasswordForm()
  {
    $this->data['page_title'] = 'Admin | Change Password';
    $this->data['panel_title'] = 'Change Password';
    return view('admin.dashboard.changepassword', $this->data);
  }
  public function changePassword(Request $request)
  {
    //dd($request->all());
    //dd(Hash::make($request->get('current_password')));
    if (!(Hash::check($request->get('current_password'), Auth::guard('admin')->user()->password))) {
      // The passwords matches
      return redirect()->back()->with("error", "Your current password does not matches with the password you provided. Please try again.");
    } else {
      try {

        $validationCondition = [
          'new_password' => 'required',
          'confirm_password' => 'required|same:new_password',
        ];

        $validationMessages = array(
          'new_password.required' => 'New Password is required.',
          'confirm_password.required' => 'Confirm Password is required.',
          'confirm_password.same' => 'Confirm Password should be same as new password.',
        );

        $Validator = Validator::make($request->all(), $validationCondition, $validationMessages);
        if ($Validator->fails()) {
          // If validation error occurs, load the error listing
          return redirect()->back()->withErrors($Validator);
        } else {
          $user = User::findOrFail(Auth::guard('admin')->user()->id);
          $user->password = Hash::make($request->new_password);
          $saveResposne = $user->save();
          if ($saveResposne == true) {
            return redirect()->back()->with("success", "Password changed successfully !");
          } else {
            return redirect()->back()->with("error", "Password changed successfully !");
          }
        }
      } catch (Exception $e) {
        return Redirect::Route('admin.changePassword')->with('error', $e->getMessage());
      }
    }
  }
}
