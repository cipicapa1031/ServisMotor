<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sistem Bengkel - Login</title>

    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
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
            background-repeat: no-repeat;
            background-color: #343a40;
        }

        .card { border-radius: 1rem; }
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
                                    <h1 class="h4 text-gray-900 mb-4">🔧 Akses Sistem Bengkel 🛠️</h1>
                                </div>

                                <?php if(session()->getFlashdata('error')): ?>
                                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                                <?php endif; ?>

                                <form class="user" action="<?= base_url('login/auth') ?>" method="post">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user"
                                               name="username" placeholder="Masukkan Nama Pengguna..." required>
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user"
                                               name="password" placeholder="Kata Sandi" required>
                                    </div>

                                    <button type="submit" class="btn btn-secondary btn-user btn-block">
                                        MASUK
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center">
                                    <a class="small" href="<?= base_url('login/register') ?>">Belum punya akun? Daftar</a>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

</body>
</html>
