<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;

class BookController extends Controller
{
    /**
     * Mostra todos os livros existentes e os utilizadores.
     * Usado na view all_books.blade.php
     */
    public function allBooks()
    {
        $books = Book::all(); // busca todos os livros (sem carregar relações)
        $users = User::all(); // busca todos os utilizadores

        return view('books.all_books', compact('books', 'users'));
    }

    /**
     * Carrega o formulário para adicionar um novo livro.
     * Usado na view add_book.blade.php
     */
    public function addBook()
    {
        $users = User::all(); // para preencher o <select> com os utilizadores
        return view('books.add_books', compact('users'));
    }



    /**
     * Armazena os dados do formulário de novo livro.
     */
    public function storeBook(Request $request)
    {
        // Validação dos dados do formulário
        $request->validate([
            'name' => 'required|string|max:100',
            'estimated_price' => 'required|numeric',
            'paid_price' => 'required|numeric',
            'user_id' => 'required|exists:users,id',
        ]);

        // Criação do novo livro
        Book::create([
            'name' => $request->name,
            'estimated_price' => $request->estimated_price,
            'paid_price' => $request->paid_price,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('books.all')->with('message', 'Livro adicionado com sucesso!');
    }

    /**
     * Carrega os dados de um livro específico para edição.
     * Usado na view edit_book.blade.php
     */
    public function viewBook($id)
    {
        $book = Book::findOrFail($id); // busca o livro ou dá erro 404
        $users = User::all(); // lista de utilizadores para editar

        return view('books.show_books', compact('book', 'users'));
    }

    /**
     * Atualiza os dados de um livro já existente.
     */
    public function updateBook(Request $request)
    {
        // Validação dos dados recebidos
        $request->validate([
            'id' => 'required|exists:books,id',
            'name' => 'required|string|max:100',
            'estimated_price' => 'required|numeric',
            'paid_price' => 'nullable|numeric',
            'user_id' => 'required|exists:users,id',
        ]);

        // Atualização no banco de dados
        Book::where('id', $request->id)->update([
            'name' => $request->name,
            'estimated_price' => $request->estimated_price,
            'paid_price' => $request->paid_price,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('books.all')->with('message', 'Livro atualizado com sucesso!');
    }

    /**
     * Apaga um livro pelo ID.
     */
    public function destroy($id)
    {
        Book::destroy($id);
        return back()->with('message', 'Livro apagado com sucesso!');
    }
}
