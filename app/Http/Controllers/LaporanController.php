<?php

namespace App\Http\Controllers;

use App\Models\KategoriWisata;
use App\Models\Pemesanan;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isPengelola = $user->hasRole('pengelola');
        $paidStatuses = ['paid', 'sudah_digunakan'];

        $bulanInput = trim((string) $request->input('bulan', ''));
        $kategoriId = $request->filled('kategori_id') ? (int) $request->input('kategori_id') : null;
        $wisataId = $request->filled('wisata_id') ? (int) $request->input('wisata_id') : null;

        $filterTahun = null;
        $filterBulan = null;
        if ($bulanInput !== '') {
            if (str_contains($bulanInput, '-')) {
                [$t, $b] = explode('-', $bulanInput);
                $filterTahun = (int) $t;
                $filterBulan = (int) $b;
            } else {
                $filterBulan = (int) $bulanInput;
            }
        }

        $applyOrderDateFilter = function ($query, string $tablePrefix = 'pemesanans') use ($filterTahun, $filterBulan): void {
            if ($filterTahun !== null && $filterBulan !== null) {
                $query->whereYear("{$tablePrefix}.tanggal_kunjungan", $filterTahun)
                      ->whereMonth("{$tablePrefix}.tanggal_kunjungan", $filterBulan);
            } elseif ($filterBulan !== null) {
                $query->whereMonth("{$tablePrefix}.tanggal_kunjungan", $filterBulan);
            }
        };

        // 1. Rekap per Kategori Wisata
        $rekapKategoriQuery = DB::table('kategori_wisatas')
            ->leftJoin('wisatas', function ($join) use ($isPengelola, $user, $wisataId) {
                $join->on('kategori_wisatas.id', '=', 'wisatas.kategori_wisata_id');
                if ($isPengelola) {
                    $join->where('wisatas.user_id', '=', $user->id);
                }
                if ($wisataId !== null) {
                    $join->where('wisatas.id', '=', $wisataId);
                }
            })
            ->leftJoin('pemesanans', function ($join) use ($paidStatuses, $applyOrderDateFilter) {
                $join->on('wisatas.id', '=', 'pemesanans.wisata_id')
                     ->whereIn('pemesanans.status', $paidStatuses);
                $applyOrderDateFilter($join, 'pemesanans');
            })
            ->when($kategoriId !== null, fn ($q) => $q->where('kategori_wisatas.id', $kategoriId))
            ->select(
                'kategori_wisatas.id',
                'kategori_wisatas.nama as nama_kategori',
                DB::raw('COUNT(DISTINCT CASE WHEN wisatas.deleted_at IS NULL THEN wisatas.id END) as total_wisata'),
                DB::raw('COALESCE(SUM(pemesanans.jumlah_tiket), 0) as total_tiket_terjual'),
                DB::raw('COALESCE(SUM(pemesanans.total_harga), 0) as total_pendapatan')
            )
            ->groupBy('kategori_wisatas.id', 'kategori_wisatas.nama')
            ->orderByDesc('total_pendapatan');

        $rekapPerKategori = $rekapKategoriQuery->get();

        // 2. Rekap per Destinasi Wisata
        $rekapWisataQuery = DB::table('wisatas')
            ->join('kategori_wisatas', 'wisatas.kategori_wisata_id', '=', 'kategori_wisatas.id')
            ->join('users as pengelola_user', 'wisatas.user_id', '=', 'pengelola_user.id')
            ->leftJoin('pemesanans', function ($join) use ($applyOrderDateFilter) {
                $join->on('wisatas.id', '=', 'pemesanans.wisata_id');
                $applyOrderDateFilter($join, 'pemesanans');
            })
            ->whereNull('wisatas.deleted_at')
            ->when($isPengelola, fn ($q) => $q->where('wisatas.user_id', $user->id))
            ->when($kategoriId !== null, fn ($q) => $q->where('wisatas.kategori_wisata_id', $kategoriId))
            ->when($wisataId !== null, fn ($q) => $q->where('wisatas.id', $wisataId))
            ->select(
                'wisatas.id',
                'wisatas.nama as nama_wisata',
                'kategori_wisatas.nama as nama_kategori',
                'pengelola_user.name as nama_pengelola',
                DB::raw("COALESCE(SUM(CASE WHEN pemesanans.status IN ('paid', 'sudah_digunakan') THEN pemesanans.jumlah_tiket ELSE 0 END), 0) as total_tiket_terjual"),
                DB::raw("COALESCE(SUM(CASE WHEN pemesanans.status = 'refund_berhasil' THEN pemesanans.jumlah_tiket ELSE 0 END), 0) as total_tiket_refund"),
                DB::raw("COALESCE(SUM(CASE WHEN pemesanans.status IN ('paid', 'sudah_digunakan') THEN pemesanans.total_harga ELSE 0 END), 0) as total_pendapatan")
            )
            ->groupBy('wisatas.id', 'wisatas.nama', 'kategori_wisatas.nama', 'pengelola_user.name')
            ->orderByDesc('total_pendapatan');

        $rekapPerWisata = $rekapWisataQuery->get();

        // 3. Ringkasan Statistik Global / Pengelola
        $totalWisata = DB::table('wisatas')
            ->whereNull('deleted_at')
            ->when($isPengelola, fn ($q) => $q->where('user_id', $user->id))
            ->when($kategoriId !== null, fn ($q) => $q->where('kategori_wisata_id', $kategoriId))
            ->when($wisataId !== null, fn ($q) => $q->where('id', $wisataId))
            ->count();

        $paidAggregateQuery = DB::table('pemesanans')
            ->join('wisatas', 'pemesanans.wisata_id', '=', 'wisatas.id')
            ->whereIn('pemesanans.status', $paidStatuses)
            ->when($isPengelola, fn ($q) => $q->where('wisatas.user_id', $user->id))
            ->when($kategoriId !== null, fn ($q) => $q->where('wisatas.kategori_wisata_id', $kategoriId))
            ->when($wisataId !== null, fn ($q) => $q->where('wisatas.id', $wisataId));
        $applyOrderDateFilter($paidAggregateQuery, 'pemesanans');

        $paidSummary = $paidAggregateQuery
            ->selectRaw('COALESCE(SUM(pemesanans.jumlah_tiket), 0) as total_tiket, COALESCE(SUM(pemesanans.total_harga), 0) as total_pendapatan')
            ->first();

        $totalTiket = (int) ($paidSummary->total_tiket ?? 0);
        $totalPendapatan = (float) ($paidSummary->total_pendapatan ?? 0);

        $refundAggregateQuery = DB::table('pemesanans')
            ->join('wisatas', 'pemesanans.wisata_id', '=', 'wisatas.id')
            ->where('pemesanans.status', 'refund_berhasil')
            ->when($isPengelola, fn ($q) => $q->where('wisatas.user_id', $user->id))
            ->when($kategoriId !== null, fn ($q) => $q->where('wisatas.kategori_wisata_id', $kategoriId))
            ->when($wisataId !== null, fn ($q) => $q->where('wisatas.id', $wisataId));
        $applyOrderDateFilter($refundAggregateQuery, 'pemesanans');

        $refundSummary = $refundAggregateQuery
            ->selectRaw('COUNT(*) as total_transaksi, COALESCE(SUM(pemesanans.total_harga), 0) as total_nominal')
            ->first();

        $totalRefundCount = (int) ($refundSummary->total_transaksi ?? 0);
        $totalRefundNominal = (float) ($refundSummary->total_nominal ?? 0);

        // 4. Rincian Transaksi Pemasukan
        $pemasukanQuery = Pemesanan::with(['wisata.kategori', 'wisata.pengelola', 'user'])
            ->whereIn('status', $paidStatuses)
            ->when($isPengelola, fn ($q) => $q->whereHas('wisata', fn ($w) => $w->where('user_id', $user->id)))
            ->when($kategoriId !== null, fn ($q) => $q->whereHas('wisata', fn ($w) => $w->where('kategori_wisata_id', $kategoriId)))
            ->when($wisataId !== null, fn ($q) => $q->where('wisata_id', $wisataId));

        if ($filterTahun !== null && $filterBulan !== null) {
            $pemasukanQuery->whereYear('tanggal_kunjungan', $filterTahun)
                           ->whereMonth('tanggal_kunjungan', $filterBulan);
        } elseif ($filterBulan !== null) {
            $pemasukanQuery->whereMonth('tanggal_kunjungan', $filterBulan);
        }

        $rincianPemasukan = $pemasukanQuery
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'pemasukan_page')
            ->withQueryString();

        $kategoris = KategoriWisata::orderBy('nama')->get();
        $destinasis = Wisata::query()
            ->when($isPengelola, fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('nama')
            ->get();

        return view('laporan.index', compact(
            'rekapPerKategori',
            'rekapPerWisata',
            'totalWisata',
            'totalTiket',
            'totalPendapatan',
            'totalRefundCount',
            'totalRefundNominal',
            'rincianPemasukan',
            'isPengelola',
            'kategoris',
            'destinasis'
        ));
    }
}
