<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\PenarikanDana;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenarikanDanaController extends Controller
{
    /**
     * Hitung total pemasukan, total pengeluaran, dan saldo tersedia pengelola.
     */
    private function hitungRingkasanSaldo(int $userId): array
    {
        $totalPemasukan = (float) (DB::table('pemesanans')
            ->join('wisatas', 'pemesanans.wisata_id', '=', 'wisatas.id')
            ->where('wisatas.user_id', $userId)
            ->whereIn('pemesanans.status', ['paid', 'sudah_digunakan'])
            ->sum('pemesanans.total_harga') ?? 0);

        $totalPengeluaran = (float) (DB::table('penarikan_danas')
            ->where('user_id', $userId)
            ->where('status', 'berhasil')
            ->sum('nominal') ?? 0);

        $saldoTersedia = max(0, $totalPemasukan - $totalPengeluaran);

        return [
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoTersedia' => $saldoTersedia,
        ];
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $ringkasan = $this->hitungRingkasanSaldo($user->id);

        $riwayatPenarikan = PenarikanDana::where('user_id', $user->id)
            ->latest('tanggal_penarikan')
            ->paginate(10)
            ->withQueryString();

        $idempotencyKey = (string) Str::uuid();

        return view('pengelola.penarikan.index', array_merge($ringkasan, [
            'riwayatPenarikan' => $riwayatPenarikan,
            'idempotencyKey' => $idempotencyKey,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nominal' => ['required', 'integer', 'min:1'],
            'metode_tujuan' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'idempotency_key' => ['required', 'string', 'max:64'],
        ], [
            'nominal.required' => 'Nominal penarikan wajib diisi.',
            'nominal.integer' => 'Nominal penarikan harus berupa angka bulat.',
            'nominal.min' => 'Nominal penarikan minimal Rp 1.',
            'metode_tujuan.required' => 'Bank / E-Wallet tujuan wajib diisi.',
            'nomor_rekening.required' => 'Nomor rekening / akun tujuan wajib diisi.',
            'idempotency_key.required' => 'Token transaksi tidak valid. Silakan muat ulang halaman.',
        ]);

        $user = $request->user();
        $nominal = (int) $validated['nominal'];

        $hasil = DB::transaction(function () use ($user, $validated, $nominal) {
            // Kunci baris user untuk mencegah race condition atau pengurangan saldo ganda
            User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            if (PenarikanDana::where('idempotency_key', $validated['idempotency_key'])->exists()) {
                throw ValidationException::withMessages([
                    'nominal' => 'Permintaan penarikan ini sudah diproses sebelumnya. Silakan muat ulang halaman untuk penarikan baru.',
                ]);
            }

            $ringkasan = $this->hitungRingkasanSaldo($user->id);
            $saldoTersedia = $ringkasan['saldoTersedia'];

            if ($saldoTersedia <= 0 || $nominal > $saldoTersedia) {
                throw ValidationException::withMessages([
                    'nominal' => 'Penarikan ditolak. Nominal melebihi saldo pendapatan yang tersedia (Saldo tersedia: Rp ' . number_format($saldoTersedia, 0, ',', '.') . ').',
                ]);
            }

            $keterangan = filled($validated['keterangan'] ?? null)
                ? trim($validated['keterangan'])
                : 'Penarikan saldo pendapatan pengelola';

            $penarikan = PenarikanDana::create([
                'kode_penarikan' => 'WD-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'nominal' => $nominal,
                'metode_tujuan' => trim($validated['metode_tujuan']),
                'nomor_rekening' => trim($validated['nomor_rekening']),
                'keterangan' => $keterangan,
                'status' => 'berhasil',
                'idempotency_key' => $validated['idempotency_key'],
                'tanggal_penarikan' => Carbon::now(),
            ]);

            return [
                'penarikan' => $penarikan,
                'sisaSaldo' => $saldoTersedia - $nominal,
            ];
        });

        Notifikasi::kirim(
            $user->id,
            'Penarikan Dana Berhasil',
            'Penarikan dana ' . $hasil['penarikan']->kode_penarikan . ' sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil dicatat. Saldo akhir: Rp ' . number_format($hasil['sisaSaldo'], 0, ',', '.') . '.',
            route('pengelola.penarikan.index'),
            'penarikan_dana'
        );

        return redirect()->route('pengelola.penarikan.index')->with(
            'success',
            'Penarikan dana sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil! Saldo akhir Anda sekarang Rp ' . number_format($hasil['sisaSaldo'], 0, ',', '.') . '.'
        );
    }
}
