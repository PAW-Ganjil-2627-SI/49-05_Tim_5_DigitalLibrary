<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Halaman utama mengarahkan pengguna ke katalog buku.
     */
    public function test_the_application_redirects_to_book_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/buku');
    }
}