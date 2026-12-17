<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/koneksi.php';

try {
    $result = $connect->query(
        'SELECT nim, nama_lengkap, no_hp, tanggal_lahir FROM mahasiswa ORDER BY nim ASC'
    );

    $pdf = new FPDF('L', 'mm', 'A5');
    $pdf->SetTitle('Daftar Siswa Kelas IX RPL');
    $pdf->SetAuthor('Sistem Laporan Siswa');
    $pdf->SetMargins(10, 12, 10);
    $pdf->SetAutoPageBreak(true, 12);
    $pdf->AddPage();

    $pdf->SetFont('Arial', 'B', 15);
    $pdf->Cell(190, 8, 'SEKOLAH MENENGAH KEJURUAN NEGERI 2 LANGSA', 0, 1, 'C');
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(190, 7, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(190, 6, 'Dicetak: ' . date('d-m-Y H:i'), 0, 1, 'C');
    $pdf->Ln(4);

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(230, 238, 248);
    $pdf->Cell(35, 8, 'NIM', 1, 0, 'C', true);
    $pdf->Cell(83, 8, 'NAMA SISWA', 1, 0, 'C', true);
    $pdf->Cell(35, 8, 'NO. HP', 1, 0, 'C', true);
    $pdf->Cell(37, 8, 'TANGGAL LAHIR', 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 9);
    if ($result->num_rows === 0) {
        $pdf->Cell(190, 8, 'Belum ada data siswa.', 1, 1, 'C');
    } else {
        while ($row = $result->fetch_assoc()) {
            $pdf->Cell(35, 7, $row['nim'], 1, 0);
            $pdf->Cell(83, 7, $row['nama_lengkap'], 1, 0);
            $pdf->Cell(35, 7, $row['no_hp'], 1, 0);
            $pdf->Cell(37, 7, date('d-m-Y', strtotime($row['tanggal_lahir'])), 1, 1, 'C');
        }
    }

    $pdf->Output('I', 'daftar-siswa-ix-rpl.pdf');
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Laporan gagal dibuat. Pastikan database dan dependensi FPDF sudah disiapkan.';
}
