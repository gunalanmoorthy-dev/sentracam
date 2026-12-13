<!DOCTYPE html>
<!-- Matric Number: A218538 | Name: Gunalan A/L Moorthy | TTTM2113 Individual Project -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | SentraCam</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class="bg-dark">
  <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
      <div class="card shadow border-0 border-top border-5 border-primary">
        <div class="card-body p-4">
          <div class="text-center mb-4">
            <h3 class="mb-1"><i class="bi bi-shield-lock-fill text-info me-2"></i>SentraCam</h3>
            <small class="text-muted">Staff login</small>
          </div>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <div><?= htmlspecialchars($error) ?></div>
            </div>
          <?php endif; ?>

          <form action="<?= BASE_URL ?>logincontroller/authenticate" method="post" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input name="username" id="username" type="text" class="form-control" placeholder="Email or Staff ID"
                  value="<?= htmlspecialchars($username ?? '') ?>" required autofocus>
                <div class="invalid-feedback">
                  Please enter your email or staff ID.
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                <input name="password" id="password" type="password" class="form-control" placeholder="Enter Password" required>
                <div class="invalid-feedback">
                  Please enter your password.
                </div>
              </div>
            </div>

            <!-- Cloudflare Turnstile CAPTCHA -->
            <div class="mb-3 text-center">
              <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

<!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';

        const forms = document.querySelectorAll('.needs-validation');

        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');

            }, false);
        });

    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
