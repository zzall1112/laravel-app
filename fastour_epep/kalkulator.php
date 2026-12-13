<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom p-4">
            <h3 class="fw-bold text-fire mb-2"><i class="fa-solid fa-calculator me-2"></i>Kalkulator Poin Free Fire Esports</h3>
            <p class="text-subtle-light mb-4">Hitung otomatis total poin placement & kill berdasarkan sistem poin standar Free Fire Official.</p>

            <form id="calcForm" onsubmit="event.preventDefault(); calculatePoints();">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold">Peringkat (Rank Placement)</label>
                        <select id="rank" class="form-select form-select-custom py-2">
                            <option value="12">Rank 1 (Booyah) - 12 Poin</option>
                            <option value="9">Rank 2 - 9 Poin</option>
                            <option value="8">Rank 3 - 8 Poin</option>
                            <option value="7">Rank 4 - 7 Poin</option>
                            <option value="6">Rank 5 - 6 Poin</option>
                            <option value="5">Rank 6 - 5 Poin</option>
                            <option value="4">Rank 7 - 4 Poin</option>
                            <option value="3">Rank 8 - 3 Poin</option>
                            <option value="2">Rank 9 - 2 Poin</option>
                            <option value="1">Rank 10 - 1 Poin</option>
                            <option value="0">Rank 11-12 - 0 Poin</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold">Jumlah Kill Tim</label>
                        <input type="number" id="kills" class="form-control form-control-custom py-2" value="0" min="0" required>
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-fire fw-bold py-2 fs-6">Hitung Total Poin</button>
                </div>
            </form>

            <div id="resultBox" class="mt-4 p-4 rounded text-center d-none" style="background-color: #0d1117; border: 2px solid #2e3748;">
                <h5 class="text-subtle-light mb-2">Rincian Perhitungan:</h5>
                <p class="mb-2 fs-5 text-white">Placement Pts: <span id="placePts" class="text-bright-yellow fw-bold">0</span> | Kill Pts: <span id="killPts" class="text-danger fw-bold">0</span></p>
                <h2 class="fw-bold text-fire mt-3 mb-0">Total Poin: <span id="totalPts" class="text-bright-green">0</span></h2>
            </div>
        </div>
    </div>
</div>

<script>
function calculatePoints() {
    const placePts = parseInt(document.getElementById('rank').value) || 0;
    const kills = parseInt(document.getElementById('kills').value) || 0;
    const total = placePts + kills;

    document.getElementById('placePts').innerText = placePts;
    document.getElementById('killPts').innerText = kills;
    document.getElementById('totalPts').innerText = total;

    document.getElementById('resultBox').classList.remove('d-none');
}
</script>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>