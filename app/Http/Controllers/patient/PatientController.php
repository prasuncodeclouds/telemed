<?php

namespace App\Http\Controllers\patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User,Questionnaire,Question,PatientQuestionAnswer};

use Auth;
use Redirect;
use Validator;
use Hash;

class PatientController extends Controller
{
  private $data = [];
  public function index(Request $request)
  {
    //dd('test patient');
    $this->data['page_title'] = 'Control Panel:Login';
    $this->data['panel_title'] = 'Control Panel:Login';
    if (Auth::guard('patient')->check()) {
      //dd('check authorization');
      // If admin is logged in, redirect him to dashboard page //
      return \Redirect::route('patient.dashboard');
    } else {
      return view('patient.login.patient_login', $this->data);
    }
  }
  public function verifylogin(Request $request)
  {
    //dd('test verify patient');
    if (Auth::guard('patient')->check()) {
      //dd('check authorization1');
      // If admin is logged in, redirect him/her to dashboard page //
      return Redirect::Route('patient.dashboard');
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
            return Redirect::route('patient.login')->withErrors($Validator);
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
            )->where('role', 'patient')->count();

            //dd($userExists);

            if ($userExists > 0) {
              // if user exists, check the password
              $auth = auth()->guard('patient')->attempt([
                'email' => $email,
                'password' => $password,
              ], $rememberMe);
              //dd($auth);
              if ($auth) {
                return Redirect::Route('patient.dashboard');
              } else {
                $request->session()->flash('error', 'Invalid Password');
                return Redirect::Route('patient.login');
              }
            } else {
              $request->session()->flash('error', 'You are not an authorized user');
              return Redirect::Route('patient.login');
            }
          }
        }
      } catch (Exception $e) {
        return Redirect::Route('patient.login')->with('error', $e->getMessage());
      }
    }
  }
  public function dashboardView()
  {
    $this->data['page_title'] = 'Patient | Dashboard';
    $this->data['panel_title'] = 'Patient Dashboard';

    // $this->data['total_branch'] = Branch::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();
    // $this->data['total_tender'] = Tender::where('is_deleted', '=', '0')
    //   ->get()
    //   ->count();

    $this->data['total_user'] = User::get()->count();
    $loginUserId = Auth::guard('patient')->user()->id;
    //dd($loginUserId);
    //Auth::guard('admin')->user();
    //dd(Auth::guard('admin')->user());
    //$this->data['total_task_logedin_user'] = Todo::where('user_id', '=', $loginUserId)->count();

    return view('patient.dashboard.index', $this->data);
  }
  public function logout()
  {
    //dd('test logout');
    if (Auth::guard('patient')->logout()) {
      return Redirect::Route('patient.login');
    } else {
      return Redirect::Route('patient.dashboard');
    }
  }
  public function questionnaire()
  {
    $this->data['page_title'] = 'Patient | Questionnaire';
    $this->data['panel_title'] = 'Patient Questionnaire';
    $this->data['questionnaire'] = Questionnaire::get();

    return view('patient.questionnaire.index', $this->data);
  }
  public function questionnairePost(Request $request)
  {
    //dd($request->all());
    $request->validate([
        'questionnaire_id' => 'required|exists:questionnaires,id',
    ]);

    $questionnaire = Questionnaire::findOrFail($request->questionnaire_id);

    // dd([
    //     'questionnaire_id' => $questionnaire->id,
    //     'questionnaire' => $questionnaire->title,
    // ]);
    $loginUserId = Auth::guard('patient')->user()->id;
    PatientQuestionAnswer::create([
        'patient_id' => $loginUserId,
        'questionarie_id' => $questionnaire->id,
        'questionarie' => $questionnaire->title,
    ]);
    return redirect()->route('patient.question')
        ->with('success', 'Questionnaire started successfully.');
  }
  public function question(Request $request)
  {
    $this->data['page_title'] = 'Patient | Question';
    $this->data['panel_title'] = 'Patient Question';

    $loginUserId = Auth::guard('patient')->user()->id;
    $lastQuestionnaireId = PatientQuestionAnswer::where('patient_id', $loginUserId)
    ->orderBy('created_at', 'desc')
    ->first()
    ?->questionarie_id;
    //dd($lastQuestionnaireId);
    $this->data['questions'] = Question::where('questionnaire_id', $lastQuestionnaireId)
    ->orderBy('step_order', 'asc')
    ->get();
    //dd($this->data['questions']);
    return view('patient.question.index', $this->data);
  }   
}
