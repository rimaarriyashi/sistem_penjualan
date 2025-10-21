<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

// Tambah data pelanggan
if (isset($_POST['tambah'])) {
    // Menggunakan prepared statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO pelanggan (nama_pelanggan, alamat, telepon, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['nama_pelanggan'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    $stmt->execute();
    $stmt->close();
    
    header('Location: pelanggan.php');
    exit;
}

// Hapus data pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Menggunakan prepared statement
    $stmt = $conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    header('Location: pelanggan.php');
    exit;
}

// Edit data pelanggan
if (isset($_POST['edit'])) {
    $id = $_POST['id_pelanggan'];
    
    // Menggunakan prepared statement
    $stmt = $conn->prepare("UPDATE pelanggan SET nama_pelanggan = ?, alamat = ?, telepon = ?, email = ? WHERE id_pelanggan = ?");
    $stmt->bind_param("ssssi", $_POST['nama_pelanggan'], $_POST['alamat'], $_POST['telepon'], $_POST['email'], $id);
    $stmt->execute();
    $stmt->close();
    
    header('Location: pelanggan.php');
    exit;
}

// Ambil data pelanggan untuk edit
 $edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <style>
        /* CSS untuk Halaman Data Pelanggan */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 25px;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        h1, h2 {
            color: #0056b3;
            margin-top: 0;
        }

        h1 {
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Gaya untuk Tombol */
        .btn {
            display: inline-block;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            text-decoration: none;
        }

        .btn-primary { background-color: #007bff; }
        .btn-primary:hover { background-color: #0056b3; }
        
        .btn-success { background-color: #28a745; }
        .btn-success:hover { background-color: #218838; }

        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-secondary:hover { background-color: #5a6268; }

        /* Gaya untuk Formulir */
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .form-table td {
            padding: 12px 5px;
            vertical-align: top;
        }

        .form-table td:first-child {
            width: 150px;
            font-weight: bold;
            color: #555;
        }

        .form-table td:nth-child(2) {
            width: 10px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* Gaya untuk Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .data-table th,
        .data-table td {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            text-align: left;
        }

        .data-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:hover {
            background-color: #e9ecef;
        }

        .action-links a {
            margin-right: 10px;
        }

        /* Gaya untuk link Batal */
        .cancel-link {
            margin-left: 10px;
            color: #6c757d;
        }
        .cancel-link:hover {
            color: #5a6268;
        }

        /* Desain Responsif */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
                margin: 15px;
            }
            
            .form-table td:first-child {
                width: 100%;
                display: block;
                margin-bottom: 5px;
            }
            
            .form-table td:nth-child(2) {
                display: none;
            }

            .data-table {
                font-size: 0.9em;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Pelanggan</h1>
        
        <p><a href="index.php">Kembali ke Menu</a></p>
        
        <h2><?php echo isset($edit_data) ? 'Edit' : 'Tambah'; ?> Pelanggan</h2>
        <form action="" method="post">
            <table class="form-table">
                <input type="hidden" name="id_pelanggan" value="<?php echo isset($edit_data) ? $edit_data['id_pelanggan'] : ''; ?>">
                <tr>
                    <td><label for="nama_pelanggan">Nama Pelanggan</label></td>
                    <td>:</td>
                    <td><input type="text" name="nama_pelanggan" id="nama_pelanggan" value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['nama_pelanggan']) : ''; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="alamat">Alamat</label></td>
                    <td>:</td>
                    <td><textarea name="alamat" id="alamat"><?php echo isset($edit_data) ? htmlspecialchars($edit_data['alamat']) : ''; ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="telepon">Telepon</label></td>
                    <td>:</td>
                    <td><input type="text" name="telepon" id="telepon" value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['telepon']) : ''; ?>"></td>
                </tr>
                <tr>
                    <td><label for="email">Email</label></td>
                    <td>:</td>
                    <td><input type="email" name="email" id="email" value="<?php echo isset($edit_data) ? htmlspecialchars($edit_data['email']) : ''; ?>"></td>
                </tr>
                <tr>
                    <td colspan="3">
                        <button type="submit" name="<?php echo isset($edit_data) ? 'edit' : 'tambah'; ?>" class="btn <?php echo isset($edit_data) ? 'btn-success' : 'btn-primary'; ?>">
                            <?php echo isset($edit_data) ? 'Update' : 'Simpan'; ?>
                        </button>
                        <?php if (isset($edit_data)) : ?>
                            <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </form>
        
        <h2>Daftar Pelanggan</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td><?php echo $row['id_pelanggan']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                    <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="action-links">
                        <a href="pelanggan.php?edit=<?php echo $row['id_pelanggan']; ?>" class="btn btn-primary" style="padding: 5px 10px;">Edit</a>
                        <a href="pelanggan.php?hapus=<?php echo $row['id_pelanggan']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')" style="padding: 5px 10px;">Hapus</a>
                    </td>
                </tr>
                <?php 
                    endwhile;
                } else {
                ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Belum ada data pelanggan.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>