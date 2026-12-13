<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Input Data</title>
</head>
<link rel="stylesheet" href="stile.css">
<body>
    <h2 style="text-align:center;">FORM INPUT DATA</h2>
    <div class="container">

        <form action="proses.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-25">
                    <label>Nama</label>
                </div>
                <div class="col-75">
                    <input type="text" name="nama" required>
                </div>
            </div>
            <div class="row">
                <div class="col-25">
                    <label>Jenis Kelamin</label>
                </div>
                <div class="col-75">
                    <input type="radio" name="jk" value="Laki-laki"> Laki-laki
                    <input type="radio" name="jk" value="Perempuan"> Perempuan
                </div>
            </div>

            <div class="row">
                <div class="col-25">
                    <label>Program Keahlian</label>
                </div>
                <div class="col-75">
                    <select name="prodi">
                        <option value="RPL">RPL</option>
                        <option value="DKV">DKV/select></option>
                    </select>
                </div>

            </div>
            <div class="row">
                <div class="col-25">
                    <label>Alamat</label>
                </div>
                <div class="col-75">
                    <textarea name="alamat" rows="4" cols="30"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-25">
                    <label>Foto</label>
                </div>
                <div class="col-75">
                    <input type="file" name="gambar" accept="image/*" value="">
                </div>
            </div>

            <div class="row">
                <input type="submit" class="tombol" value="SIMPAN" name="btnSimpan">
                <input type="reset" value="reset">

            </div>
        </form>
    </div>
</body>

</html>