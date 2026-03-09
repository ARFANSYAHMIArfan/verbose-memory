<?php
include 'connection.php';
include 'header.php';

$result = $conn->query("SELECT Kelas, tot_undi_kelas FROM kelas ORDER BY tot_undi_kelas DESC");
$max = $conn->query("SELECT MAX(tot_undi_kelas) AS max_vote FROM kelas")->fetch_assoc()['max_vote'] ?? 1;
if ($max < 1) { $max = 1; }
?>
<div class="card">
    <h2>Keputusan Undian</h2>
    <?php while($row = $result->fetch_assoc()):
        $width = ($row['tot_undi_kelas'] / $max) * 100;
    ?>
    <div class="bar-row">
        <div class="bar-label"><?= htmlspecialchars($row['Kelas']) ?></div>
        <div class="bar-track">
            <div class="bar-fill" style="width:<?= $width ?>%;"><?= (int)$row['tot_undi_kelas'] ?> undi</div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<div class="card">
    <a href="export-laporan.php?type=csv"><button class="btn" style="width:220px;">Export CSV</button></a>
</div>
<?php include 'footer.php'; ?>
