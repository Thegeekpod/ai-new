@extends('admin.layouts.app')

@section('title', 'Raw HTML Pages')
@section('breadcrumb', 'Raw Pages')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Raw HTML Pages</h1>
      <p class="text-secondary small mb-0">Physical HTML files stored in <code>resources/views/raw-pages/</code> — no database storage for HTML content.</p>
    </div>
    <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-cms-primary">+ Create New Page</a>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
      <form method="GET" action="{{ route('admin.raw-pages.index') }}" class="d-flex gap-2 flex-grow-1 cms-search-form">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search title or URL slug..." class="form-control form-control-sm" />
        <button type="submit" class="btn btn-outline-secondary btn-sm">Search</button>
        @if($search !== '')
          <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
      </form>
      <span class="badge text-bg-light border text-secondary">{{ $pages->total() }} file(s)</span>
    </div>

    @if($pages->count() === 0)
      <div class="card-body text-center py-5">
        <h3 class="h5 fw-bold mb-1">No Raw HTML Pages Found</h3>
        <p class="text-secondary small mb-3">Create your first physical HTML page inside <code>resources/views/raw-pages/</code>.</p>
        <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-cms-primary btn-sm">+ Create New Page</a>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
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
                <td class="fw-semibold">{{ $page['title'] }}</td>
                <td>
                  @if($page['status'] === 'published')
                    <a href="{{ url($page['url']) }}" target="_blank" rel="noopener" class="fw-semibold text-decoration-none">{{ $page['url'] }}</a>
                  @else
                    <span class="text-muted">{{ $page['url'] }}</span>
                  @endif
                </td>
                <td><code>{{ $page['file_name'] }}</code></td>
                <td>{{ number_format($page['file_size'] / 1024, 2) }} KB</td>
                <td class="text-nowrap">{{ date('M d, Y H:i', $page['last_modified']) }}</td>
                <td>
                  @if($page['status'] === 'published')
                    <span class="badge rounded-pill text-bg-success">Published</span>
                  @else
                    <span class="badge rounded-pill text-bg-warning">Draft</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.raw-pages.edit', $page['slug']) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                    <a href="{{ route('admin.raw-pages.preview', $page['slug']) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Preview</a>
                    <form method="POST" action="{{ route('admin.raw-pages.destroy', $page['slug']) }}" onsubmit="return confirm('Delete {{ $page['file_name'] }} permanently from disk?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($pages->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
          <span class="small text-muted">Page {{ $pages->currentPage() }} of {{ $pages->lastPage() }}</span>
          <div class="d-flex gap-2">
            @if($pages->previousPageUrl())
              <a href="{{ $pages->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm">← Previous</a>
            @endif
            @if($pages->nextPageUrl())
              <a href="{{ $pages->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next →</a>
            @endif
          </div>
        </div>
      @endif
    @endif
  </div>
@endsection
