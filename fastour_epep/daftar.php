<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM tournaments WHERE id = $id AND status = 'OPEN'";
$res = mysqli_query($conn, $query);
$tour = mysqli_fetch_assoc($res);

if (!$tour) {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['submit'])) {
    $team_name    = mysqli_real_escape_string($conn, $_POST['team_name']);
    $captain_name = mysqli_real_escape_string($conn, $_POST['captain_name']);
    $whatsapp     = mysqli_real_escape_string($conn, $_POST['whatsapp']);

    if ($tour['slot_filled'] < $tour['slot_total']) {
        $insert = "INSERT INTO registrations (tournament_id, team_name, captain_name, whatsapp) 
                   VALUES ('$id', '$team_name', '$captain_name', '$whatsapp')";
        
        if (mysqli_query($conn, $insert)) {
            $new_filled = $tour['slot_filled'] + 1;
            $status_update = ($new_filled >= $tour['slot_total']) ? 'FULL' : 'OPEN';
            
            mysqli_query($conn, "UPDATE tournaments SET slot_filled = $new_filled, status = '$status_update' WHERE id = $id");
            
            header("Location: detail.php?id=$id&status=registered");
            exit();
        } else {
            $message = "Gagal mendaftar, coba lagi.";
        }
    } else {
        $message = "Maaf, slot sudah penuh!";
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-custom p-4">
            <h3 class="fw-bold text-fire mb-2"><i class="fa-solid fa-pen-to-square me-2"></i>Form Pendaftaran Fastour</h3>
            <p class="text-subtle-light mb-4">Turnamen: <strong class="text-white fs-5"><?= htmlspecialchars($tour['title']) ?></strong></p>

            <?php if (!empty($message)): ?>
                <div class="alert alert-danger fw-bold"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label text-white fw-bold">Nama Tim / Guild</label>
                    <input type="text" name="team_name" class="form-control form-control-custom py-2" required placeholder="Contoh: EVOS Esports">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white fw-bold">Nama Kapten / Nickname FF</label>
                    <input type="text" name="captain_name" class="form-control form-control-custom py-2" required placeholder="Contoh: MR05">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white fw-bold">Nomor WhatsApp Kapten</label>
                    <input type="text" name="whatsapp" class="form-control form-control-custom py-2" required placeholder="081234567890">
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="submit" class="btn btn-fire fw-bold py-2 fs-6">Konfirmasi Pendaftaran</button>
                    <a href="index.php" class="btn btn-outline-light py-2 fw-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>