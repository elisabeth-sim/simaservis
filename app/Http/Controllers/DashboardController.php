<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\SukuCadang;
use App\Models\TiketServis;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return $user->role === 'teknisi'
            ? $this->dashboardTeknisi($user)
            : $this->dashboardManajemen();
    }

    // Untuk admin dan pemilik
    private function dashboardManajemen()
    {
        $awal = now()->startOfMonth();
        $akhir = now()->endOfMonth();

        $statistik = [
            'unit_masuk' => TiketServis::whereBetween('tgl_masuk', [$awal, $akhir])->count(),
            'unit_selesai' => TiketServis::whereBetween('tgl_selesai', [$awal, $akhir])->count(),
            'pendapatan' => (int) Pembayaran::whereBetween('tgl_bayar', [$awal, $akhir])->sum('total'),
            'tiket_aktif' => TiketServis::whereNotIn('status', ['Diambil', 'Dibatalkan'])->count(),
        ];

        // Pendapatan 6 bulan terakhir
        $labelBulan = [];
        $dataPendapatan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonthsNoOverflow($i);
            $labelBulan[] = $bulan->translatedFormat('M Y');
            $dataPendapatan[] = (int) Pembayaran::whereBetween('tgl_bayar', [
                $bulan->copy()->startOfMonth(),
                $bulan->copy()->endOfMonth(),
            ])->sum('total');
        }

        // Jumlah tiket per status
        $perStatus = TiketServis::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $labelStatus = array_merge(TiketServis::STATUS, ['Dibatalkan']);
        $dataStatus = array_map(fn ($s) => (int) ($perStatus[$s] ?? 0), $labelStatus);

        return view('dashboard', [
            'mode' => 'manajemen',
            'statistik' => $statistik,
            'labelBulan' => $labelBulan,
            'dataPendapatan' => $dataPendapatan,
            'labelStatus' => $labelStatus,
            'dataStatus' => $dataStatus,
            'stokMenipis' => SukuCadang::stokMenipis()->orderBy('stok')->limit(10)->get(),
            'jumlahMenipis' => SukuCadang::stokMenipis()->count(),
        ]);
    }

    // Untuk teknisi: hanya tiket miliknya
    private function dashboardTeknisi($user)
    {
        $milikSaya = fn () => TiketServis::where('teknisi_id', $user->id);

        $statistik = [
            'aktif' => $milikSaya()->whereNotIn('status', ['Diambil', 'Dibatalkan'])->count(),
            'dalam_perbaikan' => $milikSaya()->where('status', 'Dalam perbaikan')->count(),
            'selesai_bulan_ini' => $milikSaya()
                ->whereBetween('tgl_selesai', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
        ];

        $tiketTerbaru = $milikSaya()
            ->with('pelanggan')
            ->whereNotIn('status', ['Diambil', 'Dibatalkan'])
            ->orderByDesc('tgl_masuk')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'mode' => 'teknisi',
            'statistik' => $statistik,
            'tiketTerbaru' => $tiketTerbaru,
        ]);
    }
}