<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pemesanan;
use App\Models\PromoTiket;
use App\Models\Wisata;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PemesananController extends Controller
{
    private function authorizeAccess(Request $request, Pemesanan $pemesanan): void
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return;
        }

        if ($pemesanan->user_id === $user->id) {
            return;
        }

        if ($user->hasRole('pengelola') && $pemesanan->wisata && $pemesanan->wisata->user_id === $user->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke data pemesanan ini.');
    }

    public function index(Request $request): View
    {
        Pemesanan::syncExpiredStatuses();

        $user = $request->user();
        $query = Pemesanan::with(['wisata', 'user'])->latest();

        $tab = $request->query('tab', 'kelola');

        if ($user->hasRole('wisatawan')) {
            $query->where('user_id', $user->id);
        } elseif ($user->hasRole('pengelola')) {
            if ($tab === 'saya') {
                $query->where('user_id', $user->id);
            } else {
                $query->whereHas('wisata', fn ($q) => $q->where('user_id', $user->id));
            }
        } elseif ($user->hasRole('admin')) {
            if ($tab === 'saya') {
                $query->where('user_id', $user->id);
            }
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->input('tanggal'));
        }

        if ($request->filled('bulan')) {
            $bulanInput = $request->input('bulan');
            if (str_contains($bulanInput, '-')) {
                [$tahun, $bulan] = explode('-', $bulanInput);
                $query->whereYear('tanggal_kunjungan', (int) $tahun)
                      ->whereMonth('tanggal_kunjungan', (int) $bulan);
            } else {
                $query->whereMonth('tanggal_kunjungan', (int) $bulanInput);
            }
        }

        if ($request->filled('wisata_id')) {
            $query->where('wisata_id', $request->input('wisata_id'));
        }

        $pemesanans = $query->paginate(10)->withQueryString();

        $destinasis = ($user->hasRole('pengelola') && $tab !== 'saya')
            ? Wisata::where('user_id', $user->id)->orderBy('nama')->get()
            : Wisata::orderBy('nama')->get();

        return view('pemesanan.index', compact('pemesanans', 'destinasis', 'tab'));
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $request->validate([
            'wisata_id' => ['required', 'exists:wisatas,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tiket' => ['nullable', 'integer', 'between:1,20'],
        ]);

        $wisata = Wisata::findOrFail($request->query('wisata_id'));
        $tanggalKunjungan = $request->query('tanggal_kunjungan');

        if ($wisata->isTutupPadaTanggal($tanggalKunjungan)) {
            return redirect()->route('wisata.show', $wisata)->with('error', 'Destinasi wisata tutup pada tanggal tersebut. Silakan pilih tanggal lain.');
        }

        $jumlahTiket = (int) $request->query('jumlah_tiket', 1);
        $totalHarga = $wisata->harga_tiket * $jumlahTiket;
        $pemesanan = null;

        return view('pemesanan.pembayaran', compact('wisata', 'tanggalKunjungan', 'jumlahTiket', 'totalHarga', 'pemesanan'));
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wisata_id' => ['required', 'exists:wisatas,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tiket' => ['required', 'integer', 'between:1,20'],
            'nama_pemesan' => ['required', 'string', 'max:255'],
            'email_pemesan' => ['required', 'email', 'max:255'],
            'no_telepon' => ['required', 'regex:/^[0-9]{12,13}$/'],
            'alamat' => ['required', 'string', 'max:500'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
        ], [
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.regex' => 'Nomor telepon wajib diisi minimal 12 angka dan maksimal 13 angka (hanya angka).',
        ]);

        $wisata = Wisata::findOrFail($validated['wisata_id']);

        if ($wisata->isTutupPadaTanggal($validated['tanggal_kunjungan'])) {
            return redirect()->route('wisata.show', $wisata)->with('error', 'Destinasi wisata tutup pada tanggal tersebut.');
        }

        $subtotal = $wisata->harga_tiket * $validated['jumlah_tiket'];
        $diskon = 0;
        $kodePromo = null;

        if (! empty($validated['kode_promo'])) {
            $kodeInput = strtoupper(trim($validated['kode_promo']));
            $promo = PromoTiket::where('kode', $kodeInput)->first();
            if (! $promo || ! $promo->isValidForWisata($wisata->id)) {
                return back()->withErrors(['kode_promo' => 'Kode promo tidak valid, sudah digunakan, kadaluarsa, atau tidak berlaku untuk destinasi ini.'])->withInput();
            }
            $diskon = (int) round($subtotal * ($promo->diskon_persen / 100));
            $kodePromo = $promo->kode;
        }

        $pemesanan = new Pemesanan([
            'kode_tiket' => 'TKT-' . strtoupper(Str::random(8)),
            'wisata_id' => $wisata->id,
            'nama_pemesan' => $validated['nama_pemesan'],
            'email_pemesan' => $validated['email_pemesan'],
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
            'metode_pembayaran' => null,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jumlah_tiket' => $validated['jumlah_tiket'],
            'total_harga' => max(0, $subtotal - $diskon),
            'kode_promo' => $kodePromo,
            'diskon' => $diskon,
            'status' => 'pending',
            'batas_bayar' => Carbon::now()->addMinutes(5),
        ]);
        $pemesanan->user_id = $request->user()->id;
        $pemesanan->save();

        // Simpan pembaruan nomor telepon & alamat ke data pengguna
        $request->user()->update([
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
        ]);

        Notifikasi::kirim(
            $request->user()->id,
            'Pembayaran Pending',
            "Pesanan {$pemesanan->kode_tiket} untuk {$wisata->nama} berstatus pending. Pilih metode pembayaran sebelum batas waktu 5 menit habis.",
            route('pemesanan.pay', $pemesanan),
            'status_tiket'
        );

        return redirect()->route('pemesanan.pay', $pemesanan);
    }

    public function payPending(Request $request, Pemesanan $pemesanan): View|RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();
        $this->authorizeAccess($request, $pemesanan);

        if (! $pemesanan->isPendingActive()) {
            return redirect()->route('pemesanan.index', ['tab' => 'saya'])->with('error', 'Pemesanan tidak dapat dibayar atau batas waktu 5 menit telah habis.');
        }

        $wisata = $pemesanan->wisata;
        $tanggalKunjungan = $pemesanan->tanggal_kunjungan->toDateString();
        $jumlahTiket = $pemesanan->jumlah_tiket;
        $totalHarga = $pemesanan->total_harga;

        return view('pemesanan.pembayaran', compact('wisata', 'tanggalKunjungan', 'jumlahTiket', 'totalHarga', 'pemesanan'));
    }

    public function processPending(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();
        $this->authorizeAccess($request, $pemesanan);

        if (! $pemesanan->isPendingActive()) {
            return redirect()->route('pemesanan.index', ['tab' => 'saya'])->with('error', 'Batas waktu pembayaran 5 menit telah habis.');
        }

        if (in_array($request->input('action'), ['kembali', 'bayar_nanti'], true)) {
            return redirect()->route('pemesanan.index', ['tab' => 'saya'])
                ->with('info', 'Pembayaran disimpan sebagai pending. Selesaikan pembayaran sebelum batas waktu 5 menit habis.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:150'],
        ], [
            'metode_pembayaran.required' => 'Silakan pilih salah satu metode pembayaran yang tersedia.',
        ]);

        $pemesanan->update([
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status' => 'paid',
            'batas_bayar' => null,
            'paid_at' => Carbon::now(),
        ]);

        if ($pemesanan->kode_promo) {
            $promo = PromoTiket::where('kode', $pemesanan->kode_promo)->first();
            if ($promo && $promo->tipe_promo === 'sekali_pakai') {
                $promo->update(['sudah_digunakan' => true]);
            }
        }

        Notifikasi::kirim(
            $pemesanan->user_id,
            'Pembayaran Berhasil (Paid)',
            "Pembayaran tiket {$pemesanan->kode_tiket} untuk " . ($pemesanan->wisata->nama ?? 'destinasi') . " berhasil dilunasi.",
            route('pemesanan.show', $pemesanan),
            'status_tiket'
        );

        return redirect()->route('pemesanan.index', ['tab' => 'saya'])->with('success', 'Pembayaran tiket ' . $pemesanan->kode_tiket . ' berhasil!');
    }

    public function show(Request $request, Pemesanan $pemesanan): View
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();
        $this->authorizeAccess($request, $pemesanan);
        $pemesanan->load(['wisata.kategori', 'user', 'petugas']);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function invoice(Request $request, Pemesanan $pemesanan): Response|RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();
        $this->authorizeAccess($request, $pemesanan);

        if (! in_array($pemesanan->status, ['paid', 'sudah_digunakan'], true)) {
            return redirect()->route('pemesanan.index')->with('error', 'Invoice hanya tersedia untuk tiket yang sudah dibayar.');
        }

        $pemesanan->load(['wisata.kategori', 'user']);
        $pdf = Pdf::loadView('pemesanan.invoice', compact('pemesanan'));

        return $pdf->download('invoice-' . $pemesanan->kode_tiket . '.pdf');
    }

    public function refundForm(Request $request, Pemesanan $pemesanan): View|RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();

        if ($pemesanan->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $pemesanan->isRefundable()) {
            return redirect()->route('pemesanan.index')->with('error', 'Tiket tidak memenuhi syarat refund.');
        }

        $pemesanan->load('wisata');

        return view('pemesanan.refund', compact('pemesanan'));
    }

    public function refundStore(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();

        if ($pemesanan->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $pemesanan->isRefundable()) {
            return redirect()->route('pemesanan.index')->with('error', 'Tiket tidak dapat di-refund karena sudah kadaluarsa, digunakan, atau belum paid.');
        }

        $validated = $request->validate([
            'alasan_refund' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan_refund.required' => 'Alasan pengajuan refund wajib diisi.',
        ]);

        $pemesanan->update([
            'status' => 'refund',
            'alasan_refund' => $validated['alasan_refund'],
            'refund_requested_at' => Carbon::now(),
        ]);

        Notifikasi::kirim(
            $pemesanan->user_id,
            'Pengajuan Refund Dikirim',
            "Pengajuan refund untuk tiket {$pemesanan->kode_tiket} sedang menunggu tinjauan Admin/Pengelola.",
            route('pemesanan.show', $pemesanan),
            'status_tiket'
        );

        if ($pemesanan->wisata && $pemesanan->wisata->user_id) {
            Notifikasi::kirim(
                $pemesanan->wisata->user_id,
                'Pengajuan Refund Masuk',
                "Terdapat pengajuan refund baru untuk tiket {$pemesanan->kode_tiket} ({$pemesanan->wisata->nama}).",
                route('pemesanan.show', $pemesanan),
                'refund_masuk'
            );
        }

        return redirect()->route('pemesanan.index')->with('success', 'Pengajuan refund untuk tiket ' . $pemesanan->kode_tiket . ' telah dikirim.');
    }

    public function refundDecision(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $this->authorizeAccess($request, $pemesanan);

        if ($pemesanan->status !== 'refund') {
            return redirect()->route('pemesanan.show', $pemesanan)->with('error', 'Pemesanan ini tidak sedang mengajukan refund.');
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:setujui,tolak'],
        ]);

        if ($validated['decision'] === 'setujui') {
            $pemesanan->update([
                'status' => 'refund_berhasil',
                'refund_processed_at' => Carbon::now(),
            ]);
            Notifikasi::kirim(
                $pemesanan->user_id,
                'Refund Berhasil Disetujui',
                "Pengajuan refund untuk tiket {$pemesanan->kode_tiket} telah disetujui. Dana akan dikembalikan ke rekening Anda.",
                route('pemesanan.show', $pemesanan),
                'status_tiket'
            );
            $msg = 'Refund disetujui. Status pemesanan berubah menjadi Refund Berhasil.';
        } else {
            $pemesanan->update([
                'status' => 'paid',
                'refund_processed_at' => Carbon::now(),
            ]);
            Notifikasi::kirim(
                $pemesanan->user_id,
                'Pengajuan Refund Ditolak',
                "Pengajuan refund untuk tiket {$pemesanan->kode_tiket} ditolak. Status tiket Anda kembali menjadi Paid.",
                route('pemesanan.show', $pemesanan),
                'status_tiket'
            );
            $msg = 'Refund ditolak. Status pemesanan dikembalikan menjadi Paid.';
        }

        return redirect()->route('pemesanan.show', $pemesanan)->with('success', $msg);
    }

    public function destroy(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $this->authorizeAccess($request, $pemesanan);
        $pemesanan->delete();

        return redirect()->route('pemesanan.index')->with('success', 'Data pemesanan tiket berhasil dihapus!');
    }
}