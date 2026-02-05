<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
  private $data = [];

  /**
   * Display a listing of the questionnaires.
   */
  public function index()
  {
    $this->data['page_title'] = 'Admin | Questionnaires';
    $questionnaires = Questionnaire::paginate(15);
    $this->data['questionnaires'] = $questionnaires;
    return view('admin.questionnaires.index', $this->data);
  }

  /**
   * Show the form for creating a new questionnaire.
   */
  public function create()
  {
    $this->data['page_title'] = 'Admin | Add Questionnaire';
    $this->data['panel_title'] = 'Admin Add Questionnaire';
    return view('admin.questionnaires.create', $this->data);
  }

  /**
   * Store a newly created questionnaire in storage.
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'status' => 'required|in:active,inactive',
    ]);

    Questionnaire::create($validated);

    return redirect()->route('admin.questionnaire')
      ->with('success', 'Questionnaire created successfully.');
  }

  /**
   * Display the specified questionnaire.
   */
  public function show(Questionnaire $questionnaire)
  {
    $this->data['page_title'] = 'Admin | Questionnaire Details';
    $this->data['panel_title'] = 'Questionnaire Details';
    $questions = $questionnaire->questions()->withTrashed()->get();
    $this->data['questionnaire'] = $questionnaire;
    $this->data['questions'] = $questions;
    return view('admin.questionnaires.show', $this->data);
  }

  /**
   * Show the form for editing the specified questionnaire.
   */
  public function edit($questionnaire_id)
  {
    $this->data['page_title'] = 'Admin | Update Questionnaire';
    $this->data['panel_title'] = 'Admin Update Questionnaire';
    $questionnaire = Questionnaire::find($questionnaire_id);
    $this->data['questionnaire'] = $questionnaire;
    return view('admin.questionnaires.edit', $this->data);
  }

  /**
   * Update the specified questionnaire in storage.
   */
  public function update(Request $request, $questionnaire_id)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'status' => 'required|in:active,inactive',
    ]);

    $questionnaire = Questionnaire::find($questionnaire_id);
    $questionnaire->update($validated);

    return redirect()->route('admin.questionnaire')
      ->with('success', 'Questionnaire updated successfully.');
  }

  /**
   * Soft delete the specified questionnaire from storage.
   */
  public function delete($questionnaire_id)
  {
    $questionnaire = Questionnaire::find($questionnaire_id);
    
    if ($questionnaire) {
      $questionnaire->delete();
      return redirect()->route('admin.questionnaire')
        ->with('success', 'Questionnaire deleted successfully.');
    }

    return redirect()->route('admin.questionnaire')
      ->with('error', 'Questionnaire not found.');
  }

  /**
   * Reset questionnaire status.
   */
  public function resetQuestionnaireStatus($encryptCode)
  {
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong. Please try again later.";

    $questionnaireId = decrypt($encryptCode);
    $questionnaire = Questionnaire::findOrFail($questionnaireId);
    $updateStatus = $questionnaire->status == 'active' ? 'inactive' : 'active';
    $questionnaire->status = $updateStatus;
    $saveResponse = $questionnaire->save();

    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Status changed successfully.";
    }

    return $response;
  }
}
