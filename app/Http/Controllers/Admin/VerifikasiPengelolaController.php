<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PengajuanPengelola;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class VerifikasiPengelolaController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'semua');

        $query = PengajuanPengelola::with(['user', 'verifikator'])
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 WHEN status = 'ditolak' THEN 1 ELSE 2 END")
            ->latest();

        if (in_array($statusFilter, [
            PengajuanPengelola::STATUS_MENUNGGU,
            PengajuanPengelola::STATUS_DISETUJUI,
            PengajuanPengelola::STATUS_DITOLAK,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($request->filled('cari')) {
            $cari = trim((string) $request->input('cari'));
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nama_usaha', 'like', "%{$cari}%")
                    ->orWhere('email_kontak', 'like', "%{$cari}%");
            });
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        $counts = [
            'menunggu' => PengajuanPengelola::where('status', PengajuanPengelola::STATUS_MENUNGGU)->count(),
            'disetujui' => PengajuanPengelola::where('status', PengajuanPengelola::STATUS_DISETUJUI)->count(),
            'ditolak' => PengajuanPengelola::where('status', PengajuanPengelola::STATUS_DITOLAK)->count(),
        ];

        return view('admin.verifikasi-pengelola.index', compact('pengajuans', 'statusFilter', 'counts'));
    }

    public function approve(Request $request, PengajuanPengelola $pengajuan): RedirectResponse
    {
        if (! $pengajuan->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini sudah diverifikasi sebelumnya.');
        }

        $admin = $request->user();

        DB::transaction(function () use ($pengajuan, $admin) {
            $pengajuan->update([
                'status' => PengajuanPengelola::STATUS_DISETUJUI,
                'catatan_admin' => null,
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_at' => now(),
            ]);

            $pemohon = $pengajuan->user;
            if ($pemohon) {
                $pemohon->update(['role' => 'pengelola']);
                $pemohon->syncRoles(['pengelola']);
                $pemohon->unsetRelation('roles');
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($pengajuan->user) {
            Notifikasi::kirim(
                $pengajuan->user_id,
                'Pengajuan Pengelola Disetujui',
                "Selamat! Pengajuan Anda ({$pengajuan->nama_usaha}) telah disetujui admin. Akun Anda sekarang memiliki akses Pengelola Wisata.",
                route('pengelola.dashboard'),
                'pengajuan_disetujui'
            );
        }

        return back()->with('success', "Pengajuan {$pengajuan->nama_lengkap} disetujui dan role akun otomatis diubah menjadi Pengelola Wisata.");
    }

    public function reject(Request $request, PengajuanPengelola $pengajuan): RedirectResponse
    {
        if (! $pengajuan->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini sudah diverifikasi sebelumnya.');
        }

        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Catatan alasan penolakan wajib diisi.',
            'catatan_admin.min' => 'Catatan alasan penolakan minimal 5 karakter.',
        ]);

        $pengajuan->update([
            'status' => PengajuanPengelola::STATUS_DITOLAK,
            'catatan_admin' => trim($validated['catatan_admin']),
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_at' => now(),
        ]);

        if ($pengajuan->user) {
            Notifikasi::kirim(
                $pengajuan->user_id,
                'Pengajuan Pengelola Ditolak',
                "Pengajuan Anda ({$pengajuan->nama_usaha}) ditolak dengan catatan: {$pengajuan->catatan_admin}",
                route('pengajuan-pengelola.create'),
                'pengajuan_ditolak'
            );
        }

        return back()->with('success', "Pengajuan {$pengajuan->nama_lengkap} telah ditolak beserta catatan alasan.");
    }
}
