<?php
require_once "auth.php";

// Fetch categories for filter dropdown
$stmt = $pdo->query("SELECT * FROM kategori_pengeluaran");
$categories = $stmt->fetchAll();

// Handle Filters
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

// Fetch Expenses
$query = "SELECT p.*, k.nama_kategori, u.username 
          FROM pengeluaran p 
          JOIN kategori_pengeluaran k ON p.kategori_id = k.id 
          JOIN users u ON p.created_by = u.id 
          $whereClause 
          ORDER BY p.tanggal DESC, p.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$expenses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengeluaran - ARTIS Coffee Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-coffee"></i> ARTIS Coffee</h3>
            </div>
            <ul class="components">
                <li>
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li class="active">
                    <a href="expenses.php"><i class="fas fa-list"></i> Data Pengeluaran</a>
                </li>
                <li>
                    <a href="expense_form.php"><i class="fas fa-plus-circle"></i> Input Pengeluaran</a>
                </li>
                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div id="content" class="main-content">
            <div class="topbar">
                <button type="button" id="sidebarCollapse" class="btn">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>Data Pengeluaran</h2>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)
                </div>
            </div>

            <?php if(isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success" style="background-color: var(--success-color); color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; transition: opacity 0.3s ease;">
                    <?php 
                        echo $_SESSION['success_msg']; 
                        unset($_SESSION['success_msg']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger" style="background-color: var(--danger-color); color: white; padding: 10px; border-radius: 4px; margin-bottom: 15px; transition: opacity 0.3s ease;">
                    <?php 
                        echo $_SESSION['error_msg']; 
                        unset($_SESSION['error_msg']);
                    ?>
                </div>
            <?php endif; ?>

            <!-- Filter Section -->
            <form class="filter-bar" method="GET" action="expenses.php">
                <div class="form-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $_GET['start_date'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $_GET['end_date'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['kategori_id']) && $_GET['kategori_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Keterangan / User..." value="<?php echo $_GET['search'] ?? ''; ?>">
                </div>
                <div class="form-group" style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                    <a href="expenses.php" class="btn btn-secondary"><i class="fas fa-sync"></i> Reset</a>
                </div>
            </form>

            <div class="action-btns" style="margin-bottom: 15px;">
                <!-- Export with current GET params -->
                <?php $queryString = $_SERVER['QUERY_STRING']; ?>
                <a href="export_csv.php?<?php echo $queryString; ?>" class="btn btn-success" style="background-color: var(--success-color); color: white;"><i class="fas fa-file-excel"></i> Export CSV</a>
                <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak PDF</button>
                <a href="expense_form.php" class="btn btn-primary" style="margin-left: auto;"><i class="fas fa-plus"></i> Tambah Data</a>
            </div>

            <!-- Table Section -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Metode</th>
                            <th>Kasir</th>
                            <th>Jumlah</th>
                            <th class="actions text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($expenses) > 0): ?>
                            <?php foreach($expenses as $exp): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($exp['tanggal'])); ?></td>
                                <td><?php echo htmlspecialchars($exp['nama_kategori']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($exp['keterangan']); ?>
                                    <?php if(!empty($exp['bukti_nota'])): ?>
                                        <br><a href="uploads/<?php echo $exp['bukti_nota']; ?>" target="_blank" style="font-size: 0.8rem; color: var(--primary-color);"><i class="fas fa-paperclip"></i> Lihat Nota</a>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($exp['metode_bayar']); ?></td>
                                <td><?php echo htmlspecialchars($exp['username']); ?></td>
                                <td style="font-weight: 600;">Rp <?php echo number_format($exp['jumlah'], 0, ',', '.'); ?></td>
                                <td class="actions text-center">
                                    <div class="action-btns" style="justify-content: center;">
                                        <a href="expense_form.php?id=<?php echo $exp['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.9rem;" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="process_expense.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" style="display:inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $exp['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9rem;" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pengeluaran ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
