@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Create Raw HTML Page' : 'Edit Raw HTML Page')
@section('breadcrumb', $mode === 'create' ? 'Raw Pages / Create' : 'Raw Pages / Edit')

@push('styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/lib/codemirror.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/theme/material-darker.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/dialog/dialog.min.css" />
@endpush

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">{{ $mode === 'create' ? 'Create Raw HTML Page' : 'Edit: '.$page['file_name'] }}</h1>
      <p class="text-secondary small mb-0">Direct filesystem editor for <code>resources/views/raw-pages/</code> (HTML, CSS &amp; JS syntax support).</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      @if($mode === 'edit')
        <a href="{{ route('admin.raw-pages.preview', $page['slug']) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Preview Page</a>
      @endif
      <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-outline-secondary btn-sm">← Back to List</a>
    </div>
  </div>

  <form method="POST" action="{{ $mode === 'create' ? route('admin.raw-pages.store') : route('admin.raw-pages.update', $page['slug']) }}" id="raw-page-form">
    @csrf
    @if($mode === 'edit')
      @method('PUT')
    @endif

    <div class="card border shadow-sm rounded-3 mb-3">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold small" for="title">Page Title *</label>
            <input class="form-control" type="text" id="title" name="title" value="{{ old('title', $page['title']) }}" placeholder="e.g. About Us" required />
            @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold small" for="slug">Page URL / Slug *</label>
            <input class="form-control" type="text" id="slug" name="slug" value="{{ old('slug', $page['slug']) }}" placeholder="e.g. about-us" required />
            <div class="form-text">Accessible at <code>/{{ old('slug', $page['slug']) ?: 'your-slug' }}</code></div>
            @error('slug') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>

          <div class="col-12 col-md-4">
            <label class="form-label fw-semibold small" for="status">Status *</label>
            <select class="form-select" id="status" name="status">
              <option value="published" {{ old('status', $page['status']) === 'published' ? 'selected' : '' }}>Published (Publicly Accessible)</option>
              <option value="draft" {{ old('status', $page['status']) === 'draft' ? 'selected' : '' }}>Draft (Hidden from Public)</option>
            </select>
            @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="card border shadow-sm rounded-3">
      <div class="card-body">
        <div class="cms-editor-toolbar d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2">
          <span>HTML / CSS / JS Code Editor · Press <strong>Ctrl+F / Cmd+F</strong> to Search &amp; Replace</span>
          <button type="button" class="btn btn-outline-light btn-sm" id="btn-format-html">Format Code</button>
        </div>
        <textarea id="html-editor" name="html">{{ old('html', $page['html']) }}</textarea>
        @error('html') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
          <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" class="btn btn-cms-primary">{{ $mode === 'create' ? 'Create HTML File' : 'Save Changes to Disk' }}</button>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/lib/codemirror.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/mode/xml/xml.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/mode/javascript/javascript.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/mode/css/css.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/mode/htmlmixed/htmlmixed.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/edit/closetag.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/dialog/dialog.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/search/searchcursor.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/search/search.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/js-beautify@1.15.1/js/lib/beautify-html.min.js"></script>
  <script>
    const textarea = document.getElementById('html-editor');
    const editor = CodeMirror.fromTextArea(textarea, {
      mode: 'htmlmixed',
      theme: 'material-darker',
      lineNumbers: true,
      autoCloseTags: true,
      indentUnit: 2,
      tabSize: 2,
      lineWrapping: true
    });

    document.getElementById('raw-page-form')?.addEventListener('submit', () => editor.save());

    document.getElementById('btn-format-html')?.addEventListener('click', () => {
      if (window.html_beautify) {
        editor.setValue(window.html_beautify(editor.getValue(), { indent_size: 2, wrap_line_length: 120 }));
      }
    });

    @if($mode === 'create')
      const titleInput = document.getElementById('title');
      const slugInput = document.getElementById('slug');
      let slugTouched = false;
      slugInput?.addEventListener('input', () => { slugTouched = true; });
      titleInput?.addEventListener('input', () => {
        if (slugTouched || !slugInput) return;
        slugInput.value = titleInput.value.toLowerCase().trim()
          .replace(/[^a-z0-9\s-]/g, '')
          .replace(/\s+/g, '-')
          .replace(/-+/g, '-');
      });
    @endif
  </script>
@endpush
