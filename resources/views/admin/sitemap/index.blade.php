@extends('admin.layouts.app')

@section('title', 'XML Sitemap Management')
@section('breadcrumb', 'XML Sitemap')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">XML Sitemap Management</h1>
      <p class="text-secondary small mb-0">Physical XML sitemap stored at <code>public/sitemap.xml</code> — no database XML storage.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      @if($stats['exists'])
        <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">View Sitemap</a>
      @endif
      <form method="POST" action="{{ route('admin.sitemap.generate') }}">
        @csrf
        <button type="submit" class="btn btn-cms-primary">Generate / Regenerate Sitemap</button>
      </form>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">Sitemap URL</div>
          <div class="h5 fw-bold my-2"><code>/sitemap.xml</code></div>
          <div class="text-secondary small">Public XML endpoint</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">Total URLs</div>
          <div class="display-6 fw-bold my-2 font-heading">{{ $stats['url_count'] }}</div>
          <div class="text-secondary small">Published &amp; included URLs</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">Last Generated</div>
          <div class="h6 fw-bold my-2">{{ $stats['last_generated'] ? date('M d, Y H:i', $stats['last_generated']) : 'Never' }}</div>
          <div class="text-secondary small">Physical file timestamp</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">File Status</div>
          <div class="my-2">
            @if($stats['exists'])
              <span class="badge rounded-pill text-bg-success">File Exists</span>
            @else
              <span class="badge rounded-pill text-bg-warning">Missing</span>
            @endif
          </div>
          <div class="text-secondary small">{{ $stats['enabled'] ? 'Generation Enabled' : 'Generation Disabled' }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-header bg-white py-3">
      <h2 class="h6 fw-bold mb-0">Sitemap Configuration</h2>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.sitemap.config') }}">
        @csrf
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="enabled" value="1" id="sitemap-enabled" {{ $stats['enabled'] ? 'checked' : '' }} />
          <label class="form-check-label fw-semibold small" for="sitemap-enabled">Enable XML Sitemap Generation &amp; Public Serving</label>
        </div>

        <div class="table-responsive border rounded-3 mb-3">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Include</th>
                <th>URL</th>
                <th>Page</th>
                <th>Last Modified</th>
                <th>Priority (0.0–1.0)</th>
                <th>Change Frequency</th>
              </tr>
            </thead>
            <tbody>
              @foreach($candidates as $item)
                <tr>
                  <td>
                    <input class="form-check-input" type="checkbox" name="urls[{{ $item['url'] }}][included]" value="1" {{ $item['included'] ? 'checked' : '' }} />
                  </td>
                  <td><code>{{ $item['url'] }}</code></td>
                  <td>{{ $item['label'] }}</td>
                  <td class="text-nowrap">{{ $item['lastmod'] }}</td>
                  <td class="cms-col-priority">
                    <input type="number" step="0.1" min="0" max="1" class="form-control form-control-sm" name="urls[{{ $item['url'] }}][priority]" value="{{ $item['priority'] }}" />
                  </td>
                  <td class="cms-col-freq">
                    <select class="form-select form-select-sm" name="urls[{{ $item['url'] }}][changefreq]">
                      @foreach($changefreqs as $freq)
                        <option value="{{ $freq }}" {{ $item['changefreq'] === $freq ? 'selected' : '' }}>{{ ucfirst($freq) }}</option>
                      @endforeach
                    </select>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-outline-secondary">Save Configuration</button>
        </div>
      </form>
    </div>
  </div>
@endsection
