<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PermissionsController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\System\AlternativaController;
use App\Http\Controllers\System\AreaConhecimentoController;
use App\Http\Controllers\System\DetectionApiController;
use App\Http\Controllers\System\ProvaController;
use App\Http\Controllers\System\QuestaoController;
use App\Http\Controllers\System\SurveyController;
use App\Http\Controllers\System\UserController;
use Illuminate\Support\Facades\Artisan;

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

// Route::get('/clear', function () {
//     Artisan::call('cache:clear');
//     Artisan::call('config:clear');
//     Artisan::call('config:cache');
//     Artisan::call('view:clear');
//
//     return "Cleared!";
// });

Route::post('user/{user}', [UserController::class, 'update'])
    ->middleware(['auth:sanctum', 'verified', 'can:update usuario'])
    ->name('user.update');

Route::get('/', function () {
    return ['status' => 'ok'];
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('roles-user', [RolesController::class, 'getCurrentUserRoles']);
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('users', [UserController::class, 'index'])->middleware('can:read usuario');
    Route::get('roles', [RolesController::class, 'index'])->middleware('can:read role');
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('permissions-user', [PermissionsController::class, 'getCurrentUserPermissions']);
});

Route::group(['middleware' => ['auth:sanctum', 'verified']], function () {
    Route::get('current-user', [UserController::class, 'currentUserData']);
    Route::get('roles/users-per-role', [RolesController::class, 'usersPerRole']);

    Route::group(['middleware' => ['role:admin']], function () {
        Route::get('role/assign-role', [RolesController::class, 'getUsersFromRoleId']);
        Route::resource('role', RolesController::class);
        Route::get('role-verify-name', [RolesController::class, 'verifyUnique']);
        Route::resource('permission', PermissionsController::class);
        Route::get('permission-verify-name', [PermissionsController::class, 'verifyUnique']);
        Route::post('/assign-roles', [RolesController::class, 'assingUserToRoles']);
    });
});

Route::put('user-confirm-info', [UserController::class, 'updateCurrentUser'])
    ->middleware(['auth:sanctum']);

Route::get('areas-conhecimento', [AreaConhecimentoController::class, 'index'])
    ->middleware(['auth:sanctum', 'verified'])
    ->name('areas.index');

Route::prefix('questoes')->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/', [QuestaoController::class, 'index'])
        ->middleware('can:read questao')
        ->name('questoes.index');

    Route::get('/student', [QuestaoController::class, 'studentIndex'])
        ->middleware('can:read questao student')
        ->name('questoes.student.index');

    Route::post('/verify-unique', [QuestaoController::class, 'verifyUnique'])
        ->middleware('can:create questao')
        ->name('questoes.verify.unique');

    Route::post('/', [QuestaoController::class, 'store'])
        ->middleware('can:create questao')
        ->name('questoes.store');

    Route::get('/{idQuestao}/simple', [QuestaoController::class, 'show_simple'])
        ->middleware('can:read questao student')
        ->name('questoes.show.simple');

    Route::get('/exam/{idAplicacao}/question/{idQuestao}', [QuestaoController::class, 'getQuestionFromExam'])
        ->middleware('can:participate prova')
        ->name('questoes.exam.show');

    Route::get('/{Questao}', [QuestaoController::class, 'show'])
        ->middleware('can:read questao')
        ->name('questoes.show');

    Route::post('/{Questao}/answer', [QuestaoController::class, 'updateUserQuestionAnswer'])
        ->middleware('can:answer questao')
        ->name('questoes.answer.update');

    Route::put('/{Questao}', [QuestaoController::class, 'update'])
        ->middleware('can:update questao')
        ->name('questoes.update');

    Route::patch('/{Questao}', [QuestaoController::class, 'update'])
        ->middleware('can:update questao')
        ->name('questoes.patch');

    Route::post('/list/by-response', [QuestaoController::class, 'getQuestionListByUserResponse'])
        ->middleware('can:view prova results')
        ->name('questoes.list.by.response');

    Route::post('/response/single', [QuestaoController::class, 'getSingleQuestionResponse'])
        ->middleware('can:view prova results')
        ->name('questoes.response.single');

    Route::delete('/{Questao}', [QuestaoController::class, 'destroy'])
        ->middleware('can:delete questao')
        ->name('questoes.destroy');

    Route::get('/stats/per-area', [QuestaoController::class, 'questionsPerArea'])
        ->middleware('can:read questao')
        ->name('questoes.per.area');
});

