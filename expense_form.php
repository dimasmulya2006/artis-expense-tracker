<?php
require_once "auth.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = $id > 0 ? 'update' : 'create';

// Default values
$tanggal = date('Y-m-d');
$kategori_id = "";
$keterangan = "";
$jumlah = "";
$metode_bayar = "Cash";
$bukti_nota = "";

// Fetch categories
$stmt = $pdo->query("SELECT * FROM kategori_pengeluaran");
$categories = $stmt->fetchAll();

// If edit mode, fetch existing data
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM pengeluaran WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $expense = $stmt->fetch();
    
    if ($expense) {
        $tanggal = $expense['tanggal'];
        $kategori_id = $expense['kategori_id'];
        $keterangan = $expense['keterangan'];
        $jumlah = $expense['jumlah'];
        $metode_bayar = $expense['metode_bayar'];
        $bukti_nota = $expense['bukti_nota'];
    } else {
        header("Location: expenses.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id > 0 ? 'Edit' : 'Input'; ?> Pengeluaran - ARTIS Coffee Shop</title>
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
                <li>
                    <a href="expenses.php"><i class="fas fa-list"></i> Data Pengeluaran</a>
                </li>
                <li class="active">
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
                <h2><?php echo $id > 0 ? 'Edit' : 'Input'; ?> Pengeluaran</h2>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION["username"]); ?>
                </div>
            </div>

            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <form action="process_expense.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if($id > 0): ?>
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="existing_nota" value="<?php echo htmlspecialchars($bukti_nota); ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo htmlspecialchars($tanggal); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($kategori_id == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan Pengeluaran</label>
                        <input type="text" name="keterangan" class="form-control" value="<?php echo htmlspecialchars($keterangan); ?>" required placeholder="Contoh: Beli susu 10 liter">
                    </div>

                    <div class="form-group">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="jumlah" class="form-control" value="<?php echo htmlspecialchars($jumlah); ?>" required min="0" step="1">
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="metode_bayar" class="form-control" required>
                            <option value="Cash" <?php echo ($metode_bayar == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                            <option value="Transfer" <?php echo ($metode_bayar == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                            <option value="QRIS" <?php echo ($metode_bayar == 'QRIS') ? 'selected' : ''; ?>>QRIS</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Bukti Nota (Opsional)</label>
                        <input type="file" name="bukti_nota" class="form-control" accept="image/*">
                        <?php if($id > 0 && !empty($bukti_nota)): ?>
                            <p class="mt-1" style="font-size: 0.8rem;">File saat ini: <a href="uploads/<?php echo $bukti_nota; ?>" target="_blank"><?php echo $bukti_nota; ?></a></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group mt-3" style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                        <a href="expenses.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
