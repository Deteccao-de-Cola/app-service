<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\System\AlternativaController;
use App\Http\Controllers\System\DetectionApiController;
use App\Http\Controllers\System\ProvaController;
use App\Http\Controllers\System\QuestaoController;
use App\Http\Controllers\System\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/**
 * Run the following routes if is the app first run
 */
Route::post('user/{user}', [UserController::class , 'update'])->name('user.update');

Route::get('/', function () {
    echo "aloooha";
    return ['Laravel' => phpinfo()];
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('roles-user', [RolesController::class, 'getCurrentUserRoles']);
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('users', [UserController::class, 'index']);
    Route::get('roles', [RolesController::class, 'index']);

});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('permissions-user', [PermissionsController::class, 'getCurrentUserPermissions']);
});


Route::group(['middleware' => ['auth:sanctum', 'verified']], function () {

    Route::get('current-user', [UserController::class, 'currentUserData']);

    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('role/assign-role', [RolesController::class, 'getUsersFromRoleId']);
        Route::resource('role', RolesController::class);
        Route::get('role-verify-name', [ RolesController::class, 'verifyUnique']);
        Route::resource('permission', PermissionsController::class);
        Route::resource('permission', controller: PermissionsController::class);
        Route::get('permission-verify-name', [ PermissionsController::class, 'verifyUnique']);
        Route::post('/assign-roles', [RolesController::class, 'assingUserToRoles']);
    });
});
Route::put('user-confirm-info', [UserController::class, 'updateCurrentUser']);


Route::prefix('questoes')->group(function () {
    Route::get('/', [QuestaoController::class, 'index'])->name('questoes.index');
    Route::get('/student', [QuestaoController::class, 'studentIndex'])->name('questoes.student.index');
    Route::post('/verify-unique', [QuestaoController::class, 'verifyUnique'])->name('questoes.verify.unique');
    Route::post('/', [QuestaoController::class, 'store'])->name('questoes.store');
    Route::get('/{idQuestao}/simple', [QuestaoController::class, 'show_simple'])->name('questoes.show.simple');
    Route::get('/exam/{idProva}/question/{idQuestao}', [QuestaoController::class, 'getQuestionFromExam'])->name('questoes.exam.show');
    Route::get('/{Questao}', [QuestaoController::class, 'show'])->name('questoes.show');
    Route::post('/{Questao}/answer', [QuestaoController::class, 'updateUserQuestionAnswer'])->name('questoes.answer.update');
    Route::put('/{Questao}', [QuestaoController::class, 'update'])->name('questoes.update');
    Route::patch('/{Questao}', [QuestaoController::class, 'update'])->name('questoes.patch');
    Route::post('/list/by-response', [QuestaoController::class, 'getQuestionListByUserResponse'])->name('questoes.list.by.response');
    Route::post('/response/single', [QuestaoController::class, 'getSingleQuestionResponse'])->name('questoes.response.single');
    Route::delete('/{Questao}', [QuestaoController::class, 'destroy'])->name('questoes.destroy');
});

Route::prefix('provas')->group(function () {
    Route::get('/', [ProvaController::class, 'index'])->name('provas.index');
    Route::post('/verify-unique', [ProvaController::class, 'verifyUnique'])->name('provas.verify.unique');
    Route::post('/', [ProvaController::class, 'store'])->name('provas.store');
    Route::get('/{Prova}', [ProvaController::class, 'show'])->name('provas.show');
    Route::put('/{Prova}', [ProvaController::class, 'update'])->name('provas.update');
    Route::patch('/{Prova}', [ProvaController::class, 'update'])->name('provas.patch');
    Route::delete('/{Prova}', [ProvaController::class, 'destroy'])->name('provas.destroy');
    Route::get('/{idProva}/questions', [ProvaController::class, 'getQuestionIdsFromContest'])->name('provas.questions');
    Route::get('/user/solved', [ProvaController::class, 'getAllsolvedContestsByUser'])->name('provas.user.solved');
    Route::get('/{Prova}/user-contest', [ProvaController::class, 'userContest'])->name('provas.user.contest');
    Route::post('/init', [ProvaController::class, 'initStudentContest'])->name('provas.init');
    Route::post('/redo', [ProvaController::class, 'redoProva'])->name('provas.redo');
    Route::post('/finalize', [ProvaController::class, 'finalizeUserContest'])->name('provas.finalize');
    Route::post('/results', [ProvaController::class, 'getProvaResults'])->name('provas.results');
    Route::post('/{Prova}/questions', [ProvaController::class, 'updateQuestions'])->name('provas.questions.update');
    Route::post('/{Prova}/questions-with-pivot', [ProvaController::class, 'updateQuestionsWithPivot'])->name('provas.questions.update.pivot');
});


Route::prefix('alternativas')->group(function () {
    Route::get('/', [AlternativaController::class, 'index'])->name('alternativas.index');
    Route::post('/', [AlternativaController::class, 'store'])->name('alternativas.store');
    Route::get('/{Alternativa}', [AlternativaController::class, 'show'])->name('alternativas.show');
    Route::put('/{Alternativa}', [AlternativaController::class, 'update'])->name('alternativas.update');
    Route::patch('/{Alternativa}', [AlternativaController::class, 'update'])->name('alternativas.patch');
    Route::delete('/{Alternativa}', [AlternativaController::class, 'destroy'])->name('alternativas.destroy');
});

Route::prefix('api/detection')->group(function () {
    Route::get('/', [DetectionApiController::class, 'index'])->name('alternativas.index');
});

require __DIR__.'/auth.php';
