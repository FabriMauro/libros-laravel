<x-layout>
    <!-- Conteúdo Principal -->
    <div class="container py-5">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-1">Coleccion de Libros</h1>
                <p class="text-muted mb-0">Gerencie sua biblioteca de livros</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg">
                + Añadir Libro
            </a>
        </div>

        <!-- Tabela de Livros -->
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Libro</th>
                            <th scope="col">Autor</th>
                            <th scope="col">Genero</th>
                            <th scope="col">Publicacion</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Linha 1 -->
                        @foreach ($books as $book)

                        <tr>
                            <td>
                                <div class="fw-medium">{{ $book['title'] }}</div>
                            </td>
                            <td>{{ $book['author'] }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $book->genre->name }}</span></td>
                            <td class="text-muted">{{ $book->published_year
                             }}</td>
                            <td>
                                <a href="{{ route('books.show', $book['id']) }}" class="btn btn-sm btn-outline-primary me-1">Ver</a>
                                <a href="{{ route('books.edit', $book['id']) }}" class="btn btn-sm btn-outline-success me-1">Editar</a>
                                <form action="{{ route('books.destroy', $book['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                          @endforeach
                        <!-- Linha 2 -->

                    </tbody>
                </table>
            </div>



            <!-- Paginação -->
            // Verifica si hay mas de una página de resultados y muestra la paginación si es necesario
            @if($books->hasPages())
            <div class="card-footer  bg-light">
                    <!--Pagiacion propia de Laravel -->
                 {{ $books->links() }}
            </div>
            @endif
        </div>
    </div>
</x-layout>
