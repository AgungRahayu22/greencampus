<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Register - GreenCampus</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0E7FC3, #80D0C7);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .register-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      padding: 40px 30px;
      width: 100%;
      max-width: 450px;
    }

    .register-card h2 {
      font-weight: 700;
      color: #0E7FC3;
      margin-bottom: 20px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-register {
      background: #0E7FC3;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      transition: 0.3s;
      color: #fff;
    }

    .btn-register:hover {
      background: #0c6aa5;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(14, 127, 195, 0.4);
    }

    .text-muted a {
      text-decoration: none;
      font-weight: 600;
      color: #0E7FC3;
    }

    .text-muted a:hover {
      color: #0c6aa5;
    }
  </style>
</head>
<body>

  <div class="register-card">
    <h2 class="text-center">Register</h2>
    <form>
      <!-- Nama Lengkap -->
      <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" placeholder="Masukkan nama lengkap" required>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" placeholder="Masukkan email" required>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Masukkan password" required>
      </div>

      <!-- Konfirmasi Password -->
      <div class="mb-3">
        <label for="confirm-password" class="form-label">Konfirmasi Password</label>
        <input type="password" class="form-control" id="confirm-password" placeholder="Ulangi password" required>
      </div>

      <!-- Tombol -->
      <button type="submit" class="btn btn-register w-100">Daftar</button>
    </form>

    <p class="text-center mt-3 text-muted">
      Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </p>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
