<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CRUD CI4 Validasi</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">
            <div class="card-header text-center fw-bold">
                CRUD CodeIgniter 4 dengan Validasi Form
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="mb-0">Data User</h5>
                    <a href="<?= base_url('crud-validasi/tambah') ?>" class="btn btn-success btn-sm">
                        + Tambah Data
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover text-center align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Pekerjaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1;
                            foreach ($user as $u): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($u['nama']) ?></td>
                                    <td><?= esc($u['alamat']) ?></td>
                                    <td><?= esc($u['pekerjaan']) ?></td>
                                    <td>
                                        <a href="<?= base_url('crud-validasi/edit/' . $u['id']) ?>"
                                            class="btn btn-info btn-sm">
                                            Edit
                                        </a>

                                        <a href="<?= base_url('crud-validasi/delete/' . $u['id']) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
