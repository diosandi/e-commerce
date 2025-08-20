<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custome.css') }}">
    <style>
      body {
        background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 50%, #F48FB1 100%);
        min-height: 100vh;
        font-family: 'Quicksand', Arial, sans-serif;
        position: relative;
        overflow-x: hidden;
      }

      .login-logo {
        text-align: center;
        margin-top: 48px;
        margin-bottom: 24px;
        position: relative;
        z-index: 2;
      }
      .login-logo span {
        font-size: 2.5rem;
        font-weight: 700;
        color: #AD1457;
        letter-spacing: 3px;
        text-shadow: 2px 2px 4px rgba(173, 20, 87, 0.2);
        position: relative;
      }

      .login-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(233, 30, 99, 0.2), 0 5px 15px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        margin: 0 auto;
        padding: 0;
        margin-top: 32px;
        position: relative;
        z-index: 2;
        overflow: hidden;
        border: 1px solid rgba(233, 30, 99, 0.1);
      }

      .login-header {
        background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
        padding: 25px;
        text-align: center;
        border-radius: 20px 20px 0 0;
        position: relative;
      }

      .login-header h3 {
        font-weight: 700;
        color: #AD1457;
        margin: 0;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
      }

      .login-body {
        padding: 30px;
      }
      .form-label {
        font-weight: 600;
        color: #AD1457;
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .form-control {
        border-radius: 12px;
        border: 2px solid #F8BBD9;
        font-size: 1rem;
        padding: 12px 16px;
        margin-bottom: 16px;
        box-shadow: none;
        transition: all 0.3s ease;
        background: #fafafa;
      }

      .form-control:focus {
        border-color: #E91E63;
        box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
        background: #fff;
        transform: translateY(-1px);
      }

      .form-control::placeholder {
        color: #999;
        font-size: 0.9rem;
      }

      .form-check-label {
        color: #AD1457;
        font-size: 0.9rem;
        font-weight: 500;
      }

      .form-check-input:checked {
        background-color: #E91E63;
        border-color: #E91E63;
      }

      .btn-primary {
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%);
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 14px 20px;
        width: 100%;
        margin-top: 16px;
        box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
      }

      .btn-primary:hover {
        background: linear-gradient(135deg, #C2185B 0%, #880E4F 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
      }

      .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(233, 30, 99, 0.3);
      }

      .text-danger {
        color: #E91E63 !important;
        font-size: 0.85rem;
        margin-top: 4px;
        margin-bottom: 8px;
        padding: 8px 12px;
        background: rgba(233, 30, 99, 0.1);
        border-radius: 8px;
        border-left: 3px solid #E91E63;
      }

      .register-link {
        margin-top: 24px;
        text-align: center;
        font-size: 0.95rem;
        padding: 16px;
        background: rgba(248, 187, 217, 0.3);
        border-radius: 12px;
        color: #666;
      }

      .register-link a {
        color: #AD1457;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
      }

      .register-link a:hover {
        color: #E91E63;
        text-decoration: none;
      }

      .register-link a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -2px;
        left: 0;
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%);
        transition: width 0.3s ease;
      }

      .register-link a:hover::after {
        width: 100%;
      }

      .btn-back {
        position: absolute;
        left: 20px;
        top: 20px;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        z-index: 3;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      }

      .btn-back:hover {
        background: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      }

      @media (max-width: 600px) {
        .login-card {
          max-width: 350px;
          margin: 16px;
        }
        .login-header {
          padding: 20px;
        }
        .login-body {
          padding: 24px;
        }
        .login-logo {
          margin-top: 24px;
        }
        .login-logo span {
          font-size: 2rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="login-logo">
      <span>Jims Honey Poris</span>
    </div>
    <div class="login-card position-relative mb-5 mt-5">
      <a href="/" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#AD1457" class="bi bi-arrow-left" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M15 8a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 7.5H14.5A.5.5 0 0 1 15 8z"/>
        </svg>
      </a>

      <div class="login-header">
        <h3>
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
          </svg>
          Login
        </h3>
      </div>

      <div class="login-body">
        <form action="" method="POST">
          @csrf
          <div class="mb-3 text-start">
            <label for="email" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
              </svg>
              Email Address
            </label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required>
            @error('email')
              <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3 text-start">
            <label for="password" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/>
              </svg>
              Password
            </label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            @error('password')
              <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3 form-check text-start">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
          </div>

          <button type="submit" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-in-right me-2" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0v-2z"/>
              <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
            </svg>
            Sign In to Account
          </button>
        </form>

        <div class="register-link">
          Don't have an account? <a href="/register">Create Account</a>
        </div>
      </div>
    </div>
    @include('sweetalert::alert')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
