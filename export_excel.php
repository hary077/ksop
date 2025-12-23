<?php
require __DIR__ . '/vendor/autoload.php';
include_once(__DIR__ . "/koneksi.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Jam');
$sheet->setCellValue('D1', 'Instansi/Perusahaan');
$sheet->setCellValue('E1', 'No Telepon');
$sheet->setCellValue('F1', 'Keperluan');

// Ambil data dari DB
$result = $conn->query("SELECT * FROM buku_tamu ORDER BY id ASC");

$no = 1;
$row = 2;
while ($data = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $data['tanggal']);
    $sheet->setCellValue('C' . $row, $data['jam']);
    $sheet->setCellValue('D' . $row, $data['instansi']);
    $sheet->setCellValue('E' . $row, $data['no_telepon']);
    $sheet->setCellValue('F' . $row, $data['keperluan']);
    $row++;
}

// Bersihkan output buffer (PENTING!)
if (ob_get_length()) ob_end_clean();

// Output ke browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="buku_tamu.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
