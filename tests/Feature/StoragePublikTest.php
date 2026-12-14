<?php

namespace App\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Tests\TestCase;

class StoragePublikTest extends TestCase
{
    public function test_berkas_disk_public_disajikan_tanpa_symlink(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('roti.jpg')->store('produk', 'public');

        $this->get('/storage/'.$path)->assertOk();
    }

    public function test_berkas_tidak_ada_atau_traversal_mengembalikan_404(): void
    {
        Storage::fake('public');

        $this->get('/storage/produk/tidak-ada.jpg')->assertNotFound();
        $this->get('/storage/..%2F..%2F.env')->assertNotFound();
    }
}
