<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class BukuApiController extends Controller
{
    // Menampilkan semua data buku
    public function index()
    {
        try {
            $buku = Buku::all();

            return response()->json([
                'status' => true,
                'pesan' => 'Data buku berhasil ditampilkan.',
                'data' => $buku
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Gagal menampilkan data buku: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat menampilkan data buku.',
                'data' => null
            ], 500);
        }
    }

    // Menambahkan data buku
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kode_buku' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('bukus', 'kode_buku')
                ],
                'judul_buku' => 'required|string|max:255',
                'penulis' => 'required|string|max:255',
                'stok' => 'required|integer|min:0',
            ]);

            $buku = Buku::create($validated);

            return response()->json([
                'status' => true,
                'pesan' => 'Buku berhasil ditambahkan.',
                'data' => $buku
            ], 201);

        } catch (ValidationException $e) {
            throw $e;

        } catch (HttpExceptionInterface $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Gagal menambahkan buku: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat menambahkan buku.',
                'data' => null
            ], 500);
        }
    }

    // Menampilkan detail buku
    public function show($id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                abort(404, 'Buku tidak ditemukan.');
            }

            return response()->json([
                'status' => true,
                'pesan' => 'Detail buku berhasil ditampilkan.',
                'data' => $buku
            ], 200);

        } catch (HttpExceptionInterface $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Gagal menampilkan detail buku: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat menampilkan detail buku.',
                'data' => null
            ], 500);
        }
    }

    // Memperbarui data buku
    public function update(Request $request, $id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                abort(404, 'Buku tidak ditemukan.');
            }

            $validated = $request->validate([
                'kode_buku' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('bukus', 'kode_buku')->ignore($buku->id)
                ],
                'judul_buku' => 'required|string|max:255',
                'penulis' => 'required|string|max:255',
                'stok' => 'required|integer|min:0',
            ]);

            $buku->update($validated);

            return response()->json([
                'status' => true,
                'pesan' => 'Buku berhasil diperbarui.',
                'data' => $buku->fresh()
            ], 200);

        } catch (ValidationException $e) {
            throw $e;

        } catch (HttpExceptionInterface $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui buku: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat memperbarui buku.',
                'data' => null
            ], 500);
        }
    }

    // Menghapus data buku
    public function destroy($id)
    {
        try {
            $buku = Buku::find($id);

            if (!$buku) {
                abort(404, 'Buku tidak ditemukan.');
            }

            $buku->delete();

            return response()->json([
                'status' => true,
                'pesan' => 'Buku berhasil dihapus.',
                'data' => null
            ], 200);

        } catch (HttpExceptionInterface $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Gagal menghapus buku: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan saat menghapus buku.',
                'data' => null
            ], 500);
        }
    }
}
