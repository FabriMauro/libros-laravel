<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index()
    {
        // Obtengo todos los libros de la base de datos usando el modelo Book y los paso a la vista books.index
        // paginate() es un método que permite paginar los resultados de la consulta, en este caso se paginan 5 libros por página5
        // with('genre') es un método que permite cargar la relación entre libros y géneros, para poder mostrar el nombre del género en la vista
        // orerBy('created_at', 'desc') es un método que permite ordenar los resultados de la consulta por fecha de creación, en orden descendente
        $books = Book::with('genre')->orderBy('created_at', 'desc')->paginate(5);

        return view('books.index', ['books' => $books]);
    }

    public function show(Book $book)
    {
        $book->load('genre'); // Carga la relación con el modelo Genre para obtener el nombre del género

        // Obtengo el libro de la base de datos usando el modelo Book
        return view('books.show', ['book' => $book]);
    }

    public function create()
    {
        $genres = Genre::all(); // Obtengo todos los géneros de la base de datos usando el modelo Genre

        // Paso los géneros a la vista books.create para poder mostrarlos en el formulario de creación de libros
        return view('books.create', ['genres' => $genres]);
    }

    public function store(Request $request)
    {
        // Valido los datos del formulario usando el método validate() de la clase Request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
            'published_year' => 'required|integer|min:1000|max:2099',
            'description' => 'nullable|string',
        ]);

        // Creo un nuevo libro usando el modelo Book y los datos validados
        $book = Book::create($validatedData);

        // Redirijo a la lista de libros con un mensaje de éxito
        return redirect()->route('books.index')->with('success', 'Libro añadido correctamente.');
    }
}
