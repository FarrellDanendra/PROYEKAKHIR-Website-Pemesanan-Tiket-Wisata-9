<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pemesanan;
use App\Models\PromoTiket;
use App\Models\Wisata;
use App\Rules\GmailEmail;
use App\Rules\ValidPersonName;
use App\Rules\ValidPhoneNumber;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PemesananController extends Controller
{
    private function authorizeAccess(Request $request, Pemesanan $pemesanan): void
    {
        $user = $request->user();

        if ($user->hasRole('wisatawan') && $pemesanan->user_id === $user->id) {
            return;
        }

        if ($user->hasRole('pengelola') && $pemesanan->wisata && $pemesanan->wisata->user_id === $user->id) {
            return;
        }

        abort(403, 'Role atau akun Anda tidak memiliki akses untuk mengelola data pemesanan ini.');
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('wisatawan')) {
            return redirect()->route('wisatawan.dashboard', $request->query());
        }

        if (! $user->hasRole('pengelola')) {
            abort(403, 'Role Anda tidak sesuai untuk mengelola data pemesanan.');
        }

        Pemesanan::syncExpiredStatuses();

        $query = Pemesanan::with(['wisata', 'user'])
            ->whereHas('wisata', fn ($q) => $q->where('user_id', $user->id))
            ->latest();

        $this->applyFilters($request, $query);

        $pemesanans = $query->paginate(10)->withQueryString();
        $destinasis = Wisata::where('user_id', $user->id)->orderBy('nama')->get();

        return view('pemesanan.index', compact('pemesanans', 'destinasis'));
    }

    public function wisatawanDashboard(Request $request): View
    {
        Pemesanan::syncExpiredStatuses();

        $user = $request->user();
        $query = Pemesanan::with(['wisata', 'user'])
            ->where('user_id', $user->id)
            ->latest();

        $this->applyFilters($request, $query);

        $pemesanans = $query->paginate(10)->withQueryString();
        $destinasis = Wisata::orderBy('nama')->get();

        return view('wisatawan.dashboard', compact('pemesanans', 'destinasis'));
    }

    private function applyFilters(Request $request, $query): void
    {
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
    }

    public function checkout(Request $request): Response|RedirectResponse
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
        $checkoutToken = (string) Str::uuid();

        return response()
            ->view('pemesanan.pembayaran', compact('wisata', 'tanggalKunjungan', 'jumlahTiket', 'totalHarga', 'pemesanan', 'checkoutToken'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $checkoutToken = trim((string) $request->input('checkout_token', ''));

        if ($checkoutToken !== '') {
            $existingOrder = Pemesanan::where('checkout_token', $checkoutToken)->first();
            if ($existingOrder) {
                return back()
                    ->withErrors([
                        'checkout_token' => "Pesanan untuk formulir ini sudah tercatat ({$existingOrder->kode_tiket}). Silakan cek halaman Dashboard Anda untuk menghindari pemesanan ganda.",
                    ])
                    ->with('error', "Pesanan {$existingOrder->kode_tiket} sudah tercatat. Anda tidak dapat mengirim ulang formulir yang sama.")
                    ->withInput();
            }
        }

        $wisata = Wisata::findOrFail($request->input('wisata_id'));
        $isBayarNanti = in_array($request->input('action'), ['kembali', 'bayar_nanti'], true);

        $allowedMethods = collect($wisata->daftarMetodePembayaran())
            ->map(fn ($m) => trim($m['nama']) . ' (' . trim($m['nomor']) . ')')
            ->all();

        $rules = [
            'checkout_token' => ['required', 'string', 'max:64'],
            'wisata_id' => ['required', 'exists:wisatas,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tiket' => ['required', 'integer', 'between:1,20'],
            'nama_pemesan' => ['required', 'string', 'max:255', new ValidPersonName()],
            'email_pemesan' => ['required', 'string', 'lowercase', 'email', 'max:255', new GmailEmail()],
            'no_telepon' => ['required', new ValidPhoneNumber()],
            'alamat' => ['required', 'string', 'max:500'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
        ];

        if (! $isBayarNanti) {
            $rules['metode_pembayaran'] = ['required', 'string', 'max:255', Rule::in($allowedMethods)];
            $rules['bukti_pembayaran'] = ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
        } else {
            $rules['metode_pembayaran'] = ['nullable', 'string', 'max:255'];
            $rules['bukti_pembayaran'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
        }

        $validated = $request->validate($rules, [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'email_pemesan.required' => 'Email pemesan wajib diisi.',
            'email_pemesan.email' => 'Format email tidak valid.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'metode_pembayaran.required' => 'Silakan pilih salah satu metode pembayaran yang tersedia.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid untuk destinasi ini.',
            'bukti_pembayaran.required' => 'Foto bukti pembayaran wajib diunggah untuk melakukan pembayaran sekarang.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berformat jpeg, png, jpg, atau webp.',
            'bukti_pembayaran.max' => 'Ukuran foto bukti pembayaran maksimal 2 MB.',
        ]);

        if ($wisata->isTutupPadaTanggal($validated['tanggal_kunjungan'])) {
            return redirect()->route('wisata.show', $wisata)->with('error', 'Destinasi wisata tutup pada tanggal tersebut.');
        }

        // Cek lagi apakah wisatawan sudah memiliki pesanan aktif pending/proses yang identik (mencegah klik back berulang)
        $duplicateActive = Pemesanan::where('user_id', $request->user()->id)
            ->where('wisata_id', $wisata->id)
            ->whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])
            ->whereIn('status', ['pending', 'proses'])
            ->where(function ($q) {
                $q->where('status', 'proses')
                  ->orWhereNull('batas_bayar')
                  ->orWhere('batas_bayar', '>', Carbon::now());
            })
            ->first();

        if ($duplicateActive) {
            return back()
                ->withErrors([
                    'checkout_token' => "Anda masih memiliki pesanan aktif ({$duplicateActive->kode_tiket}) dengan status {$duplicateActive->status} untuk destinasi dan tanggal kunjungan ini. Silakan kelola atau lanjutkan pembayarannya di Dashboard Anda.",
                ])
                ->with('error', "Pesanan {$duplicateActive->kode_tiket} untuk destinasi & tanggal tersebut sudah ada di Dashboard Anda.")
                ->withInput();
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

        $buktiPath = null;
        if (! $isBayarNanti && $request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $pemesanan = DB::transaction(function () use ($request, $validated, $wisata, $subtotal, $diskon, $kodePromo, $isBayarNanti, $buktiPath) {
            $existing = Pemesanan::where('checkout_token', $validated['checkout_token'])->lockForUpdate()->first();
            if ($existing) {
                return null;
            }

            $order = new Pemesanan([
                'kode_tiket' => 'TKT-' . strtoupper(Str::random(8)),
                'checkout_token' => $validated['checkout_token'],
                'wisata_id' => $wisata->id,
                'nama_pemesan' => trim($validated['nama_pemesan']),
                'email_pemesan' => strtolower(trim($validated['email_pemesan'])),
                'no_telepon' => trim($validated['no_telepon']),
                'alamat' => trim($validated['alamat']),
                'metode_pembayaran' => $isBayarNanti ? null : $validated['metode_pembayaran'],
                'bukti_pembayaran' => $buktiPath,
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'jumlah_tiket' => $validated['jumlah_tiket'],
                'total_harga' => max(0, $subtotal - $diskon),
                'kode_promo' => $kodePromo,
                'diskon' => $diskon,
                'status' => $isBayarNanti ? 'pending' : 'proses',
                'batas_bayar' => $isBayarNanti ? Carbon::now()->addMinutes(5) : null,
                'paid_at' => null,
            ]);
            $order->user_id = $request->user()->id;
            $order->save();

            $request->user()->update([
                'no_telepon' => trim($validated['no_telepon']),
                'alamat' => trim($validated['alamat']),
            ]);

            return $order;
        });

        if (! $pemesanan) {
            if ($buktiPath && Storage::disk('public')->exists($buktiPath)) {
                Storage::disk('public')->delete($buktiPath);
            }

            return back()
                ->withErrors(['checkout_token' => 'Pesanan untuk formulir ini sudah tercatat sebelumnya.'])
                ->with('error', 'Pesanan untuk formulir ini sudah tercatat sebelumnya.');
        }

        if ($isBayarNanti) {
            Notifikasi::kirim(
                $request->user()->id,
                'Pembayaran Pending',
                "Pesanan {$pemesanan->kode_tiket} untuk {$wisata->nama} berstatus pending. Pilih metode dan unggah bukti pembayaran sebelum batas waktu 5 menit habis.",
                route('pemesanan.pay', $pemesanan),
                'status_tiket'
            );

            return redirect()->route('wisatawan.dashboard')
                ->with('info', "Pemesanan {$pemesanan->kode_tiket} disimpan sebagai pending. Selesaikan pembayaran dalam 5 menit.");
        }

        Notifikasi::kirim(
            $request->user()->id,
            'Pembayaran Sedang Diproses',
            "Bukti pembayaran tiket {$pemesanan->kode_tiket} untuk {$wisata->nama} telah dikirim dan sedang menunggu persetujuan pengelola.",
            route('pemesanan.show', $pemesanan),
            'status_tiket'
        );

        if ($wisata->user_id) {
            Notifikasi::kirim(
                $wisata->user_id,
                'Pembayaran Menunggu Verifikasi',
                "Wisatawan telah mengunggah bukti pembayaran untuk tiket {$pemesanan->kode_tiket} ({$wisata->nama}).",
                route('pemesanan.index'),
                'pembayaran_masuk'
            );
        }

        return redirect()->route('wisatawan.dashboard')
            ->with('success', "Pemesanan {$pemesanan->kode_tiket} berhasil dikirim! Status saat ini: Proses (menunggu persetujuan pengelola).");
    }

    public function payPending(Request $request, Pemesanan $pemesanan): Response|RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();

        if ($pemesanan->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pembayaran tiket ini.');
        }

        if (! $pemesanan->isPendingActive()) {
            return redirect()->route('wisatawan.dashboard')->with('error', 'Pemesanan tidak dapat dibayar atau batas waktu 5 menit telah habis.');
        }

        $wisata = $pemesanan->wisata;
        $tanggalKunjungan = $pemesanan->tanggal_kunjungan->toDateString();
        $jumlahTiket = $pemesanan->jumlah_tiket;
        $totalHarga = $pemesanan->total_harga;
        $checkoutToken = null;

        return response()
            ->view('pemesanan.pembayaran', compact('wisata', 'tanggalKunjungan', 'jumlahTiket', 'totalHarga', 'pemesanan', 'checkoutToken'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function processPending(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        Pemesanan::syncExpiredStatuses();
        $pemesanan->refresh();

        if ($pemesanan->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pembayaran tiket ini.');
        }

        if (! $pemesanan->isPendingActive()) {
            return redirect()->route('wisatawan.dashboard')->with('error', 'Batas waktu pembayaran 5 menit telah habis atau pesanan sudah diproses.');
        }

        if (in_array($request->input('action'), ['kembali', 'bayar_nanti'], true)) {
            return redirect()->route('wisatawan.dashboard')
                ->with('info', 'Pembayaran disimpan sebagai pending. Selesaikan pembayaran sebelum batas waktu 5 menit habis.');
        }

        $wisata = $pemesanan->wisata;
        $allowedMethods = collect($wisata ? $wisata->daftarMetodePembayaran() : Wisata::defaultMetodePembayaran())
            ->map(fn ($m) => trim($m['nama']) . ' (' . trim($m['nomor']) . ')')
            ->all();

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:255', Rule::in($allowedMethods)],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'metode_pembayaran.required' => 'Silakan pilih salah satu metode pembayaran yang tersedia.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid untuk destinasi ini.',
            'bukti_pembayaran.required' => 'Foto bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa file gambar.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berformat jpeg, png, jpg, atau webp.',
            'bukti_pembayaran.max' => 'Ukuran foto bukti pembayaran maksimal 2 MB.',
        ]);

        $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        $berhasil = DB::transaction(function () use ($pemesanan, $validated, $buktiPath) {
            $lockedPemesanan = Pemesanan::where('id', $pemesanan->id)->lockForUpdate()->firstOrFail();

            if (! $lockedPemesanan->isPendingActive()) {
                return false;
            }

            if ($lockedPemesanan->bukti_pembayaran && Storage::disk('public')->exists($lockedPemesanan->bukti_pembayaran)) {
                Storage::disk('public')->delete($lockedPemesanan->bukti_pembayaran);
            }

            $lockedPemesanan->update([
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'bukti_pembayaran' => $buktiPath,
                'status' => 'proses',
                'batas_bayar' => null,
                'paid_at' => null,
            ]);

            return true;
        });

        if (! $berhasil) {
            if (Storage::disk('public')->exists($buktiPath)) {
                Storage::disk('public')->delete($buktiPath);
            }

            return redirect()->route('wisatawan.dashboard')->with('error', 'Pembayaran tidak dapat diproses karena status pesanan telah berubah.');
        }

        $pemesanan->refresh();

        Notifikasi::kirim(
            $pemesanan->user_id,
            'Pembayaran Sedang Diproses',
            "Bukti pembayaran tiket {$pemesanan->kode_tiket} untuk " . ($pemesanan->wisata->nama ?? 'destinasi') . " telah diunggah dan menunggu persetujuan pengelola.",
            route('pemesanan.show', $pemesanan),
            'status_tiket'
        );

        if ($pemesanan->wisata && $pemesanan->wisata->user_id) {
            Notifikasi::kirim(
                $pemesanan->wisata->user_id,
                'Pembayaran Menunggu Verifikasi',
                "Wisatawan telah mengunggah bukti pembayaran untuk tiket {$pemesanan->kode_tiket} ({$pemesanan->wisata->nama}).",
                route('pemesanan.index'),
                'pembayaran_masuk'
            );
        }

        return redirect()->route('wisatawan.dashboard')
            ->with('success', 'Bukti pembayaran tiket ' . $pemesanan->kode_tiket . ' berhasil dikirim! Status sekarang: Proses.');
    }

    public function paymentDecision(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        $this->authorizeAccess($request, $pemesanan);

        if (! $request->user()->hasRole('pengelola')) {
            abort(403, 'Hanya pengelola pemilik wisata yang dapat memverifikasi pembayaran.');
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:setujui,tolak'],
        ]);

        $result = DB::transaction(function () use ($pemesanan, $validated) {
            $locked = Pemesanan::with('wisata')->where('id', $pemesanan->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'proses') {
                return ['ok' => false];
            }

            if ($validated['decision'] === 'setujui') {
                $locked->update([
                    'status' => 'paid',
                    'paid_at' => Carbon::now(),
                    'batas_bayar' => null,
                ]);

                if ($locked->kode_promo) {
                    $promo = PromoTiket::where('kode', $locked->kode_promo)->lockForUpdate()->first();
                    if ($promo && $promo->tipe_promo === 'sekali_pakai') {
                        $promo->update(['sudah_digunakan' => true]);
                    }
                }

                return ['ok' => true, 'decision' => 'setujui', 'order' => $locked];
            }

            if ($locked->bukti_pembayaran && Storage::disk('public')->exists($locked->bukti_pembayaran)) {
                Storage::disk('public')->delete($locked->bukti_pembayaran);
            }

            $locked->update([
                'status' => 'pending',
                'bukti_pembayaran' => null,
                'batas_bayar' => Carbon::now()->addMinutes(5),
                'paid_at' => null,
            ]);

            return ['ok' => true, 'decision' => 'tolak', 'order' => $locked];
        });

        if (! $result['ok']) {
            return back()->with('error', 'Pemesanan ini tidak berstatus proses.');
        }

        $order = $result['order'];

        if ($result['decision'] === 'setujui') {
            Notifikasi::kirim(
                $order->user_id,
                'Pembayaran Disetujui (Paid)',
                "Pembayaran tiket {$order->kode_tiket} untuk " . ($order->wisata->nama ?? 'destinasi') . " telah disetujui pengelola. E-Ticket dan QR Code Anda sudah aktif.",
                route('pemesanan.show', $order),
                'status_tiket'
            );

            return back()->with('success', "Pembayaran tiket {$order->kode_tiket} disetujui! Status berubah menjadi Paid.");
        }

        Notifikasi::kirim(
            $order->user_id,
            'Pembayaran Ditolak',
            "Bukti pembayaran tiket {$order->kode_tiket} ditolak oleh pengelola. Silakan pilih metode dan unggah ulang bukti pembayaran dalam waktu 5 menit.",
            route('pemesanan.pay', $order),
            'status_tiket'
        );

        return back()->with('info', "Pembayaran tiket {$order->kode_tiket} ditolak. Status kembali ke Pending dengan batas waktu 5 menit.");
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
            $redirectRoute = $request->user()->hasRole('wisatawan') ? 'wisatawan.dashboard' : 'pemesanan.index';
            return redirect()->route($redirectRoute)->with('error', 'Invoice hanya tersedia untuk tiket yang sudah dibayar (Paid).');
        }

        $pemesanan->load(['wisata.kategori', 'user']);

        $qrCodeDataUri = null;
        if ($pemesanan->status === 'paid') {
            $options = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'eccLevel' => EccLevel::M,
                'scale' => 6,
                'outputBase64' => true,
            ]);
            $qrCodeDataUri = (new QRCode($options))->render($pemesanan->kode_tiket);
        }

        $buktiPembayaranDataUri = null;
        if ($pemesanan->bukti_pembayaran && Storage::disk('public')->exists($pemesanan->bukti_pembayaran)) {
            $fullPath = Storage::disk('public')->path($pemesanan->bukti_pembayaran);
            $mime = mime_content_type($fullPath) ?: 'image/jpeg';
            $buktiPembayaranDataUri = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
        }

        $pdf = Pdf::loadView('pemesanan.invoice', compact('pemesanan', 'qrCodeDataUri', 'buktiPembayaranDataUri'));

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
            return redirect()->route('wisatawan.dashboard')->with('error', 'Tiket tidak memenuhi syarat refund.');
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
            return redirect()->route('wisatawan.dashboard')->with('error', 'Tiket tidak dapat di-refund karena sudah kadaluarsa, digunakan, atau belum paid.');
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
            "Pengajuan refund untuk tiket {$pemesanan->kode_tiket} sedang menunggu tinjauan Pengelola.",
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

        return redirect()->route('wisatawan.dashboard')->with('success', 'Pengajuan refund untuk tiket ' . $pemesanan->kode_tiket . ' telah dikirim.');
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
