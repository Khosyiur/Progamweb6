<!DOCTYPE html>
<html>

<head>
    <title>CRUD CI4</title>
</head>

<body>

    <h2 align="center">Membuat CRUD dengan CodeIgniter 4</h2>

    <p align="center">
        <a href="<?= base_url('crud/tambah') ?>">Tambah Data</a>
    </p>

    <table border="1" cellpadding="10" align="center">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Pekerjaan</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1;
        foreach ($user as $u): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($u['nama']) ?></td>
                <td><?= esc($u['alamat']) ?></td>
                <td><?= esc($u['pekerjaan']) ?></td>
                <td>
                    <a href="<?= base_url('crud/edit/' . $u['id']) ?>">Edit</a> |
                    <a href="<?= base_url('crud/delete/' . $u['id']) ?>"
                        onclick="return confirm('Yakin hapus data?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>

</html>