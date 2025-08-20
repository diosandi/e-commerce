<!-- filepath: /c:/xampppbaru/htdocs/web_umkm/resources/views/Auth/register.blade.php -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
    <style>
      body {
        background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 50%, #F48FB1 100%);
        min-height: 100vh;
        font-family: 'Quicksand', Arial, sans-serif;
        position: relative;
        overflow-x: hidden;
      }

      .register-logo {
        text-align: center;
        margin-top: 48px;
        margin-bottom: 24px;
        position: relative;
        z-index: 2;
      }
      .register-logo span {
        font-size: 2.5rem;
        font-weight: 700;
        color: #AD1457;
        letter-spacing: 3px;
        text-shadow: 2px 2px 4px rgba(173, 20, 87, 0.2);
        position: relative;
      }

      .register-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(233, 30, 99, 0.2), 0 5px 15px rgba(0, 0, 0, 0.1);
        max-width: 450px;
        margin: 0 auto;
        padding: 0;
        margin-top: 32px;
        position: relative;
        z-index: 2;
        overflow: hidden;
        border: 1px solid rgba(233, 30, 99, 0.1);
      }

      .register-header {
        background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%);
        padding: 25px;
        text-align: center;
        border-radius: 20px 20px 0 0;
        position: relative;
      }

      .register-header h3 {
        font-weight: 700;
        color: #AD1457;
        margin: 0;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
      }

      .register-body {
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

      .alert-danger {
        background: rgba(233, 30, 99, 0.1);
        border: 1px solid rgba(233, 30, 99, 0.3);
        border-radius: 12px;
        color: #AD1457;
        padding: 16px;
        margin-bottom: 20px;
      }

      .alert-danger ul {
        margin: 0;
        padding-left: 20px;
      }

      .login-link {
        margin-top: 24px;
        text-align: center;
        font-size: 0.95rem;
        padding: 16px;
        background: rgba(248, 187, 217, 0.3);
        border-radius: 12px;
        color: #666;
      }

      .login-link a {
        color: #AD1457;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
      }

      .login-link a:hover {
        color: #E91E63;
        text-decoration: none;
      }

      .login-link a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -2px;
        left: 0;
        background: linear-gradient(135deg, #E91E63 0%, #AD1457 100%);
        transition: width 0.3s ease;
      }

      .login-link a:hover::after {
        width: 100%;
      }

      @media (max-width: 600px) {
        .register-card {
          max-width: 400px;
          margin: 16px;
        }
        .register-header {
          padding: 20px;
        }
        .register-body {
          padding: 24px;
        }
        .register-logo {
          margin-top: 24px;
        }
        .register-logo span {
          font-size: 2rem;
        }
      }
    </style>
  </head>
  <body>
    <div class="register-logo">
      <span>Jims Honey Poris</span>
    </div>
    <div class="register-card mb-5 mt-5">
      <div class="register-header">
        <h3>
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-person-plus" viewBox="0 0 16 16">
            <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H1s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C9.516 10.68 8.289 10 6 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
            <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/>
          </svg>
          Create Account
        </h3>
      </div>

      <div class="register-body">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('register.simpan') }}" method="POST">
          @csrf
          <div class="mb-3 text-start">
            <label for="name" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H1s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C9.516 10.68 8.289 10 6 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
              </svg>
              Full Name
            </label>
            <input type="text" name="name" class="form-control" id="name" placeholder="Enter your full name" required>
          </div>

          <div class="mb-3 text-start">
            <label for="email" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
              </svg>
              Email Address
            </label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email address" required>
          </div>

          <div class="mb-3 text-start">
            <label for="no_hp" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-phone" viewBox="0 0 16 16">
                <path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h6zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H5z"/>
                <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
              </svg>
              Phone Number
            </label>
            <input type="text" name="no_hp" class="form-control" id="no_hp" placeholder="Enter your phone number" pattern="\d{10,13}" minlength="10" maxlength="13" required>
          </div>

          <div class="mb-3 text-start">
            <label for="password" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/>
              </svg>
              Password
            </label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Create a password (8-12 characters)" minlength="8" maxlength="12" required>
          </div>

          <div class="mb-3 text-start">
            <label for="confirm_password" class="form-label">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-shield-check" viewBox="0 0 16 16">
                <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
              </svg>
              Confirm Password
            </label>
            <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirm your password" minlength="8" maxlength="12" required>
          </div>

          <button type="submit" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-plus me-2" viewBox="0 0 16 16">
              <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H1s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C9.516 10.68 8.289 10 6 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
              <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/>
            </svg>
            Create My Account
          </button>
        </form>

        <div class="login-link">
          Already have an account? <a href="/login">Sign In Here</a>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>