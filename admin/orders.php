<?php
include '../config/koneksi.php';

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM orders ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
    <link rel="stylesheet" href="../css/orders.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">

    <div class="header">
    <h2 class="page-title">
        Data Pesanan
    </h2>

    <a href="../dashboard.php" class="back-btn">
        Kembali
    </a>
</div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($data)){ ?>

            <tr>

                <td>#<?php echo $row['id']; ?></td>

                <td><?php echo $row['nama']; ?></td>

                <td><?php echo $row['no_hp']; ?></td>

                <td class="total">
                    Rp <?php echo number_format($row['total_harga'],0,',','.'); ?>
                </td>

                <td>

                <?php
                $statusClass = '';

                if($row['status'] == 'Menunggu'){
                    $statusClass = 'status-menunggu';
                }elseif($row['status'] == 'Diproses'){
                    $statusClass = 'status-diproses';
                }elseif($row['status'] == 'Selesai'){
                    $statusClass = 'status-selesai';
                }
                ?>

                <span class="status <?php echo $statusClass; ?>">
                    <?php echo $row['status']; ?>
                </span>

                </td>

                <td>
                    <a
                        href="detail.php?id=<?php echo $row['id']; ?>"
                        class="detail-btn">
                        Detail
                    </a>
                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</body>
</html>