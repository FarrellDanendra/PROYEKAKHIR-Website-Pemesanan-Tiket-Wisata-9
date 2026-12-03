<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengajuanPengelolaRequest;
use App\Models\Notifikasi;
use App\Models\PengajuanPengelola;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanPengelolaController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user();
        $pengajuanTerakhir = $user->latestPengajuanPengelola()->with('verifikator')->first();
        $bolehMengajukan = ! $pengajuanTerakhir || $pengajuanTerakhir->isDitolak();

        return view('pengajuan-pengelola.create', compact('pengajuanTerakhir', 'bolehMengajukan'));
    }

    public function store(StorePengajuanPengelolaRequest $request): RedirectResponse
    {
        $user = $request->user();

        $sudahAda = PengajuanPengelola::where('user_id', $user->id)
            ->whereIn('status', [PengajuanPengelola::STATUS_MENUNGGU, PengajuanPengelola::STATUS_DISETUJUI])
            ->exists();

        if ($sudahAda) {
            return redirect()
                ->route('pengajuan-pengelola.create')
                ->with('error', 'Anda sudah memiliki pengajuan yang sedang menunggu verifikasi atau telah disetujui.');
        }

        $validated = $request->validated();

        $ktpPath = $request->file('dokumen_ktp')->store('pengajuan-pengelola/ktp', 'public');
        $izinPath = $request->file('dokumen_izin')->store('pengajuan-pengelola/izin', 'public');

        $pengajuan = PengajuanPengelola::create([
            'user_id' => $user->id,
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'email_kontak' => strtolower(trim($validated['email_kontak'])),
            'no_telepon' => trim($validated['no_telepon']),
            'alamat' => trim($validated['alamat']),
            'nama_usaha' => trim($validated['nama_usaha']),
            'dokumen_ktp' => $ktpPath,
            'dokumen_izin' => $izinPath,
            'status' => PengajuanPengelola::STATUS_MENUNGGU,
        ]);

        Notifikasi::kirimKeAdmin(
            'Pengajuan Pengelola Baru',
            "{$user->name} ({$pengajuan->nama_usaha}) mengajukan diri menjadi Pengelola Wisata.",
            route('admin.verifikasi-pengelola.index'),
            'pengajuan_pengelola'
        );

        return redirect()
            ->route('pengajuan-pengelola.create')
            ->with('success', 'Pengajuan menjadi Pengelola Wisata berhasil dikirim dan berstatus Menunggu Verifikasi.');
    }

    public function dokumen(Request $request, PengajuanPengelola $pengajuan, string $jenis): StreamedResponse
    {
        $user = $request->user();
        if (! $user->hasRole('admin') && $pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk melihat dokumen ini.');
        }

        $path = match ($jenis) {
            'ktp' => $pengajuan->dokumen_ktp,
            'izin' => $pengajuan->dokumen_izin,
            default => null,
        };

        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return Storage::disk('public')->response($path);
    }
}
