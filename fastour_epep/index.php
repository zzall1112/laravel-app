<?php
include 'koneksi.php';
include 'header.php';

$query = "SELECT * FROM tournaments ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="p-4 mb-4 rounded-3 text-center" style="background: linear-gradient(135deg, #18202e, #0e121a); border: 2px solid #ff6600;">
    <h1 class="fw-bold text-fire display-6 mb-2"><i class="fa-solid fa-trophy me-2"></i>Skena Fastour Free Fire</h1>
    <p class="lead mb-0 text-white fw-medium">Cari slot fastour, masuk room ID tepat waktu, dan klaim Booyah tim kamu!</p>
</div>

<div class="row g-4">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-2 fs-6"><?= htmlspecialchars($row['mode']) ?></span>
                        <span class="badge rounded-pill px-3 py-2 fs-6 <?= $row['status'] == 'OPEN' ? 'badge-open' : 'badge-full' ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </div>

                    <h4 class="fw-bold text-white mb-3"><?= htmlspecialchars($row['title']) ?></h4>
                    
                    <p class="text-subtle-light mb-2"><i class="fa-solid fa-coins me-2 text-bright-yellow"></i> Fee: <strong class="text-white"><?= htmlspecialchars($row['fee']) ?></strong></p>
                    <p class="text-subtle-light mb-2"><i class="fa-solid fa-gift me-2 text-fire"></i> Hadiah: <strong class="text-white"><?= htmlspecialchars($row['prize_pool']) ?></strong></p>
                    <p class="text-subtle-light mb-3"><i class="fa-solid fa-clock me-2 text-bright-cyan"></i> Jam: <strong class="text-white"><?= date('d M Y, H:i', strtotime($row['start_time'])) ?> WIB</strong></p>

                    <div class="mb-3 p-2 rounded" style="background-color: #0f131c;">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-subtle-light fw-bold">Sisa Slot:</span>
                            <span class="fw-bold text-fire fs-6"><?= $row['slot_filled'] ?> / <?= $row['slot_total'] ?></span>
                        </div>
                        <div class="progress" style="height: 10px; background-color: #2a3342;">
                            <?php $percent = ($row['slot_filled'] / $row['slot_total']) * 100; ?>
                            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $percent ?>%;"></div>
                        </div>
                    </div>

                    <div class="mt-auto d-grid gap-2">
                        <?php if ($row['status'] == 'OPEN' && $row['slot_filled'] < $row['slot_total']): ?>
                            <a href="daftar.php?id=<?= $row['id'] ?>" class="btn btn-fire py-2 fs-6"><i class="fa-solid fa-user-plus me-1"></i> Daftar Sekarang</a>
                        <?php else: ?>
                            <button class="btn btn-secondary py-2 fw-bold" disabled>Slot Penuh / Selesai</button>
                        <?php endif; ?>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-light py-2 fw-bold"><i class="fa-solid fa-eye me-1"></i> Lihat Room ID & Detail</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center text-subtle-light py-5">
            <p class="fs-5">Belum ada turnamen atau fastour yang dibuat.</p>
        </div>
    <?php endif; ?>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>