<?php

declare(strict_types=1);

namespace App\Exports;

use App\Services\Rekap\RekapTnkKolektifReportBuilder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

final class RekapTnkKolektifExport implements FromArray, WithEvents, WithTitle
{
    public function __construct(
        private readonly int $idJenisPhp,
        private readonly string $tahunPemeriksaan,
        private readonly string $kodeUnor,
        private readonly RekapTnkKolektifReportBuilder $reportBuilder,
    ) {}

    public function array(): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Rekap TNK Kolektif';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $this->fill($event->sheet->getDelegate());
            },
        ];
    }

    private function fill(Worksheet $sheet): void
    {
        $report = $this->reportBuilder->build($this->idJenisPhp, $this->tahunPemeriksaan, $this->kodeUnor);
        $isTgr = $report['isTgr'];
        $lastCol = $isTgr ? 'P' : 'AD';

        $border = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]];
        $bold = ['font' => ['bold' => true]];
        $alignMiddle = ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_CENTER];
        $alignTopLeft = ['vertical' => Alignment::VERTICAL_TOP, 'horizontal' => Alignment::HORIZONTAL_LEFT];
        $alignRight = ['horizontal' => Alignment::HORIZONTAL_RIGHT];

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', 'REKAPITULASI TINDAK LANJUT HASIL PEMERIKSAAN');
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->setCellValue('A2', $report['jenisPhpLabel'] . ' INSPEKTORAT DAERAH KABUPATEN SIAK');
        $sheet->mergeCells("A3:{$lastCol}3");
        $sheet->setCellValue('A3', $report['namaInstansiLabel']);
        $sheet->getStyle('A1:A3')->getAlignment()->applyFromArray($alignMiddle);
        $sheet->getStyle('A1:A3')->applyFromArray($bold);

        // Header tabel
        // Header tabel
        $sheet->mergeCells('A5:A7');
        $sheet->setCellValue('A5', 'NO');

        $sheet->mergeCells('B5:B7');
        $sheet->setCellValue('B5', 'NO. & TGL SURAT TUGAS');

        $sheet->mergeCells('C5:C7');
        $sheet->setCellValue('C5', 'WAKTU PELAKSANAAN');

        $sheet->mergeCells('D5:D7');
        $sheet->setCellValue('D5', 'NOMOR LHP');

        $sheet->mergeCells('E5:E7');
        $sheet->setCellValue('E5', 'NAMA OBRIK');

        $sheet->mergeCells('F5:F7');
        $sheet->setCellValue('F5', 'TAHUN PEMERIKSAAN');

        $sheet->mergeCells('G5:H5');
        $sheet->setCellValue('G5', 'JUMLAH');

        $sheet->mergeCells('G6:G7');
        $sheet->setCellValue('G6', 'TEMUAN');

        $sheet->mergeCells('H6:H7');
        $sheet->setCellValue('H6', 'REKOMENDASI');

        if ($isTgr) {
            $sheet->mergeCells('I5:M5');
            $sheet->setCellValue('I5', 'TINDAK LANJUT');
            $sheet->mergeCells('I6:M6');
            $sheet->setCellValue('I6', 'KEUANGAN');
            $sheet->setCellValue('I7', 'SSR');
            $sheet->setCellValue('J7', 'BSR');
            $sheet->setCellValue('K7', 'BD');
            $sheet->setCellValue('L7', 'JUM');
            $sheet->setCellValue('M7', '%');
            $sheet->mergeCells('N5:P6');
            $sheet->setCellValue('N5', 'KEWAJIBAN SETOR KERUGIAN DAERAH');
            $sheet->setCellValue('N7', 'NILAI (Rp)');
            $sheet->setCellValue('O7', 'DISETOR (Rp)');
            $sheet->setCellValue('P7', 'SISA (Rp)');
        } else {
            $sheet->mergeCells('I5:R5');
            $sheet->setCellValue('I5', 'TINDAK LANJUT');
            $sheet->mergeCells('I6:M6');
            $sheet->setCellValue('I6', 'ADMINISTRASI');
            $sheet->mergeCells('N6:R6');
            $sheet->setCellValue('N6', 'KEUANGAN');
            $sheet->setCellValue('I7', 'SSR');
            $sheet->setCellValue('J7', 'BSR');
            $sheet->setCellValue('K7', 'BD');
            $sheet->setCellValue('L7', 'JUM');
            $sheet->setCellValue('M7', '%');
            $sheet->setCellValue('N7', 'SSR');
            $sheet->setCellValue('O7', 'BSR');
            $sheet->setCellValue('P7', 'BD');
            $sheet->setCellValue('Q7', 'JUM');
            $sheet->setCellValue('R7', '%');

            $sheet->mergeCells('S5:U6');
            $sheet->setCellValue('S5', 'KEWAJIBAN STOR PAJAK(PPN & PPh)');
            $sheet->setCellValue('S7', 'NILAI (Rp)');
            $sheet->setCellValue('T7', 'DISETOR (Rp)');
            $sheet->setCellValue('U7', 'SISA (Rp)');

            $sheet->mergeCells('V5:X6');
            $sheet->setCellValue('V5', 'KEWAJIBAN SETOR KERUGIAN DAERAH');
            $sheet->setCellValue('V7', 'NILAI (Rp)');
            $sheet->setCellValue('W7', 'DISETOR (Rp)');
            $sheet->setCellValue('X7', 'SISA (Rp)');

            $sheet->mergeCells('Y5:AA6');
            $sheet->setCellValue('Y5', 'KEWAJIBAN SETOR KERUGIAN DESA');
            $sheet->setCellValue('Y7', 'NILAI (Rp)');
            $sheet->setCellValue('Z7', 'DISETOR (Rp)');
            $sheet->setCellValue('AA7', 'SISA (Rp)');

            $sheet->mergeCells('AB5:AD6');
            $sheet->setCellValue('AB5', 'KEWAJIBAN SETOR KERUGIAN BLUD');
            $sheet->setCellValue('AB7', 'NILAI (Rp)');
            $sheet->setCellValue('AC7', 'DISETOR (Rp)');
            $sheet->setCellValue('AD7', 'SISA (Rp)');
        }

        $sheet->getStyle("A5:{$lastCol}7")->getAlignment()->applyFromArray($alignMiddle);
        $sheet->getStyle("A5:{$lastCol}7")->applyFromArray($border);
        $sheet->getStyle("A5:{$lastCol}7")->applyFromArray($bold);

        $row = 8;

        foreach ($report['rows'] as $data) {
            $sheet->setCellValue('A' . $row, $data['no'] . '.');
            $sheet->setCellValue('B' . $row, $data['spt']);
            $sheet->setCellValue('C' . $row, $data['waktuPelaksanaan']);
            $sheet->setCellValue('D' . $row, $data['nomorLhp']);
            $sheet->setCellValue('E' . $row, $data['namaObrik']);
            $sheet->setCellValue('F' . $row, $data['tahun']);
            $sheet->getStyle('B' . $row . ':E' . $row)
                ->getAlignment()
                ->applyFromArray($alignTopLeft);
            $sheet->getStyle('F' . $row)
                ->getAlignment()
                ->applyFromArray($alignMiddle);
            $sheet->setCellValue('G' . $row, $data['temuanCount']);
            $sheet->setCellValue('H' . $row, $data['rekomendasiCount']);

            if ($isTgr) {
                $sheet->setCellValue('I' . $row, $data['keuangan']['ssr']);
                $sheet->setCellValue('J' . $row, $data['keuangan']['bsr']);
                $sheet->setCellValue('K' . $row, $data['keuangan']['bd']);
                $sheet->setCellValue('L' . $row, $data['keuangan']['jumlah']);
                $sheet->setCellValue('M' . $row, $data['keuanganRatio'] / 100);
                $sheet->setCellValue('N' . $row, $data['bk'][2]);
                $sheet->setCellValue('O' . $row, $data['setoran'][2]);
                $sheet->setCellValue('P' . $row, $data['sisa'][2]);

                $sheet->getStyle("M{$row}")->getNumberFormat()->setFormatCode('0%');
                $sheet->getStyle("N{$row}:P{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            } else {
                $sheet->setCellValue('I' . $row, $data['admin']['ssr']);
                $sheet->setCellValue('J' . $row, $data['admin']['bsr']);
                $sheet->setCellValue('K' . $row, $data['admin']['bd']);
                $sheet->setCellValue('L' . $row, $data['admin']['jumlah']);
                $sheet->setCellValue('M' . $row, $data['adminRatio'] / 100);
                $sheet->setCellValue('N' . $row, $data['keuangan']['ssr']);
                $sheet->setCellValue('O' . $row, $data['keuangan']['bsr']);
                $sheet->setCellValue('P' . $row, $data['keuangan']['bd']);
                $sheet->setCellValue('Q' . $row, $data['keuangan']['jumlah']);
                $sheet->setCellValue('R' . $row, $data['keuanganRatio'] / 100);

                $sheet->setCellValue('S' . $row, $data['bk'][1]);
                $sheet->setCellValue('T' . $row, $data['setoran'][1]);
                $sheet->setCellValue('U' . $row, $data['sisa'][1]);

                $sheet->setCellValue('V' . $row, $data['bk'][2]);
                $sheet->setCellValue('W' . $row, $data['setoran'][2]);
                $sheet->setCellValue('X' . $row, $data['sisa'][2]);

                $sheet->setCellValue('Y' . $row, $data['bk'][3]);
                $sheet->setCellValue('Z' . $row, $data['setoran'][3]);
                $sheet->setCellValue('AA' . $row, $data['sisa'][3]);

                $sheet->setCellValue('AB' . $row, $data['bk'][4]);
                $sheet->setCellValue('AC' . $row, $data['setoran'][4]);
                $sheet->setCellValue('AD' . $row, $data['sisa'][4]);

                $sheet->getStyle("M{$row}")->getNumberFormat()->setFormatCode('0%');
                $sheet->getStyle("R{$row}")->getNumberFormat()->setFormatCode('0%');
                $sheet->getStyle("S{$row}:AD{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            }

            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray($border);
            $sheet->getStyle('G' . $row . ':' . $lastCol . $row)->getAlignment()->applyFromArray($alignRight);

            $row++;
        }

        // Baris JUMLAH
        $totals = $report['totals'];
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->setCellValue('A' . $row, 'JUMLAH');
        $sheet->setCellValue('G' . $row, $totals['temuan']);
        $sheet->setCellValue('H' . $row, $totals['rekomendasi']);

        if ($isTgr) {
            $sheet->setCellValue('I' . $row, $totals['keuangan']['ssr']);
            $sheet->setCellValue('J' . $row, $totals['keuangan']['bsr']);
            $sheet->setCellValue('K' . $row, $totals['keuangan']['bd']);
            $sheet->setCellValue('L' . $row, $totals['keuangan']['jumlah']);
            $sheet->setCellValue('M' . $row, $totals['keuanganRatio'] / 100);
            $sheet->setCellValue('N' . $row, $totals['bk'][2]);
            $sheet->setCellValue('O' . $row, $totals['setoran'][2]);
            $sheet->setCellValue('P' . $row, $totals['sisa'][2]);

            $sheet->getStyle("M{$row}")->getNumberFormat()->setFormatCode('0%');
            $sheet->getStyle("N{$row}:P{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        } else {
            $sheet->setCellValue('I' . $row, $totals['admin']['ssr']);
            $sheet->setCellValue('J' . $row, $totals['admin']['bsr']);
            $sheet->setCellValue('K' . $row, $totals['admin']['bd']);
            $sheet->setCellValue('L' . $row, $totals['admin']['jumlah']);
            $sheet->setCellValue('M' . $row, $totals['adminRatio'] / 100);
            $sheet->setCellValue('N' . $row, $totals['keuangan']['ssr']);
            $sheet->setCellValue('O' . $row, $totals['keuangan']['bsr']);
            $sheet->setCellValue('P' . $row, $totals['keuangan']['bd']);
            $sheet->setCellValue('Q' . $row, $totals['keuangan']['jumlah']);
            $sheet->setCellValue('R' . $row, $totals['keuanganRatio'] / 100);

            $sheet->setCellValue('S' . $row, $totals['bk'][1]);
            $sheet->setCellValue('T' . $row, $totals['setoran'][1]);
            $sheet->setCellValue('U' . $row, $totals['sisa'][1]);
            $sheet->setCellValue('V' . $row, $totals['bk'][2]);
            $sheet->setCellValue('W' . $row, $totals['setoran'][2]);
            $sheet->setCellValue('X' . $row, $totals['sisa'][2]);
            $sheet->setCellValue('Y' . $row, $totals['bk'][3]);
            $sheet->setCellValue('Z' . $row, $totals['setoran'][3]);
            $sheet->setCellValue('AB' . $row, $totals['sisa'][3]);
            $sheet->setCellValue('AC' . $row, $totals['bk'][4]);
            $sheet->setCellValue('AD' . $row, $totals['sisa'][4]);

            $sheet->getStyle("M{$row}")->getNumberFormat()->setFormatCode('0%');
            $sheet->getStyle("R{$row}")->getNumberFormat()->setFormatCode('0%');
            $sheet->getStyle("S{$row}:AD{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        }

        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray($border);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray($bold);
        $sheet->getStyle('G' . $row . ':' . $lastCol . $row)->getAlignment()->applyFromArray($alignRight);

        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        if (!$isTgr) {
            foreach (['AA', 'AB', 'AC', 'AD'] as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // Footer tanda tangan
        $ttd = $report['ttd'];
        $footerRow = $row + 3;
        $ketTo = $isTgr ? 'M' : 'R';
        $ttdCol = $isTgr ? 'K' : 'V';

        $sheet->mergeCells('G' . $footerRow . ':H' . $footerRow);
        $sheet->setCellValue('G' . $footerRow, 'Keterangan');
        $sheet->mergeCells($ttdCol . $footerRow . ':' . $lastCol . $footerRow);
        $sheet->setCellValue($ttdCol . $footerRow, 'SIAK SRI INDRAPURA, ' . now()->translatedFormat('d F Y'));
        $sheet->getStyle($ttdCol . $footerRow)->getAlignment()->applyFromArray($alignTopLeft);
        $footerRow++;

        $sheet->setCellValue('G' . $footerRow, 'SSR');
        $sheet->mergeCells('H' . $footerRow . ':' . $ketTo . $footerRow);
        $sheet->setCellValue('H' . $footerRow, ': Sudah Sesuai Rekomendasi (Selesai)');
        $sheet->mergeCells($ttdCol . $footerRow . ':' . $lastCol . $footerRow);
        $sheet->setCellValue($ttdCol . $footerRow, 'INSPEKTUR KABUPATEN SIAK');
        $sheet->getStyle($ttdCol . $footerRow)->getAlignment()->applyFromArray($alignTopLeft);
        $footerRow++;

        $sheet->setCellValue('G' . $footerRow, 'BSR');
        $sheet->mergeCells('H' . $footerRow . ':' . $ketTo . $footerRow);
        $sheet->setCellValue('H' . $footerRow, ': Belum Sesuai Rekomendasi (Perlu Dilengkapi)');
        $footerRow++;

        $sheet->setCellValue('G' . $footerRow, 'BD');
        $sheet->mergeCells('H' . $footerRow . ':' . $ketTo . $footerRow);
        $sheet->setCellValue('H' . $footerRow, ': Belum ditindaklanjuti');
        $footerRow += 4;

        $sheet->mergeCells($ttdCol . $footerRow . ':' . $lastCol . $footerRow);
        $sheet->setCellValue($ttdCol . $footerRow, $ttd->nama_pegawai ?? '-');
        $sheet->getStyle($ttdCol . $footerRow)->getAlignment()->applyFromArray($alignTopLeft);
        $footerRow++;

        $sheet->mergeCells($ttdCol . $footerRow . ':' . $lastCol . $footerRow);
        $sheet->setCellValue($ttdCol . $footerRow, 'NIP.' . ($ttd->id_pegawai ?? '-'));
        $sheet->getStyle($ttdCol . $footerRow)->getAlignment()->applyFromArray($alignTopLeft);
    }
}
