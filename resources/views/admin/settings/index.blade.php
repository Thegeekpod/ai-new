@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')
@section('page_subtitle', 'Manage global branding, default homepage, robots.txt, and head/body/footer scripts')

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
      {{-- Left Column: General, Branding & Robots.txt --}}
      <div class="col-12 col-lg-6">
        {{-- Default Home Page --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Default Home Page</h2>
          </div>
          <div class="card-body">
            <label for="default_home_slug" class="form-label fw-medium">Active Homepage (Published Raw Page)</label>
            <select
              id="default_home_slug"
              name="default_home_slug"
              class="form-select @error('default_home_slug') is-invalid @enderror"
              required
            >
              @forelse($rawPages as $page)
                <option
                  value="{{ $page['slug'] }}"
                  @selected(old('default_home_slug', $settings->default_home_slug) === $page['slug'])
                >
                  {{ $page['title'] }} ({{ $page['url'] }})
                </option>
              @empty
                <option value="home" selected>Home (/home)</option>
              @endforelse
            </select>
            @error('default_home_slug')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
              The selected Raw Page will be served at the root URL <code>/</code> using the shared Header &amp; Footer layout.
            </div>
          </div>
        </div>

        {{-- Brand Logo & Favicon --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Brand Logo &amp; Favicon</h2>
          </div>
          <div class="card-body">
            <div class="mb-4">
              <label for="logo" class="form-label fw-medium">Site Logo (PNG, JPG, WebP, SVG — max 2MB)</label>
              <input
                type="file"
                id="logo"
                name="logo"
                accept=".png,.jpg,.jpeg,.webp,.svg"
                class="form-control @error('logo') is-invalid @enderror"
              >
              @error('logo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror

              @if($settings->logo_path)
                <div class="mt-3 p-3 bg-light border rounded d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <img
                      src="{{ asset($settings->logo_path) }}"
                      alt="Current Site Logo"
                      width="140"
                      height="40"
                      class="object-fit-contain bg-white p-1 border rounded"
                    >
                    <span class="small text-muted">{{ $settings->logo_path }}</span>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="remove_logo" name="remove_logo">
                    <label class="form-check-label small text-danger" for="remove_logo">
                      Remove logo (use default icon)
                    </label>
                  </div>
                </div>
              @endif
            </div>

            <div>
              <label for="favicon" class="form-label fw-medium">Favicon (ICO, PNG, SVG, WebP — max 1MB)</label>
              <input
                type="file"
                id="favicon"
                name="favicon"
                accept=".ico,.png,.svg,.webp"
                class="form-control @error('favicon') is-invalid @enderror"
              >
              @error('favicon')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror

              @if($settings->favicon_path)
                <div class="mt-3 p-3 bg-light border rounded d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3">
                    <img
                      src="{{ asset($settings->favicon_path) }}"
                      alt="Current Favicon"
                      width="32"
                      height="32"
                      class="object-fit-contain bg-white p-1 border rounded"
                    >
                    <span class="small text-muted">{{ $settings->favicon_path }}</span>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="remove_favicon" name="remove_favicon">
                    <label class="form-check-label small text-danger" for="remove_favicon">
                      Remove favicon
                    </label>
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>

        {{-- Robots.txt Editor --}}
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">robots.txt (Physical File)</h2>
            <a href="{{ url('/robots.txt') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
              View /robots.txt
            </a>
          </div>
          <div class="card-body">
            <label for="robots_txt" class="form-label fw-medium">Direct Edit <code>public/robots.txt</code></label>
            <textarea
              id="robots_txt"
              name="robots_txt"
              rows="7"
              class="form-control font-monospace @error('robots_txt') is-invalid @enderror"
              placeholder="User-agent: *&#10;Disallow:"
            >{{ old('robots_txt', $robotsContent) }}</textarea>
            @error('robots_txt')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      {{-- Right Column: Global Scripts --}}
      <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Global Scripts &amp; Verification Tags</h2>
          </div>
          <div class="card-body">
            <div class="alert alert-warning small mb-4" role="alert">
              Only trusted administrators should edit these fields. Incorrect HTML or scripts may affect website functionality and security.
            </div>

            <div class="mb-4">
              <label for="global_head_scripts" class="form-label fw-medium">
                Global <code>&lt;head&gt;</code> Scripts
              </label>
              <textarea
                id="global_head_scripts"
                name="global_head_scripts"
                rows="6"
                class="form-control font-monospace @error('global_head_scripts') is-invalid @enderror"
                placeholder="<!-- Google Tag Manager, Analytics, Meta verification tags -->"
              >{{ old('global_head_scripts', $settings->global_head_scripts) }}</textarea>
              @error('global_head_scripts')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Injected inside <code>&lt;head&gt;</code> on every frontend page.</div>
            </div>

            <div class="mb-4">
              <label for="global_body_scripts" class="form-label fw-medium">
                Global <code>&lt;body&gt;</code> Top Scripts
              </label>
              <textarea
                id="global_body_scripts"
                name="global_body_scripts"
                rows="5"
                class="form-control font-monospace @error('global_body_scripts') is-invalid @enderror"
                placeholder="<!-- Google Tag Manager (noscript) -->"
              >{{ old('global_body_scripts', $settings->global_body_scripts) }}</textarea>
              @error('global_body_scripts')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Injected immediately after the opening <code>&lt;body&gt;</code> tag.</div>
            </div>

            <div class="mb-2">
              <label for="global_footer_scripts" class="form-label fw-medium">
                Global Footer Scripts
              </label>
              <textarea
                id="global_footer_scripts"
                name="global_footer_scripts"
                rows="5"
                class="form-control font-monospace @error('global_footer_scripts') is-invalid @enderror"
                placeholder="<!-- Chat widgets, tracking pixels, custom JS -->"
              >{{ old('global_footer_scripts', $settings->global_footer_scripts) }}</textarea>
              @error('global_footer_scripts')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Injected right before the closing <code>&lt;/body&gt;</code> tag.</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
      <button type="submit" class="btn btn-primary px-4">
        Save Settings
      </button>
    </div>
  </form>
@endsection
