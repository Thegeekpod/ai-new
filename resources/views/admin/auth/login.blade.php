<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — AI Consultant CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body style="min-height:100vh; display:grid; place-items:center; padding:1.5rem; background: radial-gradient(circle at 20% 20%, rgba(101,88,232,0.08), transparent 45%), radial-gradient(circle at 80% 80%, rgba(6,182,212,0.08), transparent 45%), #F8FAFC;">
  <div class="card" style="width:100%; max-width:420px;">
    <div class="card-body" style="padding:2rem;">
      <div class="admin-brand" style="border-bottom:none; padding:0 0 1.25rem; margin-bottom:0.5rem;">
        <span class="admin-brand-mark" aria-hidden="true">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z"/></svg>
        </span>
        <span>AI Consultant CMS</span>
      </div>
      <h1 style="font-size:1.4rem; margin-bottom:0.35rem;">Administrator Sign In</h1>
      <p style="font-size:0.88rem; color:var(--text-secondary); margin-bottom:1.5rem;">Sign in to manage Raw Pages, Menus, SEO, and XML Sitemap.</p>

      @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus />
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" type="password" id="password" name="password" required />
        </div>
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; font-size:0.86rem;">
          <label style="display:flex; align-items:center; gap:0.45rem; cursor:pointer;">
            <input type="checkbox" name="remember" />
            <span>Remember me</span>
          </label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Sign In to CMS</button>
      </form>
    </div>
  </div>
</body>
</html>
