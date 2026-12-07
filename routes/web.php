<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleRequestController;
use App\Http\Controllers\RequestVetController;
use App\Http\Controllers\RequestShelterController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\IndexController;
use App\Models\Animal;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('index');

Route::get('/auth.login', [AuthController::class, 'showLogin'])->name('login');

Route::get('/auth.register', [AuthController::class, 'showRegister'])->name('register');



Route::middleware('auth')->group(function () {
    Route::get('/profile.user.reviews', [ReviewController::class, 'ShowReviews'])->name('profile.user.reviews');
    Route::get('/requests', [ProfileController::class, 'requests'])->name('requests');
    Route::get('/home', [ProfileController::class, 'showProfile'])->name('home');
    Route::put('/editData', [ProfileController::class, 'updateData'])->name('profile.update-data');
    Route::get('/profile/user/editMyRole', [RoleRequestController::class, 'create'])->name('role-form.create');
    Route::post('/profile/user/editMyRole', [RoleRequestController::class, 'store'])->name('role-form.show');
    Route::get('/admin/users', [ProfileController::class, 'ShowUsers'])->name('admin.users');
    Route::get('/admin/moderation', [RoleRequestController::class, 'ShowRoleRequest'])->name('admin.moderation');
    Route::put('/acceptRoleRequest', [RoleRequestController::class, 'acceptRoleRequest'])->name('admin.moderation.accept');
    Route::put('/rejectRoleRequest', [RoleRequestController::class, 'rejectRoleRequest'])->name('admin.moderation.reject');
    Route::get('/admin/shelters', [ShelterController::class, 'ShowShelters'])->name('admin.shelters');
    Route::put('/admin/shelters/edit', [ShelterController::class, 'EditShelter'])->name('admin.shelters.edit');
    Route::put('/admin/shelters/update', [ShelterController::class, 'UpdateShelter'])->name('admin.shelters.update');
    Route::put('/admin/shelters/freeze', [ShelterController::class, 'FreezeShelter'])->name('admin.shelters.freeze');
    Route::put('/admin/shelters/defrost', [ShelterController::class, 'DefrostShelter'])->name('admin.shelters.defrost');
    Route::get('/admin/animals', [AnimalController::class, 'ShowAnimals'])->name('admin.animals');
    Route::get('/admin/animals/edit', [AnimalController::class, 'EditAnimal'])->name('admin.animals.edit');
    Route::put('/admin/animals/update', [AnimalController::class, 'UpdateAnimal'])->name('admin.animals.update');
    Route::get('/shelter/applications', [RequestShelterController::class, 'index'])->name('shelter.applications');
    Route::post('/shelter/applications', [RequestShelterController::class, 'store'])->name('shelter.applications.store');
    Route::put('/shelter/applications/accept', [RequestShelterController::class, 'accept'])->name('shelter.applications.accept');
    Route::put('/shelter/applications/reject', [RequestShelterController::class, 'reject'])->name('shelter.applications.reject');

Route::put('/shelter/applications/take', [RequestShelterController::class, 'take'])->name('shelter.applications.take');
Route::put('/shelter/applications/cancel', [RequestShelterController::class, 'cancel'])->name('shelter.applications.cancel');


    Route::get('/shelter/create', [ShelterController::class, 'CreateShelter'])->name('shelter.create');
    Route::post('/shelter', [ShelterController::class, 'StoreShelter'])->name('shelter.store');
    Route::get('/shelter/pets', [AnimalController::class, 'ShowShelterAnimals'])->name('shelter.pets');
    Route::get('/shelter/animals/create', [AnimalController::class, 'CreateShelterAnimal'])->name('shelter.animals.create');
    Route::post('/shelter/animals', [AnimalController::class, 'StoreShelterAnimal'])->name('shelter.animals.store');
    Route::get('/shelter/animals/edit', [AnimalController::class, 'EditShelterAnimal'])->name('shelter.animals.edit');
    Route::put('/shelter/animals/update', [AnimalController::class, 'UpdateShelterAnimal'])->name('shelter.animals.update');
    Route::put('/deleteUser', [ProfileController::class, 'DeleteUser'])->name('deleteUser');
    Route::put('/defrostUser', [ProfileController::class, 'defrostUser'])->name('defrostUser');  
    Route::get('/createReview/{id}', [ReviewController::class, 'showCreateReview'])->name('createReview');
    Route::get('/shelter/reviews', [ReviewController::class, 'index'])->name('shelter.reviews');
    Route::post('/user/createReview', [ReviewController::class, 'CreateReview'])->name('user.createReview');
   Route::get('/Myanimal/{id}', [AnimalController::class, 'MyanimalShow'])->name('Myanimal');
});

Route::get('/animals', [AnimalController::class, 'ShowAnimalsAll'])->name('animals');
Route::post('/filters', [AnimalController::class, 'ShowAnimalsAll'])->name('filters');

Route::get('/shalters', [ShelterController::class, 'ShowSheltersAll'])->name('shalters');

Route::post('/addUser', [AuthController::class, 'register'])->name('addUser');

Route::post('logout', [AuthController::class, 'logout']);

Route::post('login', [AuthController::class, 'login']);
