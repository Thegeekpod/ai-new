@extends('admin.layouts.app')

@section('title', 'SEO Management')
@section('breadcrumb', 'SEO Management')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">SEO Management</h1>
      <p class="text-secondary small mb-0">Database-driven Meta Titles, Meta Descriptions, and custom head scripts per URL.</p>
    </div>
    <a href="{{ route('admin.seo.create') }}" class="btn btn-cms-primary">+ Add SEO Settings</a>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
      <form method="GET" action="{{ route('admin.seo.index') }}" class="d-flex gap-2 flex-grow-1 cms-search-form">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search URL, title, or description..." class="form-control form-control-sm" />
        <button type="submit" class="btn btn-outline-secondary btn-sm">Search</button>
        @if($search !== '')
          <a href="{{ route('admin.seo.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        @endif
      </form>
      <span class="badge text-bg-light border text-secondary">{{ $records->total() }} record(s)</span>
    </div>

    @if($records->count() === 0)
      <div class="card-body text-center py-5">
        <h3 class="h5 fw-bold mb-1">No SEO Settings Found</h3>
        <p class="text-secondary small mb-3">Add custom SEO metadata for <code>/</code> or any Raw HTML page URL.</p>
        <a href="{{ route('admin.seo.create') }}" class="btn btn-cms-primary btn-sm">+ Add SEO Settings</a>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Page URL</th>
              <th>Meta Title</th>
              <th>Meta Description</th>
              <th>Last Updated</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($records as $rec)
              <tr>
                <td><code>{{ $rec->page_url }}</code></td>
                <td>{{ \Illuminate\Support\Str::limit($rec->meta_title ?: '—', 55) }}</td>
                <td>{{ \Illuminate\Support\Str::limit($rec->meta_description ?: '—', 80) }}</td>
                <td class="text-nowrap">{{ $rec->updated_at->format('M d, Y H:i') }}</td>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.seo.edit', $rec) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.seo.destroy', $rec) }}" onsubmit="return confirm('Delete SEO record for {{ $rec->page_url }}?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($records->hasPages())
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
          <span class="small text-muted">Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
          <div class="d-flex gap-2">
            @if($records->previousPageUrl())
              <a href="{{ $records->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm">← Previous</a>
            @endif
            @if($records->nextPageUrl())
              <a href="{{ $records->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next →</a>
            @endif
          </div>
        </div>
      @endif
    @endif
  </div>
@endsection
