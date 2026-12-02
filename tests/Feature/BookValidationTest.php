<?php

use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
