<?php
require_once "auth.php";

// Re-apply same filters as expenses.php
$where = [];
$params = [];

if (!empty($_GET['start_date'])) {
    $where[] = "p.tanggal >= :start_date";
    $params[':start_date'] = $_GET['start_date'];
}

if (!empty($_GET['end_date'])) {
    $where[] = "p.tanggal <= :end_date";
    $params[':end_date'] = $_GET['end_date'];
}

if (!empty($_GET['kategori_id'])) {
    $where[] = "p.kategori_id = :kategori_id";
    $params[':kategori_id'] = $_GET['kategori_id'];
}

if (!empty($_GET['search'])) {
    $where[] = "(p.keterangan LIKE :search OR u.username LIKE :search)";
    $params[':search'] = '%' . $_GET['search'] . '%';
}

$whereClause = "";
if (count($where) > 0) {
    $whereClause = "WHERE " . implode(" AND ", $where);
}

// Fetch Data
$query = "SELECT p.tanggal, k.nama_kategori, p.keterangan, p.metode_bayar, u.username, p.jumlah 
          FROM pengeluaran p 
          JOIN kategori_pengeluaran k ON p.kategori_id = k.id 
          JOIN users u ON p.created_by = u.id 
          $whereClause 
          ORDER BY p.tanggal DESC, p.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Output CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_pengeluaran_artis_'.date('Ymd').'.csv');

$output = fopen('php://output', 'w');

// Add BOM to fix UTF-8 in Excel
fputs($output, $bom =( chr(0xEF) . chr(0xBB) . chr(0xBF) ));

// Column headers
fputcsv($output, array('Tanggal', 'Kategori', 'Keterangan', 'Metode Pembayaran', 'Kasir', 'Jumlah (Rp)'));

// Data rows
$total = 0;
foreach ($expenses as $row) {
    $total += $row['jumlah'];
    // Format date properly if needed, but YYYY-MM-DD is usually fine
    fputcsv($output, $row);
}

// Total row
fputcsv($output, array('', '', '', '', 'TOTAL', $total));

fclose($output);
exit;
?>
