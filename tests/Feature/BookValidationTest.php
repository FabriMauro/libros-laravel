<?php

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('the form displays validation feedback for an invalid publication year', function () {
    $genre = Genre::create(['name' => 'Ficción']);

    $response = $this->from(route('books.create'))
        ->followingRedirects()
        ->post(route('books.store'), [
            'title' => 'Libro de prueba',
            'author' => 'Autora de prueba',
            'genre_id' => $genre->id,
            'published_year' => 999,
        ]);

    $response
        ->assertOk()
        ->assertSee('id="published_year"', false)
        ->assertSee('is-invalid', false)
        ->assertSeeText('The published year field must be at least 1000.');
});

test('a valid book is saved with its publication year', function () {
    $genre = Genre::create(['name' => 'Ficción']);

    $response = $this->post(route('books.store'), [
        'title' => 'Libro de prueba',
        'author' => 'Autora de prueba',
        'genre_id' => $genre->id,
        'published_year' => 2025,
    ]);

    $response->assertRedirect(route('books.index'));
    $this->assertDatabaseHas('books', [
        'title' => 'Libro de prueba',
        'author' => 'Autora de prueba',
        'genre_id' => $genre->id,
        'published_year' => '2025',
    ]);
});

test('a book cover is saved to public storage and displayed on the detail page', function () {
    Storage::fake('public');

    $genre = Genre::create(['name' => 'Ficción']);
    $cover = UploadedFile::fake()->createWithContent(
        'cover.png',
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
    );

    $response = $this->post(route('books.store'), [
        'title' => 'Libro con portada',
        'author' => 'Autora de prueba',
        'genre_id' => $genre->id,
        'published_year' => 2025,
        'cover' => $cover,
    ]);

    $response->assertRedirect(route('books.index'));

    $book = Book::query()->where('title', 'Libro con portada')->firstOrFail();

    expect($book->cover)->toStartWith('covers/');
    Storage::disk('public')->assertExists($book->cover);

    $this->get(route('books.show', $book))
        ->assertOk()
        ->assertSee('src="'.Storage::disk('public')->url($book->cover).'"', false);
});

test('replacing a book cover deletes the previous cover', function () {
    Storage::fake('public');

    $genre = Genre::create(['name' => 'Ficción']);
    $oldCover = 'covers/old-cover.png';
    Storage::disk('public')->put($oldCover, 'old cover');

    $book = Book::create([
        'title' => 'Libro original',
        'author' => 'Autora de prueba',
        'genre_id' => $genre->id,
        'published_year' => 2025,
        'description' => 'Descripción original',
        'cover' => $oldCover,
    ]);

    $newCover = UploadedFile::fake()->createWithContent(
        'new-cover.png',
        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
    );

    $response = $this->put(route('books.update', $book), [
        'title' => 'Libro actualizado',
        'author' => 'Autora de prueba',
        'genre_id' => $genre->id,
        'published_year' => 2026,
        'description' => 'Descripción actualizada',
        'cover' => $newCover,
    ]);

    $response
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success', 'Libro actualizado correctamente.');

    $book->refresh();
    expect($book->cover)->toStartWith('covers/');

    Storage::disk('public')->assertMissing($oldCover);
    Storage::disk('public')->assertExists($book->cover);

    $this->get(route('books.index'))
        ->assertOk()
        ->assertSeeText('Libro actualizado correctamente.');
});