Route::prefix('provas')->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/', [ProvaController::class, 'index'])
        ->middleware('can:read prova')
        ->name('provas.index');

    Route::get('/available', [ProvaController::class, 'availableContests'])
        ->middleware('can:read prova')
        ->name('provas.available');

    Route::get('/client/available', [ProvaController::class, 'availableContestsForClient'])
        ->middleware(['role:client', 'can:participate prova'])
        ->name('provas.client.available');

    Route::get('/past', [ProvaController::class, 'pastContests'])
        ->middleware('can:read prova')
        ->name('provas.past');

    // antes de /{Prova}, senão "filtros" seria lido como id de prova
    Route::get('/filtros', [ProvaController::class, 'filtros'])
        ->middleware('can:read prova')
        ->name('provas.filtros');

    Route::get('/answers', [ProvaController::class, 'getAll'])
        ->middleware('can:read prova')
        ->name('alternativas.read_all');

    Route::post('/verify-unique', [ProvaController::class, 'verifyUnique'])
        ->middleware('can:create prova')
        ->name('provas.verify.unique');

    Route::post('/', [ProvaController::class, 'store'])
        ->middleware('can:create prova')
        ->name('provas.store');

    Route::get('/{Prova}', [ProvaController::class, 'show'])
        ->middleware('can:read prova')
        ->name('provas.show');

    Route::put('/{Prova}', [ProvaController::class, 'update'])
        ->middleware('can:update prova')
        ->name('provas.update');

    Route::patch('/{Prova}', [ProvaController::class, 'update'])
        ->middleware('can:update prova')
        ->name('provas.patch');

    Route::delete('/{Prova}', [ProvaController::class, 'destroy'])
        ->middleware('can:delete prova')
        ->name('provas.destroy');

    Route::get('/{idProva}/questions', [ProvaController::class, 'getQuestionIdsFromContest'])
        ->middleware('can:read prova')
        ->name('provas.questions');

    Route::get('/user/solved', [ProvaController::class, 'getAllsolvedContestsByUser'])
        ->middleware('can:participate prova')
        ->name('provas.user.solved');

    Route::get('/{idAplicacao}/user-contest', [ProvaController::class, 'userContest'])
        ->middleware('can:participate prova')
        ->name('provas.user.contest');

    Route::post('/{Prova}/aplicacoes', [ProvaController::class, 'storeAplicacao'])
        ->middleware('can:update prova')
        ->name('provas.aplicacoes.store');

    Route::put('/{Prova}/aplicacoes/{Aplicacao}', [ProvaController::class, 'updateAplicacao'])
        ->middleware('can:update prova')
        ->name('provas.aplicacoes.update');

    Route::delete('/{Prova}/aplicacoes/{Aplicacao}', [ProvaController::class, 'destroyAplicacao'])
        ->middleware('can:update prova')
        ->name('provas.aplicacoes.destroy');

    Route::post('/init', [ProvaController::class, 'initStudentContest'])
        ->middleware('can:participate prova')
        ->name('provas.init');

    Route::post('/status', [ProvaController::class, 'checkProvaStatus'])
        ->middleware('can:participate prova')
        ->name('provas.status');

    Route::post('/finalize', [ProvaController::class, 'finalizeUserContest'])
        ->middleware('can:participate prova')
        ->name('provas.finalize');

    Route::post('/results', [ProvaController::class, 'getProvaResults'])
        ->middleware('can:view prova results')
        ->name('provas.results');

    Route::post('/{Prova}/questions', [ProvaController::class, 'updateQuestions'])
        ->middleware('can:manage prova questions')
        ->name('provas.questions.update');

});

Route::prefix('alternativas')->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/', [AlternativaController::class, 'index'])
        ->middleware('can:read alternativa')
        ->name('alternativas.index');

    Route::post('/', [AlternativaController::class, 'store'])
        ->middleware('can:create alternativa')
        ->name('alternativas.store');

    Route::get('/{Alternativa}', [AlternativaController::class, 'show'])
        ->middleware('can:read alternativa')
        ->name('alternativas.show');

    Route::put('/{Alternativa}', [AlternativaController::class, 'update'])
        ->middleware('can:update alternativa')
        ->name('alternativas.update');

    Route::patch('/{Alternativa}', [AlternativaController::class, 'update'])
        ->middleware('can:update alternativa')
        ->name('alternativas.patch');

    Route::delete('/{Alternativa}', [AlternativaController::class, 'destroy'])
        ->middleware('can:delete alternativa')
        ->name('alternativas.destroy');
});

Route::post('survey', [SurveyController::class, 'store'])
    ->middleware(['auth:sanctum'])
    ->name('survey.store');

Route::prefix('api/detection')->middleware(['auth:sanctum', 'verified'])->group(function () {
    // Route::get('jaccard', [DetectionApiController::class, 'jaccard'])->name('alternativas.jaccard');
    // Route::get('damerau-levenshtein', [DetectionApiController::class, 'damerauLevenshtein'])->name('alternativas.damerau_levenshtein');
    Route::get('comparison', [DetectionApiController::class, 'comparison'])->name('alternativas.comparison');
    Route::get('status/{processamento}', [DetectionApiController::class, 'status'])->name('comparison.status');
    Route::post('importar-csv', [DetectionApiController::class, 'importarCSV'])->name('detection.importar_csv');
    Route::get('entrega-jaccard', [DetectionApiController::class, 'entregaJaccard'])->name('detection.entrega_jaccard');
    Route::get('entrega-jaccard/permutacao', [DetectionApiController::class, 'entregaJaccardPermutacao'])->name('detection.entrega_jaccard_permutacao');
    Route::get('analise-geral', [DetectionApiController::class, 'analiseGeral'])->name('detection.analise_geral');
});

Route::get('proxy/heatmap/{filename}', [DetectionApiController::class, 'proxyHeatmap'])
    ->name('proxy.heatmap')
    ->where('filename', '[a-zA-Z0-9_\-]+\.png');

require __DIR__ . '/auth.php';
