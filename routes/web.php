<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\SubadminController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\doctor\DoctorController;
use App\Http\Controllers\patient\PatientController;
use App\Http\Controllers\admin\MedicineCategoryController;
use App\Http\Controllers\admin\MedicineController;
use App\Http\Controllers\admin\QuestionnaireController;
use App\Http\Controllers\admin\QuestionController;
use App\Http\Controllers\admin\AnswerController;

Route::get('/', function () {
  return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
  return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//require __DIR__.'/auth.php';


Route::group(["prefix" => "admin", "namespace" => "admin", 'as' => 'admin.'], function () {
  // Route::get('/', function () {
  //     return view('welcome1');
  // });
  Route::get('/', [AdminController::class, 'index'])->name('login');
  Route::post('/verifylogin', [AdminController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'admin'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AdminController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [AdminController::class, 'changePassword'])->name('changePassword');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');
    //category
    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/add-category', [CategoryController::class, 'create'])->name('add-category');
    Route::post('/add-category', [CategoryController::class, 'store'])->name('add-category.post');
    Route::get('/edit-category/{category_id}', [CategoryController::class, 'edit'])->name('edit-category');
    Route::put('/update-category/{category_id}', [CategoryController::class, 'update'])->name('update.put');
    Route::get('/delete-category/{category_id}', [CategoryController::class, 'delete'])->name('delete');
    Route::get('/reset-category-status/{encryptCode}', [CategoryController::class, 'resetCategoryStatus'])->name('reset-category-status');

    //Medicine Category
    Route::get('/medicine-category', [MedicineCategoryController::class, 'index'])->name('medicine-category');
    Route::get('/add-medicine-category', [MedicineCategoryController::class, 'create'])->name('add-medicine-category');
    Route::post('/add-medicine-category', [MedicineCategoryController::class, 'store'])->name('add-medicine-category.post');
    Route::get('/edit-medicine-category/{medicine_category_id}', [MedicineCategoryController::class, 'edit'])->name('edit-medicine-category');
    Route::put('/update-medicine-category/{medicine_category_id}', [MedicineCategoryController::class, 'update'])->name('update.put.medicine-category');
    Route::get('/delete-medicine-category/{medicine_category_id}', [MedicineCategoryController::class, 'delete'])->name('delete.medicine-category');
    Route::get('/reset-medicine-category-status/{encryptCode}', [MedicineCategoryController::class, 'resetMedicineCategoryStatus'])->name('reset-medicine-category-status');

    //Medicine
    Route::get('/medicine', [MedicineController::class, 'index'])->name('medicine');
    Route::get('/add-medicine', [MedicineController::class, 'create'])->name('add-medicine');
    Route::post('/add-medicine', [MedicineController::class, 'store'])->name('add-medicine.post');
    Route::get('/show-medicine/{medicine_id}', [MedicineController::class, 'show'])->name('show-medicine');
    Route::get('/edit-medicine/{medicine_id}', [MedicineController::class, 'edit'])->name('edit-medicine');
    Route::put('/update-medicine/{medicine_id}', [MedicineController::class, 'update'])->name('update.put.medicine');
    Route::get('/delete-medicine/{medicine_id}', [MedicineController::class, 'delete'])->name('delete.medicine');
    Route::get('/reset-medicine-status/{encryptCode}', [MedicineController::class, 'resetMedicineStatus'])->name('reset-medicine-status');
    Route::get('/get-medicine-categories/{partner_id}', [MedicineController::class, 'getMedicineCategories'])->name('get-medicine-categories');

    //Questionnaire
    Route::get('/questionnaire', [QuestionnaireController::class, 'index'])->name('questionnaire');
    Route::get('/add-questionnaire', [QuestionnaireController::class, 'create'])->name('add-questionnaire');
    Route::post('/add-questionnaire', [QuestionnaireController::class, 'store'])->name('add-questionnaire.post');
    Route::get('/edit-questionnaire/{questionnaire_id}', [QuestionnaireController::class, 'edit'])->name('edit-questionnaire');
    Route::put('/update-questionnaire/{questionnaire_id}', [QuestionnaireController::class, 'update'])->name('update.put.questionnaire');
    Route::get('/delete-questionnaire/{questionnaire_id}', [QuestionnaireController::class, 'delete'])->name('delete.questionnaire');
    Route::get('/reset-questionnaire-status/{encryptCode}', [QuestionnaireController::class, 'resetQuestionnaireStatus'])->name('reset-questionnaire-status');

    //Question
    Route::get('/question', [QuestionController::class, 'index'])->name('question');
    Route::get('/add-question', [QuestionController::class, 'create'])->name('add-question');
    Route::post('/add-question', [QuestionController::class, 'store'])->name('add-question.post');
    Route::get('/show-question/{question_id}', [QuestionController::class, 'show'])->name('show-question');
    Route::get('/edit-question/{question_id}', [QuestionController::class, 'edit'])->name('edit-question');
    Route::put('/update-question/{question_id}', [QuestionController::class, 'update'])->name('update.put.question');
    Route::get('/delete-question/{question_id}', [QuestionController::class, 'delete'])->name('delete.question');
    Route::get('/reset-question-status/{encryptCode}', [QuestionController::class, 'resetQuestionStatus'])->name('reset-question-status');

    //Answer
    Route::get('/answer', [AnswerController::class, 'index'])->name('answer');
    Route::get('/add-answer', [AnswerController::class, 'create'])->name('add-answer');
    Route::post('/add-answer', [AnswerController::class, 'store'])->name('add-answer.post');
    Route::get('/show-answer/{answer_id}', [AnswerController::class, 'show'])->name('show-answer');
    Route::get('/edit-answer/{answer_id}', [AnswerController::class, 'edit'])->name('edit-answer');
    Route::put('/update-answer/{answer_id}', [AnswerController::class, 'update'])->name('update.put.answer');
    Route::get('/delete-answer/{answer_id}', [AnswerController::class, 'delete'])->name('delete.answer');
    Route::get('/reset-answer-status/{encryptCode}', [AnswerController::class, 'resetAnswerStatus'])->name('reset-answer-status');

    //product
    Route::get('/product', [ProductController::class, 'index'])->name('product');
    Route::get('/add-product', [ProductController::class, 'create'])->name('add-product');
    Route::post('/add-product', [ProductController::class, 'store'])->name('add-product.post');
    Route::get('/edit-product/{product_id}', [ProductController::class, 'edit'])->name('edit-product');
    Route::put('/update-product/{product_id}', [ProductController::class, 'update'])->name('update.put.product');
    Route::get('/delete-product/{product_id}', [ProductController::class, 'delete'])->name('delete');
    Route::get('/reset-product-status/{encryptCode}', [ProductController::class, 'resetProductStatus'])->name('reset-product-status');

    //User
    Route::get('/user', [SubadminController::class, 'index'])->name('user');
    Route::get('/user-list-table', [SubadminController::class, 'userListTable'])->name('user.list.table');
    Route::get('/add-user', [SubadminController::class, 'create'])->name('add-user');
    Route::post('/add-user', [SubadminController::class, 'store'])->name('add-user.post');
    Route::get('/edit-user/{subadmin_id}', [SubadminController::class, 'edit'])->name('edit-user');
    Route::put('/update-user/{subadmin_id}', [SubadminController::class, 'update'])->name('update.user');
    Route::get('/delete-user/{subadmin_id}', [SubadminController::class, 'destroy'])->name('user.delete');
    Route::get('/reset-user-status/{encryptCode}', [SubadminController::class, 'resetuserStatus'])->name('reset-user-status');
  });
});

Route::group(["prefix" => "doctor", "namespace" => "doctor", 'as' => 'doctor.'], function () {
  Route::get('/', [DoctorController::class, 'index'])->name('login');
  Route::post('/verifylogin', [DoctorController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'doctor'], function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [DoctorController::class, 'logout'])->name('logout');
    Route::get('/change-password', [DoctorController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [DoctorController::class, 'changePassword'])->name('changePassword');
    //   Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    //   Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    //   Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');
    Route::get('/doctorApproval', [DoctorController::class, 'doctorApproval'])->name('doctorApproval');
    Route::get('/change-approved-status/{encryptCode}', [DoctorController::class, 'changeApprovedStatus'])->name('change-approved-status');
  });
});

