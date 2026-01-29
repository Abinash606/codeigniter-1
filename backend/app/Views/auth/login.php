<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>

<body>
    <!-- Decorative circles -->
    <div class="circle-decoration circle-1"></div>
    <div class="circle-decoration circle-2"></div>

    <div class="login-container">
        <div class="login-header">
            <div class="icon-container">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <h4>Admin Panel</h4>
            <p>Sign in to continue</p>
        </div>

        <div class="login-body">
            <form method="post" action="<?= base_url('login') ?>">
                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
                <?php endif; ?>

                <div class="input-group-custom">
                    <div class="input-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <input type="email" name="email" class="form-control-custom" placeholder="Enter your email"
                        required>
                </div>

                <div class="input-group-custom">
                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" name="password" id="password" class="form-control-custom"
                        placeholder="Enter your password" required>
                    <button type="button" class="eye-button" id="togglePassword">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Sign In
                </button>

                <!-- <div class="forgot-password">
                    <a href="#">Forgot your password?</a>
                </div> -->
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/login.js') ?>"></script>
</body>

</html>