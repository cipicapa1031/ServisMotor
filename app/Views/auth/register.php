<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Sistem Bengkel</title>

    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        .bg-gradient-industrial {
            background-color: #343a40;
            background-image: linear-gradient(180deg, #5a6268 10%, #343a40 100%);
        }
        .bg-bengkel-image {
            background: url('<?= base_url("img/bengkel.png") ?>');
            background-position: center;
            background-size: cover;
        }
    </style>
</head>

<body class="bg-gradient-industrial">

<div class="container">

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">

                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-bengkel-image"></div>

                        <div class="col-lg-6">
                            <div class="p-5">

                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">📝 Daftar Akun Bengkel</h1>
                                </div>

                                <?php if(session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                                <?php endif; ?>

                                <?php if(session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                                <?php endif; ?>

                                <form class="user" action="<?= base_url('login/saveRegister') ?>" method="post">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user"
                                               name="nama_lengkap" placeholder="Nama Lengkap..." required>
                                    </div>

                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user"
                                               name="username" placeholder="Username..." required>
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user"
                                               name="password" placeholder="Password..." required>
                                    </div>

                                    <div class="form-group">
                                        <select name="role" class="form-control" required>
                                          
                                            <option value="admin">Admin</option>
                                            
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-warning btn-user btn-block">
                                        DAFTAR
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center">
                                    <a class="small" href="<?= base_url('login') ?>">Sudah punya akun? Login</a>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
