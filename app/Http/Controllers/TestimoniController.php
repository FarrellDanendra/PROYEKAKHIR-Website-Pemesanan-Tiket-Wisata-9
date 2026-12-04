<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use App\Models\Wisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimoniController extends Controller
{
    public function store(Request $request, Wisata $wisata): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'numeric', 'min:0.5', 'max:5'],
            'pesan' => ['required', 'string', 'max:1000'],
            'media.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm', 'max:20480'],
        ], [
            'rating.required' => 'Rating bintang wajib dipilih.',
            'pesan.required' => 'Pesan testimoni wajib diisi.',
        ]);

        $mediaItems = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mime = $file->getMimeType() ?: 'image/jpeg';
                $type = str_starts_with($mime, 'video/') ? 'video' : 'image';
                $path = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
                $mediaItems[] = [
                    'type' => $type,
                    'path' => $path,
                ];
            }
        }

        Testimoni::create([
            'user_id' => $request->user()->id,
            'wisata_id' => $wisata->id,
            'rating' => round((float) $validated['rating'] * 2) / 2,
            'pesan' => $validated['pesan'],
            'media' => $mediaItems,
        ]);

        return back()->with('success', 'Terima kasih! Testimoni dan rating Anda berhasil ditambahkan.');
    }

    public function destroy(Request $request, Testimoni $testimoni): RedirectResponse
    {
        if ($testimoni->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus ulasan milik orang lain.');
        }

        if (is_array($testimoni->media)) {
            foreach ($testimoni->media as $m) {
                $path = $m['path'] ?? null;
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $testimoni->delete();

        return back()->with('success', 'Ulasan Anda berhasil dihapus.');
    }
}