Route::group(["prefix" => "patient", "namespace" => "patient", 'as' => 'patient.'], function () {
  Route::get('/', [PatientController::class, 'index'])->name('login');
  Route::post('/verifylogin', [PatientController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'patient'], function () {
    Route::get('/dashboard', [PatientController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [PatientController::class, 'logout'])->name('logout');
    Route::get('/change-password', [PatientController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [PatientController::class, 'changePassword'])->name('changePassword');
    //   Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    //   Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    //   Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');
    Route::get('/basicQuestion', [PatientController::class, 'basicQuestion'])->name('basicQuestion');
    Route::post('/basicQuestion', [PatientController::class, 'basicQuestionPost'])->name('basicQuestion.post');
    Route::get('/questionnaire', [PatientController::class, 'questionnaire'])->name('questionnaire');
    Route::post('/questionnaire', [PatientController::class, 'questionnairePost'])->name('questionnaire.post');
    Route::get('/question', [PatientController::class, 'question'])->name('question');
    Route::post('/question', [PatientController::class, 'questionPost'])->name('question.post');
    Route::get('/answer', [PatientController::class, 'answer'])->name('answer');
    Route::post('/answer', [PatientController::class, 'answerPost'])->name('answer.post');

    //Nilanjan - Medicine order routes
    Route::get('/medicine', [PatientController::class, 'medicine'])->name('medicine');
    Route::get('/checkout/{medicine}',[PatientController::class, 'checkout'])->name('checkout');
    Route::post('/submit',[PatientController::class, 'submit'])->name('submit');
    Route::get('/thank-you/{orderId}', function ($orderId) {
    return view('patient.thankyou', ['orderId' => $orderId,'page_title'=>'']);
    })->name('thankyou');
  });
});
