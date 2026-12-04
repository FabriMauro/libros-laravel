<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // Método para mostrar la lista de libros
    public function index()
    {
        // Obtengo todos los libros de la base de datos usando el modelo Book y los paso a la vista books.index
        // paginate() es un método que permite paginar los resultados de la consulta, en este caso se paginan 5 libros por página5
        // with('genre') es un método que permite cargar la relación entre libros y géneros, para poder mostrar el nombre del género en la vista
        // orerBy('created_at', 'desc') es un método que permite ordenar los resultados de la consulta por fecha de creación, en orden descendente
        $books = Book::with('genre')->orderBy('created_at', 'desc')->paginate(5);

        return view('books.index', ['books' => $books]);
    }

    // Método para mostrar un libro específico
    public function show(Book $book)
    { // cargo el libro con su género usando la relación definida en el modelo Book
        $book->loadMissing('genre');

        return view('books.show', [
            'book' => $book,
        ]);
    }

    // Método para mostrar el formulario de creación de un nuevo libro
    public function create()
    {
        $genres = Genre::all(); // Obtengo todos los géneros de la base de datos usando el modelo Genre

        // Paso los géneros a la vista books.create para poder mostrarlos en el formulario de creación de libros
        return view('books.create', ['genres' => $genres]);
    }

    // Método para almacenar un nuevo libro en la base de datos
    public function store(Request $request)
    {
        // Valido los datos del formulario usando el método validate() de la clase Request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
            'published_year' => 'required|integer|min:1000|max:2099',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // Validación para la imagen de portada
        ]);
        if ($request->hasFile('cover')) {
            $validatedData['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Creo un nuevo libro usando el modelo Book y los datos validados
        $book = Book::create($validatedData);

        // Redirijo a la lista de libros con un mensaje de éxito
        return redirect()->route('books.index')->with('success', 'Libro añadido correctamente.');
    }

    // Método para mostrar el formulario de edición de un libro específico
    public function edit(Book $book)
    {
        $genres = Genre::all(); // Obtengo todos los géneros de la base de datos usando el modelo Genre

        // Paso el libro y los géneros a la vista books.edit para poder mostrarlos en el formulario de edición de libros
        return view('books.edit', ['book' => $book, 'genres' => $genres]);
    }

    // Método para actualizar un libro específico en la base de datos
    public function update(Request $request, Book $book)
    {
        // Valido los datos del formulario usando el método validate() de la clase Request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
            'published_year' => 'required|integer|min:1000|max:2099',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // Validación para la imagen de portada
        ]);
        // Si se ha subido una nueva imagen de portada, la almaceno y elimino la anterior
        if ($request->hasFile('cover')) {
            $oldCover = $book->cover;
            $validatedData['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Actualizo el libro usando el modelo Book y los datos validados
        $book->update($validatedData);

        if (isset($oldCover) && $oldCover !== $book->cover) {
            Storage::disk('public')->delete($oldCover);
        }

        // Redirijo a la lista de libros con un mensaje de éxito
        return redirect()->route('books.index')->with('success', 'Libro actualizado correctamente.');

    }
    // Método para eliminar un libro específico de la base de datos
    public function destroy(Book $book){
        // Elimino la imagen de portada del libro si existe
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // Elimino el libro usando el modelo Book
        $book->delete();

        // Redirijo a la lista de libros con un mensaje de éxito
        return redirect()->route('books.index')->with('success', 'Libro eliminado correctamente.');
    }
}
