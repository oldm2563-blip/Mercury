<?php

use App\Models\Group;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ContactController;
use App\Models\Contact;

Route::get('/', function () {
    $contacts = Contact::all();
    return view('contacts', ['contacts' => $contacts]);
});
Route::get('/groups', function () {
    $groups = Group::all();
    return view('listofgroups', ['groups' => $groups]);
});
Route::get('/assign', [GroupController::class, 'assign_form']);


Route::post('/create_group', [GroupController::class, 'create']);
Route::get('/view_contacts/{group}', [ContactController::class, 'view_group']);
Route::post('/create_contact', [ContactController::class, 'create']);
Route::post('/assign_contact', [ContactController::class, 'assign']);
Route::get('/edit_contact/{contact}', [ContactController::class, 'edit_form']);
Route::post('/editing_contact/{contact}', [ContactController::class, 'edit']);
Route::get('/edit_group/{group}', [GroupController::class, 'edit_group_form']);
Route::post('/edit_group/{group}', [GroupController::class, 'edit']);
Route::post('/delete_group/{group}', [GroupController::class, 'delete']);
Route::post('/delete_contact/{contact}', [ContactController::class, 'delete']);

Route::post('/search', [ContactController::class, 'search']);
