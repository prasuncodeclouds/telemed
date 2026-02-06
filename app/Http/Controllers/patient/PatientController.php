<?php

namespace App\Http\Controllers\patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Questionnaire, Question,Answer, PatientQuestionAnswer};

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
      return \Redirect::route('patient.basicQuestion');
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
      return Redirect::Route('patient.basicQuestion');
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
                return Redirect::Route('patient.basicQuestion');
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
  public function basicQuestion(){
    $this->data['page_title'] = 'Patient | Basic Question';
    $this->data['panel_title'] = 'Patient Basic Question';

    return view('patient.basic_question.index', $this->data);
  }
  public function basicQuestionPost(Request $request)
  {
    $request->validate([
      'gender' => 'required|in:male,female',
      'age' => 'required|integer|min:1|max:120',
      'weight' => 'required|numeric|min:1|max:999.99',
      'height' => 'required|numeric|min:1|max:999.99',
    ]);

    $loginUserId = Auth::guard('patient')->user()->id;

    PatientQuestionAnswer::create([
      'patient_id' => $loginUserId,
      'gender' => $request->gender,
      'age' => $request->age,
      'weight' => $request->weight,
      'height' => $request->height,
    ]);

    return redirect()->route('patient.questionnaire')
      ->with('success', 'Basic details saved successfully.');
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
    // PatientQuestionAnswer::create([
    //   'patient_id' => $loginUserId,
    //   'questionarie_id' => $questionnaire->id,
    //   'questionarie' => $questionnaire->title,
    // ]);
    PatientQuestionAnswer::where('patient_id', $loginUserId)
      ->orderBy('created_at', 'desc')
      ->first()
      ?->update([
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
  public function questionPost(Request $request)
  {
    //dd($request->all());
    $request->validate([
      'question_id' => 'required|exists:questions,id',
    ]);

    $loginUserId = Auth::guard('patient')->user()->id;
    $lastQuestionAnswerId = PatientQuestionAnswer::where('patient_id', $loginUserId)
      ->orderBy('created_at', 'desc')
      ->first()
      ?->id;
    //dd($lastQuestionAnswerId);  
    if (!$lastQuestionAnswerId) {
      return redirect()->route('patient.questionnaire')
        ->with('error', 'Please start a questionnaire first.');
    }

    $question = Question::findOrFail($request->question_id);
    //dd($question);
    
    $payload = [
      'question_id' => $question->id,
      'question' => $question->question_text,
    ];

    PatientQuestionAnswer::where('id', $lastQuestionAnswerId)
      ->where('patient_id', $loginUserId)
      ->update($payload);

    return redirect()->route('patient.answer')
      ->with('success', 'Question saved successfully.');
  }
  public function answer(Request $request)
  {
    $this->data['page_title'] = 'Patient | Answer';
    $this->data['panel_title'] = 'Patient Answer';

    $loginUserId = Auth::guard('patient')->user()->id;
    $lastQuestionId = PatientQuestionAnswer::where('patient_id', $loginUserId)
      ->orderBy('created_at', 'desc')
      ->first()
      ?->question_id;
    //dd($lastQuestionId);
    $this->data['answers'] = Answer::where('question_id', $lastQuestionId)
      ->orderBy('created_at', 'asc')
      ->get();
    //dd($this->data['answers']);
    return view('patient.answer.index', $this->data);
  }
  public function answerPost(Request $request)
  {
    $request->validate([
      'answer_id' => 'required|exists:answers,id',
    ]);

    $loginUserId = Auth::guard('patient')->user()->id;
    $lastQuestionAnswer = PatientQuestionAnswer::where('patient_id', $loginUserId)
      ->orderBy('created_at', 'desc')
      ->first();

    if (!$lastQuestionAnswer) {
      return redirect()->route('patient.basicQuestion')
        ->with('error', 'Please fill basic details first.');
    }

    if (!$lastQuestionAnswer->question_id) {
      return redirect()->route('patient.question')
        ->with('error', 'Please select a question first.');
    }

    $answer = Answer::findOrFail($request->answer_id);
    if ($answer->question_id !== $lastQuestionAnswer->question_id) {
      return redirect()->route('patient.answer')
        ->with('error', 'Invalid answer for the selected question.');
    }

    $payload = [
      'answers_id' => $answer->id,
      'answers' => $answer->answer_text,
    ];

    PatientQuestionAnswer::where('id', $lastQuestionAnswer->id)
      ->where('patient_id', $loginUserId)
      ->update($payload);

    return redirect()->route('patient.dashboard')
      ->with('success', 'Answer saved successfully.');
  }
}
