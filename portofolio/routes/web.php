<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::get('/', [Controller::class, 'home'])->name('home');
Route::get('/projects', [Controller::class, 'projects'])->name('projects');
Route::get('/projects/{id}', [Controller::class, 'projectDetail'])->name('project.detail');
Route::get('/contact', [Controller::class, 'contact'])->name('contact');