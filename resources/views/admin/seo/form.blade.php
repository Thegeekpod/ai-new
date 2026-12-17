@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Add SEO Settings' : 'Edit SEO Settings')
@section('breadcrumb', $mode === 'create' ? 'SEO Management / Add' : 'SEO Management / Edit')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">{{ $mode === 'create' ? 'Add SEO Settings' : 'Edit SEO: '.$record->page_url }}</h1>
      <p class="text-secondary small mb-0">Configure Meta Title, Meta Description, and raw head scripts for a relative URL.</p>
    </div>
    <a href="{{ route('admin.seo.index') }}" class="btn btn-outline-secondary btn-sm">← Back to SEO List</a>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-body">
      <form method="POST" action="{{ $mode === 'create' ? route('admin.seo.store') : route('admin.seo.update', $record) }}">
        @csrf
        @if($mode === 'edit')
          @method('PUT')
        @endif

        <div class="mb-3">
          <label class="form-label fw-semibold small" for="page_url">Page URL *</label>
          <input class="form-control" type="text" id="page_url" name="page_url" value="{{ old('page_url', $record->page_url) }}" placeholder="/about-us or /" required />
          <div class="form-text">Must be a unique relative URL starting with <code>/</code> (e.g. <code>/</code>, <code>/about-us</code>).</div>
          @error('page_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
            <label class="form-label fw-semibold small mb-0" for="meta_title">Meta Title</label>
            <span class="form-text mt-0"><span id="title-count">0</span> / 60 chars (Recommended: 50–60)</span>
          </div>
          <input class="form-control" type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $record->meta_title) }}" placeholder="AI Consultant | Custom AI Solutions" />
          @error('meta_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
            <label class="form-label fw-semibold small mb-0" for="meta_description">Meta Description</label>
            <span class="form-text mt-0"><span id="desc-count">0</span> / 160 chars (Recommended: 150–160)</span>
          </div>
          <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="Concise summary of the page for search engines...">{{ old('meta_description', $record->meta_description) }}</textarea>
          @error('meta_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold small" for="other_scripts">Other Scripts / Tags (Injected in &lt;head&gt;)</label>
          <div class="alert alert-warning py-2 small mb-2">
            <strong>Security Warning:</strong> Only trusted administrators should edit this field. Incorrect HTML or scripts may affect website functionality and security.
          </div>
          <textarea class="form-control cms-code-textarea" id="other_scripts" name="other_scripts" rows="8" placeholder='<meta name="google-site-verification" content="..." />&#10;<script type="application/ld+json">{ ... }</script>'>{{ old('other_scripts', $record->other_scripts) }}</textarea>
          @error('other_scripts') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2">
          <a href="{{ route('admin.seo.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" class="btn btn-cms-primary">{{ $mode === 'create' ? 'Save SEO Settings' : 'Update SEO Settings' }}</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    const titleEl = document.getElementById('meta_title');
    const titleCount = document.getElementById('title-count');
    const descEl = document.getElementById('meta_description');
    const descCount = document.getElementById('desc-count');

    const syncCounts = () => {
      if (titleEl && titleCount) titleCount.textContent = titleEl.value.length;
      if (descEl && descCount) descCount.textContent = descEl.value.length;
    };
    titleEl?.addEventListener('input', syncCounts);
    descEl?.addEventListener('input', syncCounts);
    syncCounts();
  </script>
@endpush
