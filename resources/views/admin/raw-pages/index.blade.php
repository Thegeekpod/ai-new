@extends('admin.layouts.app')

@section('title', 'Raw HTML Pages')
@section('breadcrumb', 'Raw Pages')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Raw HTML Pages</h1>
      <p class="page-subtitle">Physical HTML files stored in <code>public/raw-pages/</code> — no database storage for HTML content.</p>
    </div>
    <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-primary">+ Create New Page</a>
  </div>

  <div class="card">
    <div class="card-header">
      <form method="GET" action="{{ route('admin.raw-pages.index') }}" style="display:flex; gap:0.6rem; flex:1; max-width:420px;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search title or URL slug..." class="form-control" />
        <button type="submit" class="btn btn-secondary">Search</button>
        @if($search !== '')
          <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-secondary">Reset</a>
        @endif
      </form>
      <span class="badge badge-muted">{{ $pages->total() }} file(s)</span>
    </div>

    @if($pages->count() === 0)
      <div class="empty-state">
        <h3>No Raw HTML Pages Found</h3>
        <p style="margin-bottom:1.25rem;">Create your first physical HTML page inside <code>public/raw-pages/</code>.</p>
        <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-primary">+ Create New Page</a>
      </div>
    @else
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Page Title</th>
              <th>Page URL</th>
              <th>File Name</th>
              <th>File Size</th>
              <th>Last Modified</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pages as $page)
              <tr>
                <td><strong>{{ $page['title'] }}</strong></td>
                <td>
                  @if($page['status'] === 'published')
                    <a href="{{ url($page['url']) }}" target="_blank" rel="noopener" style="color:var(--accent-primary); font-weight:600;">{{ $page['url'] }}</a>
                  @else
                    <span style="color:var(--text-muted);">{{ $page['url'] }}</span>
                  @endif
                </td>
                <td><code>{{ $page['file_name'] }}</code></td>
                <td>{{ number_format($page['file_size'] / 1024, 2) }} KB</td>
                <td>{{ date('M d, Y H:i', $page['last_modified']) }}</td>
                <td>
                  @if($page['status'] === 'published')
                    <span class="badge badge-success">Published</span>
                  @else
                    <span class="badge badge-warning">Draft</span>
                  @endif
                </td>
                <td>
                  <div class="actions-row">
                    <a href="{{ route('admin.raw-pages.edit', $page['slug']) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <a href="{{ route('admin.raw-pages.preview', $page['slug']) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">Preview</a>
                    <form method="POST" action="{{ route('admin.raw-pages.destroy', $page['slug']) }}" onsubmit="return confirm('Delete {{ $page['file_name'] }} permanently from disk?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($pages->hasPages())
        <div class="card-body" style="border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
          <span style="font-size:0.84rem; color:var(--text-muted);">Page {{ $pages->currentPage() }} of {{ $pages->lastPage() }}</span>
          <div class="actions-row">
            @if($pages->previousPageUrl())
              <a href="{{ $pages->previousPageUrl() }}" class="btn btn-secondary btn-sm">← Previous</a>
            @endif
            @if($pages->nextPageUrl())
              <a href="{{ $pages->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next →</a>
            @endif
          </div>
        </div>
      @endif
    @endif
  </div>
@endsection
