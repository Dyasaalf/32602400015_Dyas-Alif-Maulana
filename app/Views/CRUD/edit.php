<h2>Edit Mahasiswa</h2>
<form class="form-input" action="/crud/update/<?= $mahasiswa['nim'] ?>" method="post">
    <label>NIM</label>
    <input type="text" name="nim" value="<?= $mahasiswa['nim'] ?>">

    <label>Nama</label>
    <input type="text" name="nama" value="<?= $mahasiswa['nama'] ?>">

    <label>Prodi</label>
    <input type="text" name="prodi" value="<?= $mahasiswa['prodi'] ?>">

    <label>Universitas</label>
    <input type="text" name="universitas" value="<?= $mahasiswa['universitas'] ?>">

    <label>Nomor HP</label>
    <input type="text" name="nomor_handphone" value="<?= $mahasiswa['nomor_handphone'] ?>">

    <input type="submit" class="btn" value="Update">
</form>