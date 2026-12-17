@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Add SEO Settings' : 'Edit SEO Settings')
@section('breadcrumb', $mode === 'create' ? 'SEO Management / Add' : 'SEO Management / Edit')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">{{ $mode === 'create' ? 'Add SEO Settings' : 'Edit SEO: '.$record->page_url }}</h1>
      <p class="page-subtitle">Configure Meta Title, Meta Description, and raw head scripts for a relative URL.</p>
    </div>
    <a href="{{ route('admin.seo.index') }}" class="btn btn-secondary">← Back to SEO List</a>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ $mode === 'create' ? route('admin.seo.store') : route('admin.seo.update', $record) }}">
        @csrf
        @if($mode === 'edit')
          @method('PUT')
        @endif

        <div class="form-group">
          <label class="form-label" for="page_url">Page URL *</label>
          <input class="form-control" type="text" id="page_url" name="page_url" value="{{ old('page_url', $record->page_url) }}" placeholder="/about-us or /" required />
          <span class="form-hint">Must be a unique relative URL starting with <code>/</code> (e.g. <code>/</code>, <code>/about-us</code>).</span>
          @error('page_url') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <label class="form-label" for="meta_title">Meta Title</label>
            <span class="form-hint"><span id="title-count">0</span> / 60 chars (Recommended: 50–60)</span>
          </div>
          <input class="form-control" type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $record->meta_title) }}" placeholder="AI Consultant | Custom AI Solutions" />
          @error('meta_title') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <label class="form-label" for="meta_description">Meta Description</label>
            <span class="form-hint"><span id="desc-count">0</span> / 160 chars (Recommended: 150–160)</span>
          </div>
          <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="Concise summary of the page for search engines...">{{ old('meta_description', $record->meta_description) }}</textarea>
          @error('meta_description') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
          <label class="form-label" for="other_scripts">Other Scripts / Tags (Injected in &lt;head&gt;)</label>
          <div class="alert alert-warning" style="margin-bottom:0.65rem;">
            <span><strong>Security Warning:</strong> Only trusted administrators should edit this field. Incorrect HTML or scripts may affect website functionality and security.</span>
          </div>
          <textarea class="form-control" id="other_scripts" name="other_scripts" rows="8" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size:0.84rem;" placeholder='<meta name="google-site-verification" content="..." />&#10;<script type="application/ld+json">{ ... }</script>'>{{ old('other_scripts', $record->other_scripts) }}</textarea>
          @error('other_scripts') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
          <a href="{{ route('admin.seo.index') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $mode === 'create' ? 'Save SEO Settings' : 'Update SEO Settings' }}</button>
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
