<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilController;
use App\Http\Controllers\DashboardController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [UtilController::class, 'index'])->name('home_name');

Route::get('/hello', [UtilController::class, 'sayHello'])->name('hello_route_name');

Route::get('/curso', function(){
    return '<h1>Olá alunos SD</h1>';
});

Route::get('/modules/{name}', function($name){
    return '<h1>Este é o módulo de:'.$name.'</h1>';
});

// Rotas para Useres
//rota que nos vai carregar um formulário
Route::get('/add-users', [UserController::class, 'createUser'])->name('users.add');

//rota que nos pega nos dados do formulário e os envia para o servidor
Route::post('/store-user', [UserController::class, 'storeUser'])->name('users.store');

//Rota que pega nos dados do formulário para fazer um update
Route::put('/update-user', [UserController::class, 'updateUser'])->name('users.update');


Route::get('/users', [UserController::class, 'allUsers'])->name('users.all');
Route::get('/view-user/{id}', [UserController::class, 'viewUser'])->name('user.show');
Route::get('/delete-user/{id}', [UserController::class, 'deleteUser'])->name('users.delete');


//Rotas para Tasks

Route::get('/tasks', [TaskController::class, 'allTasks'])->name('tasks.all');
Route::get('/add-tasks', [TaskController::class, 'createTask'])->name('tasks.add');
Route::post('/store-task', [TaskController::class, 'storeTask'])->name('tasks.store');
Route::get('/delete-task/{id}', [TaskController::class, 'deleteTask'])->name('tasks.delete');
Route::get('/view-task/{id}', [TaskController::class, 'viewTask'])->name('tasks.show');
Route::put('/update-task', [TaskController::class, 'updateTask'])->name('tasks.update');



//Rotas para Books

// Rota que carrega a página com todos os livros
Route::get('/books',[BookController::class, 'allBooks'])->name('books.all');

// Rota que carrega o formulário para adicionar um novo livro
Route::get('/add-books', [BookController::class, 'addBook'])->name('books.add');

// Rota que recebe os dados do formulário e adiciona um novo livro
Route::post('/store-book', [BookController::class, 'storeBook'])->name('books.store');

// Rota que apaga um livro
Route::get('/delete-book/{id}', [BookController::class, 'destroy'])->name('books.delete');

// Rota que carrega os dados de um livro específico para editar
Route::get('/view-book/{id}', [BookController::class, 'viewBook'])->name('books.show');

// Rota que atualiza os dados de um livro existente
Route::put('/update-book', [BookController::class, 'updateBook'])->name('books.update');



//Rota para a Dashboard
Route::get('dashboard',[DashboardController::class, 'dashboard'])->middleware('auth')->name('dashboard');



//Routes para testar
Route::get('/test-queries', [UserController::class, 'testSqlQueries']);


Route::fallback(function(){
    return "<a href=".route('hello_route_name').">Estás perdido?</a>";
});



Route::get('/export-users', [UserController::class, 'exportUsers'])->name('users.export');