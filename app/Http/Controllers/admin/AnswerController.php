<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Medicine;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
  private $data = [];

  /**
   * Display a listing of the answers.
   */
  public function index()
  {
    $this->data['page_title'] = 'Admin | Answers';
    $answers = Answer::get();
    $this->data['answers'] = $answers;
    return view('admin.answers.index', $this->data);
  }

  /**
   * Show the form for creating a new answer.
   */
  public function create()
  {
    $this->data['page_title'] = 'Admin | Add Answer';
    $this->data['panel_title'] = 'Admin Add Answer';
    $questions = Question::where('status', 'active')->get();
    $medicines = Medicine::where('status', 'active')->get();
    $this->data['questions'] = $questions;
    $this->data['medicines'] = $medicines;
    return view('admin.answers.create', $this->data);
  }

  /**
   * Store a newly created answer in storage.
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'question_id' => 'required|exists:questions,id',
      'answer_text' => 'required|string',
      //'is_correct' => 'nullable|boolean',
      'mapped_medicine_id' => 'required|exists:medicines,id',
      'status' => 'required|in:active,inactive',
    ]);

    // Convert checkbox to boolean
    //$validated['is_correct'] = $request->has('is_correct') ? true : false;

    Answer::create($validated);

    return redirect()->route('admin.answer')
      ->with('success', 'Answer created successfully.');
  }

  /**
   * Display the specified answer.
   */
  public function show(Answer $answer)
  {
    $this->data['page_title'] = 'Admin | Answer Details';
    $this->data['panel_title'] = 'Answer Details';
    $this->data['answer'] = $answer;
    return view('admin.answers.show', $this->data);
  }

  /**
   * Show the form for editing the specified answer.
   */
  public function edit($answer_id)
  {
    $this->data['page_title'] = 'Admin | Update Answer';
    $this->data['panel_title'] = 'Admin Update Answer';
    $answer = Answer::find($answer_id);
    $questions = Question::where('status', 'active')->get();
    $medicines = Medicine::where('status', 'active')->get();
    $this->data['answer'] = $answer;
    $this->data['questions'] = $questions;
    $this->data['medicines'] = $medicines;
    return view('admin.answers.edit', $this->data);
  }

  /**
   * Update the specified answer in storage.
   */
  public function update(Request $request, $answer_id)
  {
    $validated = $request->validate([
      'question_id' => 'required|exists:questions,id',
      'answer_text' => 'required|string',
      //'is_correct' => 'nullable|boolean',
      'mapped_medicine_id' => 'required|exists:medicines,id',
      'status' => 'required|in:active,inactive',
    ]);

    // Convert checkbox to boolean
    //$validated['is_correct'] = $request->has('is_correct') ? true : false;

    $answer = Answer::find($answer_id);
    $answer->update($validated);

    return redirect()->route('admin.answer')
      ->with('success', 'Answer updated successfully.');
  }

  /**
   * Soft delete the specified answer from storage.
   */
  public function delete($answer_id)
  {
    $answer = Answer::find($answer_id);

    if ($answer) {
      $answer->delete();
      return redirect()->route('admin.answer')
        ->with('success', 'Answer deleted successfully.');
    }

    return redirect()->route('admin.answer')
      ->with('error', 'Answer not found.');
  }

  /**
   * Reset answer status.
   */
  public function resetAnswerStatus($encryptCode)
  {
    // Decrypt and find question
    $response['has_error'] = 1;
    $response['msg'] = "Something went wrong. Please try again later.";

    $answerId = decrypt($encryptCode);
    $answer = Answer::findOrFail($answerId);
    $updateStatus = $answer->status == 'active' ? 'inactive' : 'active';
    $answer->status = $updateStatus;
    $saveResponse = $answer->save();
    if ($saveResponse) {
      $response['has_error'] = 0;
      $response['msg'] = "Status changed successfully.";
    }
    return $response;
  }
}
