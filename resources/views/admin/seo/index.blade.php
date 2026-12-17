@extends('admin.layouts.app')

@section('title', 'SEO Management')
@section('breadcrumb', 'SEO Management')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">SEO Management</h1>
      <p class="page-subtitle">Database-driven Meta Titles, Meta Descriptions, and custom head scripts per URL.</p>
    </div>
    <a href="{{ route('admin.seo.create') }}" class="btn btn-primary">+ Add SEO Settings</a>
  </div>

  <div class="card">
    <div class="card-header">
      <form method="GET" action="{{ route('admin.seo.index') }}" style="display:flex; gap:0.6rem; flex:1; max-width:420px;">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search URL, title, or description..." class="form-control" />
        <button type="submit" class="btn btn-secondary">Search</button>
        @if($search !== '')
          <a href="{{ route('admin.seo.index') }}" class="btn btn-secondary">Reset</a>
        @endif
      </form>
      <span class="badge badge-muted">{{ $records->total() }} record(s)</span>
    </div>

    @if($records->count() === 0)
      <div class="empty-state">
        <h3>No SEO Settings Found</h3>
        <p style="margin-bottom:1.25rem;">Add custom SEO metadata for `/` or any Raw HTML page URL.</p>
        <a href="{{ route('admin.seo.create') }}" class="btn btn-primary">+ Add SEO Settings</a>
      </div>
    @else
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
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
                <td>{{ $rec->updated_at->format('M d, Y H:i') }}</td>
                <td>
                  <div class="actions-row">
                    <a href="{{ route('admin.seo.edit', $rec) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.seo.destroy', $rec) }}" onsubmit="return confirm('Delete SEO record for {{ $rec->page_url }}?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if($records->hasPages())
        <div class="card-body" style="border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
          <span style="font-size:0.84rem; color:var(--text-muted);">Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
          <div class="actions-row">
            @if($records->previousPageUrl())
              <a href="{{ $records->previousPageUrl() }}" class="btn btn-secondary btn-sm">← Previous</a>
            @endif
            @if($records->nextPageUrl())
              <a href="{{ $records->nextPageUrl() }}" class="btn btn-secondary btn-sm">Next →</a>
            @endif
          </div>
        </div>
      @endif
    @endif
  </div>
@endsection
