<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    // GET /api/books (publik)
    public function index(): JsonResponse
    {
        return response()->json(Book::latest()->get());
    }

    // GET /api/books/{id} (publik)
    public function show($id): JsonResponse
    {
        return response()->json($this->findBook($id));
    }

    // POST /api/books (wajib login)
    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->storeCover($request->file('cover'));
        }

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    // PATCH /api/books/{id} (wajib login)
    // Jika mengirim cover, gunakan POST + field _method=PATCH
    public function update(UpdateBookRequest $request, $id): JsonResponse
    {
        $book = $this->findBook($id);
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);

        if ($request->hasFile('cover')) {
            // Ganti sampul lama dengan yang baru
            $this->deleteCover($book);
            $data['cover'] = $this->storeCover($request->file('cover'));
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCover($book);
            $data['cover'] = null;
        }

        $book->update($data);

        return response()->json($book);
    }

    // DELETE /api/books/{id} (wajib login)
    public function destroy($id): JsonResponse
    {
        $book = $this->findBook($id);
        $this->deleteCover($book);
        $book->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }

    // GET /api/books/{id}/cover (publik)
    public function cover($id): StreamedResponse
    {
        $book = $this->findBook($id);

        if (! $book->cover || ! Storage::disk('local')->exists($book->cover)) {
            abort(404, 'Sampul tidak ditemukan');
        }

        return Storage::disk('local')->response($book->cover, null, [], 'inline');
    }

    private function findBook($id): Book
    {
        $book = Book::find($id);

        if (! $book) {
            abort(404, 'Buku tidak ditemukan');
        }

        return $book;
    }

    private function storeCover(UploadedFile $file): string
    {
        return $file->store('covers', 'local'); // storage/app/private/covers
    }

    private function deleteCover(Book $book): void
    {
        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }
    }
}