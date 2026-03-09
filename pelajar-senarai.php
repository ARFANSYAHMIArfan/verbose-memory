<?php
include 'connection.php';
include 'admin-auth.php';
include 'header.php';
$data = $conn->query("SELECT * FROM pelajar ORDER BY Nama_Pelajar ASC");
?>
<div class="card">
    <h2>Senarai Pelajar</h2>
    <table class="table">
        <tr>
            <th>ID Pelajar</th>
            <th>Nama</th>
            <th>Status Mengundi</th>
            <th>Tindakan</th>
        </tr>
        <?php while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['Id_Pelajar']) ?></td>
            <td><?= htmlspecialchars($row['Nama_Pelajar']) ?></td>
            <td><?= htmlspecialchars($row['Status_Pelajar']) ?></td>
            <td class="action-links">
                <a href="pelajar-edit.php?id=<?= urlencode($row['Id_Pelajar']) ?>">Edit</a>
                <a href="pelajar-delete.php?id=<?= urlencode($row['Id_Pelajar']) ?>" onclick="return confirm('Padam pelajar ini?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php include 'footer.php'; ?>
