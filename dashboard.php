<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}

require 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    header("Location: dashboard.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h2>Selamat Datang,
        <?php echo $_SESSION['nama']; ?>!
    </h2>

    <a href="logout.php">
        <button>Logout</button>
    </a>

    <hr>

    <?php if ($_SESSION['nama'] == 'admin') : ?>

    <h2>Menu Admin: Kelola Pengguna</h2>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php while($data = mysqli_fetch_assoc($query)) : ?>

        <tr>
            <td><?php echo $data['id']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $data['id']; ?>" style="text-decoration:none;">
                    <button>Edit</button>
                </a>
                <a href="dashboard.php?hapus=<?php echo $data['id']; ?>" style="text-decoration:none;">
                    <button>Hapus</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php else : ?>

    <?php endif; ?>
</body>
</html>