<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Questionnaire;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
  private $data = [];

  /**
   * Display a listing of the questions.
   */
  public function index()
  {
    $this->data['page_title'] = 'Admin | Questions';
    $questions = Question::paginate(15);
    $this->data['questions'] = $questions;
    return view('admin.questions.index', $this->data);
  }

  /**
   * Show the form for creating a new question.
   */
  public function create()
  {
    $this->data['page_title'] = 'Admin | Add Question';
    $this->data['panel_title'] = 'Admin Add Question';
    $questionnaires = Questionnaire::where('status', 'active')->get();
    $this->data['questionnaires'] = $questionnaires;
    return view('admin.questions.create', $this->data);
  }

  /**
   * Store a newly created question in storage.
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'questionnaire_id' => 'required|exists:questionnaires,id',
      'question_text' => 'required|string',
      'step_order' => 'required|integer|min:1',
      'status' => 'required|in:active,inactive',
    ]);

    Question::create($validated);

    return redirect()->route('admin.question')
      ->with('success', 'Question created successfully.');
  }

  /**
   * Display the specified question.
   */
  public function show(Question $question)
  {
    $this->data['page_title'] = 'Admin | Question Details';
    $this->data['panel_title'] = 'Question Details';
    $this->data['question'] = $question;
    return view('admin.questions.show', $this->data);
  }

  /**
   * Show the form for editing the specified question.
   */
  public function edit($question_id)
  {
    $this->data['page_title'] = 'Admin | Update Question';
    $this->data['panel_title'] = 'Admin Update Question';
    $question = Question::find($question_id);
    $questionnaires = Questionnaire::where('status', 'active')->get();
    $this->data['question'] = $question;
    $this->data['questionnaires'] = $questionnaires;
    return view('admin.questions.edit', $this->data);
  }

  /**
   * Update the specified question in storage.
   */
  public function update(Request $request, $question_id)
  {
    $validated = $request->validate([
      'questionnaire_id' => 'required|exists:questionnaires,id',
      'question_text' => 'required|string',
      'step_order' => 'required|integer|min:1',
      'status' => 'required|in:active,inactive',
    ]);

    $question = Question::find($question_id);
    $question->update($validated);

    return redirect()->route('admin.question')
      ->with('success', 'Question updated successfully.');
  }

  /**
   * Soft delete the specified question from storage.
   */
  public function delete($question_id)
  {
    $question = Question::find($question_id);
    
    if ($question) {
      $question->delete();
      return redirect()->route('admin.question')
        ->with('success', 'Question deleted successfully.');
    }

    return redirect()->route('admin.question')
      ->with('error', 'Question not found.');
  }

  /**
   * Reset question status.
   */
  public function resetQuestionStatus($encryptCode)
  {
    // Decrypt and find question
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong. Please try again later.";

    $questionId = decrypt($encryptCode);
    $question = Question::findOrFail($questionId);
    $updateStatus = $question->status == 'active' ? 'inactive' : 'active';
    $question->status = $updateStatus;
    $saveResponse = $question->save();

    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Status changed successfully.";
    }
    return $response;
  }
}
