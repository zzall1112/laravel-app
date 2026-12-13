<?php
include 'koneksi.php';
include 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM tournaments WHERE id = $id";
$res = mysqli_query($conn, $query);
$tour = mysqli_fetch_assoc($res);

if (!$tour) {
    header("Location: index.php");
    exit();
}

// Ambil daftar peserta
$reg_query = "SELECT * FROM registrations WHERE tournament_id = $id ORDER BY id ASC";
$regs = mysqli_query($conn, $reg_query);
?>

<?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
    <div class="alert alert-success alert-dismissible fade show fw-bold text-dark" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>Pendaftaran Berhasil! Tim kamu sudah terdaftar dalam slot turnamen ini.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card card-custom p-4">
            <h3 class="fw-bold text-fire mb-3"><?= htmlspecialchars($tour['title']) ?></h3>
            <ul class="list-group list-group-flush bg-transparent">
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-2">
                    <strong class="text-subtle-light">Mode:</strong> <span class="fw-bold text-bright-yellow"><?= htmlspecialchars($tour['mode']) ?></span>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-2">
                    <strong class="text-subtle-light">Biaya:</strong> <span class="fw-bold text-bright-green"><?= htmlspecialchars($tour['fee']) ?></span>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-2">
                    <strong class="text-subtle-light">Hadiah:</strong> <span class="fw-bold text-fire"><?= htmlspecialchars($tour['prize_pool']) ?></span>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-2">
                    <strong class="text-subtle-light">Waktu Main:</strong> <span class="fw-bold text-bright-cyan"><?= date('d M Y, H:i', strtotime($tour['start_time'])) ?> WIB</span>
                </li>
            </ul>

            <div class="mt-4 p-3 rounded text-center" style="background-color: #0d121c; border: 2px dashed #ff6600;">
                <h5 class="text-bright-yellow fw-bold mb-2"><i class="fa-solid fa-key me-1"></i> ROOM ID & PASSWORD</h5>
                <?php if (!empty($tour['room_id'])): ?>
                    <p class="mb-1 text-white fs-4">ID: <strong class="text-fire"><?= htmlspecialchars($tour['room_id']) ?></strong></p>
                    <p class="mb-0 text-white fs-4">Pass: <strong class="text-fire"><?= htmlspecialchars($tour['room_pass']) ?></strong></p>
                <?php else: ?>
                    <p class="text-subtle-light mb-0 fw-medium">Room ID akan dibagikan 15 menit sebelum pertandingan dimulai.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card card-custom p-4">
            <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-users me-2 text-fire"></i>Daftar Tim Terdaftar (<?= mysqli_num_rows($regs) ?>)</h4>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle" style="border-color: #2e3748;">
                    <thead>
                        <tr class="text-bright-yellow">
                            <th>No</th>
                            <th>Nama Tim</th>
                            <th>Kapten</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($regs) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($regs)): ?>
                                <tr>
                                    <td class="fw-bold text-white"><?= $no++ ?></td>
                                    <td class="fw-bold text-fire fs-6"><?= htmlspecialchars($row['team_name']) ?></td>
                                    <td class="text-white fw-medium"><?= htmlspecialchars($row['captain_name']) ?></td>
                                    <td class="text-subtle-light small"><?= date('H:i, d M', strtotime($row['registered_at'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-subtle-light py-3">Belum ada tim yang mendaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>