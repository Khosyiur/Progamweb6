<!DOCTYPE html>
<html>

<head>
    <title>CRUD CI4</title>
</head>

<body>

    <h2 align="center">Membuat CRUD dengan CodeIgniter 4</h2>
    <h2 align="center">Edit Data</h2>

    <form action="<?= base_url('crud/update/' . $user['id']) ?>" method="post">
        <table align="center" cellpadding="5">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama" value="<?= esc($user['nama']) ?>">
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>
                    <textarea name="alamat" rows="3" cols="20"><?= esc($user['alamat']) ?></textarea>
                </td>
            </tr>

            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td>
                    <input type="text" name="pekerjaan" value="<?= esc($user['pekerjaan']) ?>">
                </td>
            </tr>

            <tr>
                <td colspan="3" align="center">
                    <button type="submit">Simpan</button>
                </td>
            </tr>
        </table>
    </form>

</body>

</html>