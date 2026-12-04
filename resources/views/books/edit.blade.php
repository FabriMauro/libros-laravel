<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">Editar libro</h1>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Volver</a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data">
                            <!-- CSRF token and method spoofing for PUT request -->
                            @csrf
                            <!-- Uso method Put to send a PUT request -->
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label">Título</label>
                                <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $book->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="author" class="form-label">Autor</label>
                                <input id="author" name="author" type="text" class="form-control" value="{{ old('author', $book->author) }}" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="genre_id" class="form-label">Género</label>
                                    <select id="genre_id" name="genre_id" class="form-select" required>
                                        <option value="">Selecciona un género</option>
                                        @foreach ($genres as $genre)
                                            <option value="{{ $genre->id }}" @selected(old('genre_id', $book->genre_id) == $genre->id)>
                                                {{ $genre->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="published_year" class="form-label">Año de publicación</label>
                                    <input id="published_year" name="published_year" type="number" class="form-control" value="{{ old('published_year', $book->published_year) }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="cover" class="form-label">Portada del libro</label>
                                @if ($book->cover)
                                    <div class="mb-2">
                                        <img src="{{ Storage::disk('public')->url($book->cover) }}" alt="Portada actual del libro" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('cover') is-invalid @enderror" id="cover" name="cover" accept="image/jpeg,image/png,image/webp">
                                @error('cover')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Selecciona una nueva imagen JPG, PNG o WebP (máx. 2 MB).</div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción</label>
                                <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description', $book->description) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('books.show', $book['id']) }}" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Actualizar libro</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
