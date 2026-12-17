<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — AI Consultant CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body class="cms-login-bg d-flex align-items-center justify-content-center p-3">
  <div class="card shadow-sm border rounded-4 w-100 cms-login-card">
    <div class="card-body p-4 p-md-5">
      <div class="d-flex align-items-center gap-2 mb-3 fw-bold font-heading fs-5">
        <span class="cms-brand-mark" aria-hidden="true">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z"/></svg>
        </span>
        <span>AI Consultant CMS</span>
      </div>

      <h1 class="h4 fw-bold mb-1">Administrator Sign In</h1>
      <p class="text-secondary small mb-4">Sign in to manage Raw Pages, Menus, SEO, and XML Sitemap.</p>

      @if($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold small" for="email">Email Address</label>
          <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus />
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small" for="password">Password</label>
          <input class="form-control" type="password" id="password" name="password" required />
        </div>
        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="remember" id="remember" />
          <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-cms-primary w-100 py-2">Sign In to CMS</button>
      </form>
    </div>
  </div>
</body>
</html>
