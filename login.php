<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <!-- Added animated purple abstract background elements -->
    <div class="background-blur"></div>

    <!-- Animated purple blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <!-- Enhanced card with better styling and animations -->
    <div class="login-container">
        <div class="card-glow"></div>

        <form id="login-form">
            <div class="form-header">
                <h1>LOGIN</h1>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Masukkan email" required>
                <span class="input-underline"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <span id="togglePassword" class="toggle-password">👁️</span>
                </div>

                <span class="input-underline"></span>
            </div>

            <button class="btn-login" type="submit">
                <span class="btn-text">Masuk</span>
                <span class="btn-glow"></span>
            </button>

            <p class="note">Gunakan akun yang diberikan admin.</p>
        </form>
    </div>

    <script src="assets/js/script.js"></script>

</body>

</html>