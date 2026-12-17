<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Login - <?= esc(setting('site_name')) ?></title>
    <link rel="icon" href="<?= setting_image('favicon') ?>">
    <link rel="stylesheet" href="<?= vendor_asset('bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= webpack_asset('app.css') ?>">
</head>
<body>
    <main class="login-page">
        <div class="login-card">
            <a href="<?= site_url() ?>"><img class="login-logo" src="<?= setting_image('logo_header') ?>" alt="<?= esc(setting('site_name'), 'attr') ?>"></a>
            <h1>Login admin</h1>
        <?php if (session('error')): ?>
            <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
        <?php endif ?>
            <?= form_open('login') ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= esc(session('email') ?? '', 'attr') ?>" autocomplete="username" maxlength="150" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" maxlength="72" required>
                        <button class="btn btn-toggle-password" type="button" data-toggle-password="password" aria-label="Lihat password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Login</button>
            <?= form_close() ?>
        </div>
    </main>
    <script src="<?= webpack_asset('app.js') ?>" defer></script>
</body>
</html>
