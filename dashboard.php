<?php
require_once "auth.php";

// Fetch summary data
try {
    $today = date('Y-m-d');
    
    // Today's expenses
    $stmt = $pdo->prepare("SELECT SUM(jumlah) as total FROM pengeluaran WHERE tanggal = :today");
    $stmt->execute(['today' => $today]);
    $total_today = $stmt->fetch()['total'] ?? 0;

    // This week's expenses (assuming week starts on Monday)
    $stmt = $pdo->prepare("SELECT SUM(jumlah) as total FROM pengeluaran WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)");
    $stmt->execute();
    $total_week = $stmt->fetch()['total'] ?? 0;

    // This month's expenses
    $stmt = $pdo->prepare("SELECT SUM(jumlah) as total FROM pengeluaran WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())");
    $stmt->execute();
    $total_month = $stmt->fetch()['total'] ?? 0;

    // Data for Pie Chart (Expenses by Category for current month)
    $stmt = $pdo->prepare("SELECT k.nama_kategori, SUM(p.jumlah) as total 
                          FROM pengeluaran p 
                          JOIN kategori_pengeluaran k ON p.kategori_id = k.id 
                          WHERE MONTH(p.tanggal) = MONTH(CURDATE()) AND YEAR(p.tanggal) = YEAR(CURDATE())
                          GROUP BY p.kategori_id");
    $stmt->execute();
    $cat_data = $stmt->fetchAll();
    
    $pie_labels = [];
    $pie_values = [];
    foreach($cat_data as $row) {
        $pie_labels[] = $row['nama_kategori'];
        $pie_values[] = $row['total'];
    }

    // Data for Line Chart (Expenses per day for current month)
    $stmt = $pdo->prepare("SELECT tanggal, SUM(jumlah) as total 
                           FROM pengeluaran 
                           WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())
                           GROUP BY tanggal ORDER BY tanggal ASC");
    $stmt->execute();
    $trend_data = $stmt->fetchAll();
    
    $line_labels = [];
    $line_values = [];
    foreach($trend_data as $row) {
        $line_labels[] = date('d M', strtotime($row['tanggal']));
        $line_values[] = $row['total'];
    }

} catch(PDOException $e) {
    die("ERROR: Could not query database. " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ARTIS Coffee Shop</title>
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
                <li class="active">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li>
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
                <h2>Dashboard</h2>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="card">
                    <div class="card-title">Pengeluaran Hari Ini</div>
                    <div class="card-value">Rp <?php echo number_format($total_today, 0, ',', '.'); ?></div>
                </div>
                <div class="card">
                    <div class="card-title">Pengeluaran Minggu Ini</div>
                    <div class="card-value">Rp <?php echo number_format($total_week, 0, ',', '.'); ?></div>
                </div>
                <div class="card">
                    <div class="card-title">Pengeluaran Bulan Ini</div>
                    <div class="card-value">Rp <?php echo number_format($total_month, 0, ',', '.'); ?></div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-container">
                <div class="chart-card">
                    <h3 style="margin-bottom: 15px; font-size: 1.1rem;">Pengeluaran per Kategori (Bulan Ini)</h3>
                    <canvas id="pieChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 style="margin-bottom: 15px; font-size: 1.1rem;">Tren Pengeluaran Harian (Bulan Ini)</h3>
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data for Pie Chart
        const pieLabels = <?php echo json_encode($pie_labels); ?>;
        const pieValues = <?php echo json_encode($pie_values); ?>;
        
        // Data for Line Chart
        const lineLabels = <?php echo json_encode($line_labels); ?>;
        const lineValues = <?php echo json_encode($line_values); ?>;

        // Colors
        const colors = ['#6F4E37', '#C4A484', '#F5EBE0', '#8D6E63', '#D7CCC8', '#A1887F', '#5D4037'];

        // Pie Chart Init
        if(document.getElementById('pieChart')) {
            new Chart(document.getElementById('pieChart'), {
                type: 'pie',
                data: {
                    labels: pieLabels,
                    datasets: [{
                        data: pieValues,
                        backgroundColor: colors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }

        // Line Chart Init
        if(document.getElementById('lineChart')) {
            new Chart(document.getElementById('lineChart'), {
                type: 'line',
                data: {
                    labels: lineLabels,
                    datasets: [{
                        label: 'Total Pengeluaran (Rp)',
                        data: lineValues,
                        borderColor: '#6F4E37',
                        backgroundColor: 'rgba(111, 78, 55, 0.2)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    </script>
</body>
</html>
