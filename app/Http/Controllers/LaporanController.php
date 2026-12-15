<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\TiketServis;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return view('laporan.index', ['dari' => $dari, 'sampai' => $sampai] + $this->susunData($dari, $sampai));
    }

    public function cetak(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return view('laporan.cetak', ['dari' => $dari, 'sampai' => $sampai] + $this->susunData($dari, $sampai));
    }

    public function excel(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);
        $data = $this->susunData($dari, $sampai);

        $spreadsheet = new Spreadsheet();

        // Sheet 1: ringkasan dan pendapatan per hari
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pendapatan');
        $sheet->setCellValue('A1', 'Laporan SIMASERVIS - TeknoFix Medan');
        $sheet->setCellValue('A2', 'Periode: ' . $dari->format('d/m/Y') . ' s.d. ' . $sampai->format('d/m/Y'));

        $sheet->setCellValue('A4', 'Total pendapatan (Rp)');
        $sheet->setCellValue('B4', $data['ringkasan']['pendapatan']);
        $sheet->setCellValue('A5', 'Jumlah transaksi');
        $sheet->setCellValue('B5', $data['ringkasan']['transaksi']);
        $sheet->setCellValue('A6', 'Unit masuk');
        $sheet->setCellValue('B6', $data['ringkasan']['unit_masuk']);
        $sheet->setCellValue('A7', 'Unit selesai');
        $sheet->setCellValue('B7', $data['ringkasan']['unit_selesai']);

        $sheet->fromArray(['Tanggal', 'Jumlah transaksi', 'Total (Rp)'], null, 'A9');
        $sheet->getStyle('A9:C9')->getFont()->setBold(true);

        $baris = 10;
        foreach ($data['perHari'] as $h) {
            $sheet->setCellValue('A' . $baris, Carbon::parse($h->tanggal)->format('d/m/Y'));
            $sheet->setCellValue('B' . $baris, (int) $h->transaksi);
            $sheet->setCellValue('C' . $baris, (int) $h->total);
            $baris++;
        }

        $sheet->getStyle('B4')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('C10:C' . max($baris, 10))->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        foreach (['A', 'B', 'C'] as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }

        // Sheet 2: per teknisi
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Per Teknisi');
        $sheet2->fromArray(['Teknisi', 'Tiket masuk', 'Tiket selesai', 'Pendapatan (Rp)'], null, 'A1');
        $sheet2->getStyle('A1:D1')->getFont()->setBold(true);

        $baris = 2;
        foreach ($data['perTeknisi'] as $t) {
            $sheet2->setCellValue('A' . $baris, $t['nama']);
            $sheet2->setCellValue('B' . $baris, $t['masuk']);
            $sheet2->setCellValue('C' . $baris, $t['selesai']);
            $sheet2->setCellValue('D' . $baris, $t['pendapatan']);
            $baris++;
        }
        $sheet2->getStyle('D2:D' . max($baris, 2))->getNumberFormat()->setFormatCode('#,##0');
        foreach (['A', 'B', 'C', 'D'] as $kolom) {
            $sheet2->getColumnDimension($kolom)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $namaFile = 'laporan-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // Periode bawaan: awal bulan ini sampai hari ini
    private function periode(Request $request): array
    {
        $data = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $dari = isset($data['dari']) ? Carbon::parse($data['dari'])->startOfDay() : now()->startOfMonth();
        $sampai = isset($data['sampai']) ? Carbon::parse($data['sampai'])->endOfDay() : now()->endOfDay();

        return [$dari, $sampai];
    }

    private function susunData(Carbon $dari, Carbon $sampai): array
    {
        $ringkasan = [
            'pendapatan' => (int) Pembayaran::whereBetween('tgl_bayar', [$dari, $sampai])->sum('total'),
            'transaksi' => Pembayaran::whereBetween('tgl_bayar', [$dari, $sampai])->count(),
            'unit_masuk' => TiketServis::whereBetween('tgl_masuk', [$dari, $sampai])->count(),
            'unit_selesai' => TiketServis::whereBetween('tgl_selesai', [$dari, $sampai])->count(),
        ];

        $perHari = Pembayaran::whereBetween('tgl_bayar', [$dari, $sampai])
            ->select(
                DB::raw('DATE(tgl_bayar) as tanggal'),
                DB::raw('COUNT(*) as transaksi'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy(DB::raw('DATE(tgl_bayar)'))
            ->orderBy('tanggal')
            ->get();

        $perTeknisi = User::where('role', 'teknisi')->orderBy('name')->get()->map(fn ($u) => [
            'nama' => $u->name,
            'masuk' => TiketServis::where('teknisi_id', $u->id)
                ->whereBetween('tgl_masuk', [$dari, $sampai])->count(),
            'selesai' => TiketServis::where('teknisi_id', $u->id)
                ->whereBetween('tgl_selesai', [$dari, $sampai])->count(),
            'pendapatan' => (int) Pembayaran::join('tiket_servis', 'tiket_servis.id', '=', 'pembayaran.tiket_id')
                ->where('tiket_servis.teknisi_id', $u->id)
                ->whereBetween('pembayaran.tgl_bayar', [$dari, $sampai])
                ->sum('pembayaran.total'),
        ]);

        return [
            'ringkasan' => $ringkasan,
            'perHari' => $perHari,
            'perTeknisi' => $perTeknisi,
        ];
    }
}