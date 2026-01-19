<!DOCTYPE html>
<html>

<head>
    <title>Tambah Data</title>
</head>

<body>

    <h2 align="center">Membuat CRUD dengan CodeIgniter 4</h2>
    <h2 align="center">Menambahkan Data Baru</h2>

    <form action="<?= base_url('crud/simpan') ?>" method="post">
        <table align="center" cellpadding="5">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama">
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>
                    <textarea name="alamat" rows="3" cols="20"></textarea>
                </td>
            </tr>

            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td>
                    <input type="text" name="pekerjaan">
                </td>
            </tr>

            <tr>
                <td colspan="3" align="center">
                    <button type="submit">Tambah</button>
                </td>
            </tr>
        </table>
    </form>

</body>

</html>