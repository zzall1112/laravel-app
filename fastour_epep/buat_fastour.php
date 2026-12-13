<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $title      = mysqli_real_escape_string($conn, $_POST['title']);
    $mode       = mysqli_real_escape_string($conn, $_POST['mode']);
    $slot_total = intval($_POST['slot_total']);
    $fee        = mysqli_real_escape_string($conn, $_POST['fee']);
    $prize_pool = mysqli_real_escape_string($conn, $_POST['prize_pool']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $room_id    = mysqli_real_escape_string($conn, $_POST['room_id']);
    $room_pass  = mysqli_real_escape_string($conn, $_POST['room_pass']);

    $insert = "INSERT INTO tournaments (title, mode, slot_total, fee, prize_pool, start_time, room_id, room_pass) 
               VALUES ('$title', '$mode', '$slot_total', '$fee', '$prize_pool', '$start_time', '$room_id', '$room_pass')";

    if (mysqli_query($conn, $insert)) {
        header("Location: index.php");
        exit();
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card card-custom p-4">
            <h3 class="fw-bold text-fire mb-3"><i class="fa-solid fa-plus-circle me-2"></i>Buat Turnamen / Fastour Baru</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label text-white fw-bold">Judul Event / Fastour</label>
                    <input type="text" name="title" class="form-control form-control-custom py-2" placeholder="Contoh: Fastour Scrim Malam #12" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Mode Game</label>
                        <select name="mode" class="form-select form-select-custom py-2">
                            <option value="Squad">Squad</option>
                            <option value="Duo">Duo</option>
                            <option value="Solo">Solo</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Jumlah Max Slot</label>
                        <input type="number" name="slot_total" value="12" class="form-control form-control-custom py-2" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Biaya Pendaftaran (Fee)</label>
                        <input type="text" name="fee" placeholder="Gratis / Rp 10.000" class="form-control form-control-custom py-2" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Hadiah (Prize Pool)</label>
                        <input type="text" name="prize_pool" placeholder="Sertifikat / Nominal Rp" class="form-control form-control-custom py-2" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white fw-bold">Waktu Main</label>
                    <input type="datetime-local" name="start_time" class="form-control form-control-custom py-2" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Room ID (Opsional)</label>
                        <input type="text" name="room_id" class="form-control form-control-custom py-2" placeholder="Isi jika sudah ada">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white fw-bold">Password Room (Opsional)</label>
                        <input type="text" name="room_pass" class="form-control form-control-custom py-2" placeholder="Isi jika sudah ada">
                    </div>
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="submit" class="btn btn-fire fw-bold py-2 fs-6">Publikasikan Fastour</button>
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