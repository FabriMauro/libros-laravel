<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index()
    {
        //Obtengo todos los libros de la base de datos usando el modelo Book y los paso a la vista books.index
        //paginate() es un método que permite paginar los resultados de la consulta, en este caso se paginan 5 libros por página5
        //with('genre') es un método que permite cargar la relación entre libros y géneros, para poder mostrar el nombre del género en la vista
        $books=Book::with('genre')->paginate(5);
        return view('books.index', ['books' => $books]);
    }

    public function show( Book $book)
    {
    $book->load('genre'); // Carga la relación con el modelo Genre para obtener el nombre del género

    //Obtengo el libro de la base de datos usando el modelo Book
        return view('books.show', ['book' => $book]);
    }


}
