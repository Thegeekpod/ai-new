@extends('admin.layouts.app')

@section('title', 'XML Sitemap Management')
@section('breadcrumb', 'XML Sitemap')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">XML Sitemap Management</h1>
      <p class="page-subtitle">Physical XML sitemap stored at <code>public/sitemap.xml</code> — no database XML storage.</p>
    </div>
    <div class="actions-row">
      @if($stats['exists'])
        <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="btn btn-secondary">View Sitemap</a>
      @endif
      <form method="POST" action="{{ route('admin.sitemap.generate') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Generate / Regenerate Sitemap</button>
      </form>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Sitemap URL</div>
      <div class="stat-value" style="font-size:1.15rem;"><code>/sitemap.xml</code></div>
      <div class="stat-meta">Public XML endpoint</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Total URLs</div>
      <div class="stat-value">{{ $stats['url_count'] }}</div>
      <div class="stat-meta">Published &amp; included URLs</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Last Generated</div>
      <div class="stat-value" style="font-size:1.15rem;">{{ $stats['last_generated'] ? date('M d, Y H:i', $stats['last_generated']) : 'Never' }}</div>
      <div class="stat-meta">Physical file timestamp</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">File Status</div>
      <div class="stat-value">
        @if($stats['exists'])
          <span class="badge badge-success">File Exists</span>
        @else
          <span class="badge badge-warning">Missing</span>
        @endif
      </div>
      <div class="stat-meta">{{ $stats['enabled'] ? 'Generation Enabled' : 'Generation Disabled' }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 style="font-size:1.05rem;">Sitemap Configuration</h2>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.sitemap.config') }}">
        @csrf
        <label style="display:flex; align-items:center; gap:0.5rem; font-weight:600; margin-bottom:1.25rem;">
          <input type="checkbox" name="enabled" value="1" {{ $stats['enabled'] ? 'checked' : '' }} />
          Enable XML Sitemap Generation &amp; Public Serving
        </label>

        <div class="table-wrap" style="border:1px solid var(--border); border-radius:10px; margin-bottom:1.25rem;">
          <table class="admin-table">
            <thead>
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
                    <input type="checkbox" name="urls[{{ $item['url'] }}][included]" value="1" {{ $item['included'] ? 'checked' : '' }} />
                  </td>
                  <td><code>{{ $item['url'] }}</code></td>
                  <td>{{ $item['label'] }}</td>
                  <td>{{ $item['lastmod'] }}</td>
                  <td style="width:140px;">
                    <input type="number" step="0.1" min="0" max="1" class="form-control" name="urls[{{ $item['url'] }}][priority]" value="{{ $item['priority'] }}" />
                  </td>
                  <td style="width:170px;">
                    <select class="form-control" name="urls[{{ $item['url'] }}][changefreq]">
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

        <div style="display:flex; justify-content:flex-end;">
          <button type="submit" class="btn btn-secondary">Save Configuration</button>
        </div>
      </form>
    </div>
  </div>
@endsection
