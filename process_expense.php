<?php
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    
    // Default redirect target
    $redirect = "expenses.php";
    
    if ($action == 'create' || $action == 'update') {
        $tanggal = $_POST['tanggal'];
        $kategori_id = $_POST['kategori_id'];
        $keterangan = $_POST['keterangan'];
        $jumlah = $_POST['jumlah'];
        $metode_bayar = $_POST['metode_bayar'];
        $created_by = $_SESSION['id'];
        
        // Handle File Upload
        $bukti_nota = "";
        if ($action == 'update') {
            $bukti_nota = $_POST['existing_nota'] ?? "";
        }
        
        if (isset($_FILES['bukti_nota']) && $_FILES['bukti_nota']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['bukti_nota']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Generate unique filename
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = 'uploads/';
                
                if (move_uploaded_file($_FILES['bukti_nota']['tmp_name'], $upload_dir . $new_filename)) {
                    $bukti_nota = $new_filename;
                } else {
                    $_SESSION['error_msg'] = "Gagal mengunggah file.";
                    header("Location: " . $redirect);
                    exit;
                }
            } else {
                $_SESSION['error_msg'] = "Format file tidak didukung. Harap unggah gambar.";
                header("Location: " . $redirect);
                exit;
            }
        }
        
        if ($action == 'create') {
            $sql = "INSERT INTO pengeluaran (tanggal, kategori_id, keterangan, jumlah, metode_bayar, bukti_nota, created_by) 
                    VALUES (:tanggal, :kategori_id, :keterangan, :jumlah, :metode_bayar, :bukti_nota, :created_by)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([
                'tanggal' => $tanggal,
                'kategori_id' => $kategori_id,
                'keterangan' => $keterangan,
                'jumlah' => $jumlah,
                'metode_bayar' => $metode_bayar,
                'bukti_nota' => $bukti_nota,
                'created_by' => $created_by
            ])) {
                $_SESSION['success_msg'] = "Data pengeluaran berhasil ditambahkan.";
            } else {
                $_SESSION['error_msg'] = "Terjadi kesalahan saat menyimpan data.";
            }
        } elseif ($action == 'update') {
            $id = $_POST['id'];
            $sql = "UPDATE pengeluaran 
                    SET tanggal = :tanggal, kategori_id = :kategori_id, keterangan = :keterangan, 
                        jumlah = :jumlah, metode_bayar = :metode_bayar, bukti_nota = :bukti_nota 
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([
                'tanggal' => $tanggal,
                'kategori_id' => $kategori_id,
                'keterangan' => $keterangan,
                'jumlah' => $jumlah,
                'metode_bayar' => $metode_bayar,
                'bukti_nota' => $bukti_nota,
                'id' => $id
            ])) {
                $_SESSION['success_msg'] = "Data pengeluaran berhasil diubah.";
            } else {
                $_SESSION['error_msg'] = "Terjadi kesalahan saat mengubah data.";
            }
        }
    } elseif ($action == 'delete') {
        $id = $_POST['id'];
        
        // Optional: delete file first if you want
        $stmt = $pdo->prepare("SELECT bukti_nota FROM pengeluaran WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['bukti_nota']) && file_exists('uploads/' . $row['bukti_nota'])) {
            unlink('uploads/' . $row['bukti_nota']);
        }
        
        $sql = "DELETE FROM pengeluaran WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute(['id' => $id])) {
            $_SESSION['success_msg'] = "Data berhasil dihapus.";
        } else {
            $_SESSION['error_msg'] = "Gagal menghapus data.";
        }
    }
    
    header("Location: " . $redirect);
    exit;
} else {
    // If accessed directly without POST, redirect to expenses
    header("Location: expenses.php");
    exit;
}
?>
