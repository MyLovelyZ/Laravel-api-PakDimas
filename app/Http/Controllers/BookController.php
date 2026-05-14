<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BookController extends Controller
{
    #[OA\Get(
        path: '/api/books',
        tags: ['Books'],
        summary: 'Ambil semua data buku',
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 401, description: 'Unauthorized')
        ]
    )]
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load category jika perlu: Book::with('category')->get();
        $books = Book::all();
        
        return response()->json([
            'status' => 'success',
            'data' => $books,
            'message' => 'Data berhasil diambil'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * (Biarkan kosong jika ini murni API, karena form ada di frontend)
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string',
            'publisher' => 'required|string',
            'published_year' => 'required|integer',
            'status' => 'required'
        ]);

        // 2. Simpan ke database dengan mapping kolom
        $book = Book::create([
            'judul'        => $request->title,
            'penulis'      => $request->author,
            'penerbit'     => $request->publisher,
            'tahun_terbit' => $request->published_year,
            'status'       => $request->status,
        ]);

        // 3. Return response JSON
        return response()->json([
            'status' => 'success',
            'data' => $book,
            'message' => 'Data berhasil ditambahkan'
        ], 201); // 201 Created
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Contoh implementasi untuk mengambil 1 data spesifik
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $book,
            'message' => 'Detail data berhasil diambil'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * (Sama seperti create, biarkan kosong untuk API)
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Nantinya logika update ditaruh di sini
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'title' => 'string|max:255',
            'author' => 'string',
            'publisher' => 'string',
            'published_year' => 'integer',
            'status' => 'required'
        ]);

        $book->update([
            'judul'        => $request->title ?? $book->judul,
            'penulis'      => $request->author ?? $book->penulis,
            'penerbit'     => $request->publisher ?? $book->penerbit,
            'tahun_terbit' => $request->published_year ?? $book->tahun_terbit,
            'status'       => $request->status ?? $book->status,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $book,
            'message' => 'Data berhasil diupdate'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}