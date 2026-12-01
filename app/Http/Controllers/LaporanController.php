<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\PenarikanDana;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $isPengelola = $user->hasRole('pengelola');
        $paidStatuses = ['paid', 'sudah_digunakan'];

        $rekapQuery = DB::table('kategori_wisatas')
            ->leftJoin('wisatas', function ($join) use ($isPengelola, $user) {
                $join->on('kategori_wisatas.id', '=', 'wisatas.kategori_wisata_id');
                if ($isPengelola) {
                    $join->where('wisatas.user_id', '=', $user->id);
                }
            })
            ->leftJoin('pemesanans', function ($join) use ($paidStatuses) {
                $join->on('wisatas.id', '=', 'pemesanans.wisata_id')
                     ->whereIn('pemesanans.status', $paidStatuses);
            })
            ->select(
                'kategori_wisatas.id',
                'kategori_wisatas.nama as nama_kategori',
                DB::raw('COUNT(DISTINCT wisatas.id) as total_wisata'),
                DB::raw('COALESCE(SUM(pemesanans.jumlah_tiket), 0) as total_tiket_terjual'),
                DB::raw('COALESCE(SUM(pemesanans.total_harga), 0) as total_pendapatan')
            )
            ->groupBy('kategori_wisatas.id', 'kategori_wisatas.nama')
            ->orderByDesc('total_pendapatan');

        $rekapPerKategori = $rekapQuery->get();

        if ($isPengelola) {
            $totalWisata = DB::table('wisatas')->where('user_id', $user->id)->count();
            $totalTiket = DB::table('pemesanans')
                ->join('wisatas', 'pemesanans.wisata_id', '=', 'wisatas.id')
                ->where('wisatas.user_id', $user->id)
                ->whereIn('pemesanans.status', $paidStatuses)
                ->sum('pemesanans.jumlah_tiket') ?? 0;
            $totalPemasukan = (float) (DB::table('pemesanans')
                ->join('wisatas', 'pemesanans.wisata_id', '=', 'wisatas.id')
                ->where('wisatas.user_id', $user->id)
                ->whereIn('pemesanans.status', $paidStatuses)
                ->sum('pemesanans.total_harga') ?? 0);
            $totalPengeluaran = (float) (DB::table('penarikan_danas')
                ->where('user_id', $user->id)
                ->where('status', 'berhasil')
                ->sum('nominal') ?? 0);
        } else {
            $totalWisata = DB::table('wisatas')->count();
            $totalTiket = DB::table('pemesanans')
                ->whereIn('status', $paidStatuses)
                ->sum('jumlah_tiket') ?? 0;
            $totalPemasukan = (float) (DB::table('pemesanans')
                ->whereIn('status', $paidStatuses)
                ->sum('total_harga') ?? 0);
            $totalPengeluaran = (float) (DB::table('penarikan_danas')
                ->where('status', 'berhasil')
                ->sum('nominal') ?? 0);
        }

        $totalPendapatan = $totalPemasukan;
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        $pemasukanQuery = Pemesanan::with(['wisata', 'user'])
            ->whereIn('status', $paidStatuses)
            ->when($isPengelola, function ($q) use ($user) {
                $q->whereHas('wisata', fn ($w) => $w->where('user_id', $user->id));
            })
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at');

        $rincianPemasukan = $pemasukanQuery
            ->paginate(10, ['*'], 'pemasukan_page')
            ->withQueryString();

        $pengeluaranQuery = PenarikanDana::with('user')
            ->when($isPengelola, fn ($q) => $q->where('user_id', $user->id))
            ->latest('tanggal_penarikan');

        $rincianPengeluaran = $pengeluaranQuery
            ->paginate(10, ['*'], 'pengeluaran_page')
            ->withQueryString();

        return view('laporan.index', compact(
            'rekapPerKategori',
            'totalWisata',
            'totalTiket',
            'totalPendapatan',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'rincianPemasukan',
            'rincianPengeluaran',
            'isPengelola'
        ));
    }
}
