<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pemesanan;
use App\Models\PromoTiket;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\Wisata;
use App\Rules\GmailEmail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PromoTiketController extends Controller
{
    public function index(): View
    {
        $promos = PromoTiket::with('wisata')->latest()->get();
        $subscribers = Subscriber::with('user')->latest()->get();
        $wisatas = Wisata::orderBy('nama')->get();

        return view('admin.promo.index', compact('promos', 'subscribers', 'wisatas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:promo_tikets,kode'],
            'judul' => ['required', 'string', 'max:255'],
            'diskon_persen' => ['required', 'integer', 'min:1', 'max:100'],
            'tipe_promo' => ['required', 'in:sekali_pakai,batas_hari,permanen'],
            'wisata_id' => ['nullable', 'exists:wisatas,id'],
            'berlaku_sampai' => ['required_if:tipe_promo,batas_hari', 'nullable', 'date'],
        ], [
            'berlaku_sampai.required_if' => 'Tanggal berlaku wajib diisi untuk tipe promo Batas Hari.',
        ]);

        PromoTiket::create([
            'kode' => strtoupper(trim($validated['kode'])),
            'judul' => $validated['judul'],
            'diskon_persen' => $validated['diskon_persen'],
            'tipe_promo' => $validated['tipe_promo'],
            'wisata_id' => $validated['wisata_id'] ?: null,
            'berlaku_sampai' => $validated['tipe_promo'] === 'batas_hari' ? $validated['berlaku_sampai'] : null,
            'aktif' => true,
            'sudah_digunakan' => false,
        ]);

        return back()->with('success', 'Promo tiket berhasil ditambahkan.');
    }

    public function toggle(PromoTiket $promo): RedirectResponse
    {
        $promo->update(['aktif' => ! $promo->aktif]);

        return back()->with('success', 'Status promo tiket diperbarui.');
    }

    public function destroy(PromoTiket $promo): RedirectResponse
    {
        $promo->delete();

        return back()->with('success', 'Promo tiket berhasil dihapus.');
    }

    public function sendToSubscriber(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'promo_id' => ['required', 'exists:promo_tikets,id'],
            'subscriber_id' => ['required', 'exists:subscribers,id'],
        ]);

        $promo = PromoTiket::with('wisata')->findOrFail($validated['promo_id']);
        $subscriber = Subscriber::findOrFail($validated['subscriber_id']);

        if ($promo->statusLabel() !== 'Masih Berlaku') {
            return back()->with('error', "Promo {$promo->kode} berstatus {$promo->statusLabel()} dan tidak dapat dikirim.");
        }

        $targetUser = $subscriber->user_id
            ? User::find($subscriber->user_id)
            : User::where('email', $subscriber->email)->first();

        if (! $targetUser) {
            return back()->with('error', "Email {$subscriber->email} belum terdaftar sebagai akun pengguna sehingga notifikasi belum dapat dikirim.");
        }

        if (! $targetUser->hasRole('wisatawan')) {
            return back()->with('error', 'Promo tiket hanya dapat dikirimkan ke akun Wisatawan.');
        }

        $targetWisataLabel = $promo->wisata ? $promo->wisata->nama : 'Semua Destinasi Wisata';
        $targetUrl = $promo->wisata ? route('wisata.show', $promo->wisata) : route('wisata.index') . '#destinasi';

        $tipeLabel = match ($promo->tipe_promo) {
            'sekali_pakai' => 'Sekali Pakai',
            'batas_hari' => 'Berlaku s/d ' . ($promo->berlaku_sampai ? $promo->berlaku_sampai->format('d M Y') : '-'),
            default => 'Permanen',
        };

        Notifikasi::kirim(
            $targetUser->id,
            "Promo Tiket Spesial: {$promo->kode} ({$promo->statusLabel()})",
            "Selamat! Anda mendapatkan kupon promo {$promo->judul} (Diskon {$promo->diskon_persen}%, {$tipeLabel}) untuk {$targetWisataLabel}. Gunakan kode: {$promo->kode}.",
            $targetUrl,
            'promo'
        );

        return back()->with('success', "Notifikasi promo {$promo->kode} berhasil dikirim ke {$subscriber->email}.");
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $newsletterUrl = route('wisata.index') . '#newsletter';
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan masuk akun terlebih dahulu untuk berlangganan info promo.');
        }

        if (! $user->hasRole('wisatawan')) {
            return redirect()->to($newsletterUrl)->with('error', 'Fitur langganan promo hanya tersedia untuk akun Wisatawan.');
        }

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', new GmailEmail()],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->to($newsletterUrl)
                ->withErrors($validator)
                ->withInput();
        }

        $jumlahBeli = Pemesanan::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'sudah_digunakan'])
            ->count();

        if ($jumlahBeli < 3) {
            return redirect()->to($newsletterUrl)
                ->with('error', "Anda harus membeli tiket wisata minimal 3 kali terlebih dahulu untuk bisa berlangganan promo (saat ini: {$jumlahBeli}/3 pembelian).");
        }

        $validated = $validator->validated();
        $email = strtolower(trim($validated['email']));
        $today = Carbon::today()->toDateString();

        $subscriber = Subscriber::where('email', $email)->first();

        if ($subscriber) {
            $isSameDay = $subscriber->last_submitted_date && $subscriber->last_submitted_date->toDateString() === $today;
            if ($isSameDay && $subscriber->submissions_today >= 2) {
                return redirect()->to($newsletterUrl)
                    ->with('error', 'Anda sudah mencapai batas maksimal 2 kali pengiriman email langganan hari ini. Silakan coba lagi besok.');
            }

            $subscriber->update([
                'user_id' => $subscriber->user_id ?? $user->id,
                'submissions_today' => $isSameDay ? ($subscriber->submissions_today + 1) : 1,
                'last_submitted_date' => $today,
            ]);
        } else {
            $subscriber = Subscriber::create([
                'email' => $email,
                'user_id' => $user->id,
                'submissions_today' => 1,
                'last_submitted_date' => $today,
            ]);
        }

        $admins = User::role('admin')->pluck('id');
        foreach ($admins as $uid) {
            Notifikasi::kirim(
                $uid,
                'Permintaan Promo Subscriber',
                "Email {$email} ({$user->name}) telah mengirim subscribe dan menunggu kode promo tiket dari Admin.",
                route('admin.promo.index'),
                'subscribe'
            );
        }

        return redirect()->to($newsletterUrl)
            ->with('success', 'Email sudah terkirim! Silakan tunggu respon kode promo dari Admin melalui notifikasi akun Anda.');
    }
}
