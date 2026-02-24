<?php

namespace App\Http\Controllers\patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Questionnaire, Question,Answer, PatientQuestionAnswer, Medicine, Order, OrderItem};
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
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

    return redirect()->route('patient.medicine')
      ->with('success', 'Answer saved successfully.');
  }
  public function medicine(Request $request)
  {
    $medicines = Medicine::all(); // fetch all medicines
    $page_title = 'Medicines';
    return view('patient.medicine.index', compact('medicines', 'page_title'));
  }
  public function checkout(Medicine $medicine)
  {
    $page_title = 'Checkout';
    return view('patient.medicine.checkout', compact('medicine', 'page_title'));
  }
  public function submit(Request $request)
  {
    //dd($request->all());
    //echo $request->product_id;//die;
    $request->validate([
      //'product_key'    => 'required',
      'ship_fname'     => 'required',
      'ship_lname'     => 'required',
      'email'          => 'required|email',
      'ship_address1'  => 'required',
      'ship_city'      => 'required',
      'ship_state'     => 'required',
      'ship_country'   => 'required',
      'ship_zipcode'   => 'required',
      'card_number'    => 'required',
      'card_exp_month' => 'required|numeric',
      'card_exp_year'  => 'required|numeric',
      'card_cvv'       => 'required|numeric',
    ]);


    // Get product from config
    $products = config('products');
    $productId = (int) $request->product_id;
    //dd($products);
    $product = $products[$productId] ?? null;
    //print_r( $product);die;
    // abort_unless($product, 400);
    //dd($products);
    // -----------------------
    // STEP 1: CREATE ORDER
    // -----------------------
    $orderPayload = [
      "connection_id" => config('services.vrio.connection_id'),
      "campaign_id"   => config('services.vrio.campaign_id'),
      "email"         => $request->email,
      "phone"         => auth()->guard('patient')->user()->phone ?? '0000000000',
      "ip_address"    => $request->ip(),
      "user_agent"    => $request->userAgent(),
      "offers"        => [
        [
          "offer_id" => $product['offer_id'],
          "order_offer_quantity" => 1
        ]
      ],
      "bill_fname"    => $request->ship_fname,
      "bill_lname"    => $request->ship_lname,
      "bill_address1" => $request->ship_address1,
      "bill_city"     => $request->ship_city,
      "bill_state"    => $request->ship_state,
      "bill_zipcode"  => $request->ship_zipcode,
      "bill_country"  => strtoupper($request->ship_country),
      "ship_fname"    => $request->ship_fname,
      "ship_lname"    => $request->ship_lname,
      "ship_address1" => $request->ship_address1,
      "ship_city"     => $request->ship_city,
      "ship_state"    => $request->ship_state,
      "ship_zipcode"  => $request->ship_zipcode,
      "ship_country"  => strtoupper($request->ship_country),
      "same_address"  => true,
    ];

    //dd($orderPayload);

    $orderResponse = Http::withHeaders([
      'X-Api-Key' => config('services.vrio.key'),
    ])->post(config('services.vrio.url'), $orderPayload);

    $order = $orderResponse->json();

    //dd($order);

    if (empty($order['order_id'])) {
      return back()->with('error', $order['message'] ?? json_encode($order));
    }

    $orderId = $order['order_id'];

    // -----------------------
    // STEP 2: PROCESS PAYMENT
    // -----------------------
    $paymentPayload = [
      "payment_method_id" => 5, // Visa
      "card_type_id"      => 1,
      "card_number"       => $request->card_number,
      "card_exp_month"    => (int) $request->card_exp_month,
      "card_exp_year"     => (int) $request->card_exp_year,
      "card_cvv"          => $request->card_cvv,
    ];

    $paymentResponse = Http::withHeaders([
      'X-Api-Key' => config('services.vrio.key'),
    ])->post(config('services.vrio.url') . "/$orderId/process", $paymentPayload);

    $payment = $paymentResponse->json();

    //dd($payment);

    if (!isset($payment['response_code'])) {
      return back()->with('error', 'Invalid payment response: ' . json_encode($payment));
    }
    $medicine = Medicine::findOrFail($request->product_id);
    DB::transaction(function () use ($payment, $request) {

      // Create Order
      $order = Order::create([
        'patient_id'     => Auth::guard('patient')->id(),          // logged-in patient
        'doctor_id'      => 2,                 // or assign if exists
        'total_amount'   => $payment['transaction_total'],     // server price
        'payment_status' => 'success',               // or pending
        'order_status'   => 'approved',          // your logic
        'vrio_order_id'  => $payment['order_id'], //  IMPORTANT
      ]);

      // Create Order Item
      OrderItem::create([
        'order_id'    => $order->id,
        'medicine_id' => $request->product_id,
        'quantity'    => 1,
        'price'       => $payment['transaction_total'],
      ]);
    });

    //  print_r($payment);die;
    // -----------------------
    // STEP 3: HANDLE RESPONSE
    // -----------------------
    return match ($payment['response_code']) {
      100 => redirect()
        ->route('patient.thankyou', ['orderId' => $orderId])
        ->with('success', 'Payment approved! Order ID: ' . $orderId),

      101 => redirect($payment['redirect_url']), // 3DS Secure

      200 => back()->with('error', $payment['message'] ?? 'Payment declined'),

      default => back()->with('error', 'Unknown payment response'),
    };
  }
}
