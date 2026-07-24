<h2>Data Mahasiswa</h2>
<a class="btn-link" href="/crud/tambah">Tambah Data</a>
<table class="data-table">
    <tr>
        <th>NIM</th><th>Nama</th><th>Prodi</th><th>Universitas</th><th>No. HP</th><th>Aksi</th>
    </tr>
    <?php foreach ($mahasiswa as $row): ?>
    <tr>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['prodi'] ?></td>
        <td><?= $row['universitas'] ?></td>
        <td><?= $row['nomor_handphone'] ?></td>
        <td>
            <a class="btn-link" href="/crud/edit/<?= $row['nim'] ?>">Update</a>
            <a class="btn-link" href="/crud/hapus/<?= $row['nim'] ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>