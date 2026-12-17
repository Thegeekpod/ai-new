@extends('admin.layouts.app')

@section('title', $mode === 'create' ? 'Create Raw HTML Page' : 'Edit Raw HTML Page')
@section('breadcrumb', $mode === 'create' ? 'Raw Pages / Create' : 'Raw Pages / Edit')

@push('styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/lib/codemirror.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/theme/material-darker.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.18/addon/dialog/dialog.min.css" />
  <style>
    .CodeMirror {
      height: 540px;
      width: 100%;
      border-radius: 10px;
      font-size: 13.5px;
      line-height: 1.55;
      border: 1px solid #1E293B;
    }
    .editor-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      flex-wrap: wrap;
      background: #0F172A;
      color: #E2E8F0;
      padding: 0.65rem 1rem;
      border-radius: 10px 10px 0 0;
      font-size: 0.8rem;
    }
    .editor-toolbar + .CodeMirror {
      border-top-left-radius: 0;
      border-top-right-radius: 0;
    }
  </style>
@endpush

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">{{ $mode === 'create' ? 'Create Raw HTML Page' : 'Edit: '.$page['file_name'] }}</h1>
      <p class="page-subtitle">Direct filesystem editor for <code>public/raw-pages/</code> (HTML, CSS &amp; JS syntax support).</p>
    </div>
    <div class="actions-row">
      @if($mode === 'edit')
        <a href="{{ route('admin.raw-pages.preview', $page['slug']) }}" target="_blank" rel="noopener" class="btn btn-secondary">Preview Page</a>
      @endif
      <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-secondary">← Back to List</a>
    </div>
  </div>

  <form method="POST" action="{{ $mode === 'create' ? route('admin.raw-pages.store') : route('admin.raw-pages.update', $page['slug']) }}" id="raw-page-form">
    @csrf
    @if($mode === 'edit')
      @method('PUT')
    @endif

    <div class="card" style="margin-bottom:1.25rem;">
      <div class="card-body">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="title">Page Title *</label>
            <input class="form-control" type="text" id="title" name="title" value="{{ old('title', $page['title']) }}" placeholder="e.g. About Us" required />
            @error('title') <span class="form-error">{{ $message }}</span> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="slug">Page URL / Slug *</label>
            <input class="form-control" type="text" id="slug" name="slug" value="{{ old('slug', $page['slug']) }}" placeholder="e.g. about-us" required />
            <span class="form-hint">Accessible at <code>/{{ old('slug', $page['slug']) ?: 'your-slug' }}</code></span>
            @error('slug') <span class="form-error">{{ $message }}</span> @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="status">Status *</label>
            <select class="form-control" id="status" name="status">
              <option value="published" {{ old('status', $page['status']) === 'published' ? 'selected' : '' }}>Published (Publicly Accessible)</option>
              <option value="draft" {{ old('status', $page['status']) === 'draft' ? 'selected' : '' }}>Draft (Hidden from Public)</option>
            </select>
            @error('status') <span class="form-error">{{ $message }}</span> @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="editor-toolbar">
          <span>HTML / CSS / JS Code Editor · Press <strong>Ctrl+F / Cmd+F</strong> to Search &amp; Replace</span>
          <div class="actions-row">
            <button type="button" class="btn btn-secondary btn-sm" id="btn-format-html">Format Code</button>
          </div>
        </div>
        <textarea id="html-editor" name="html">{{ old('html', $page['html']) }}</textarea>
        @error('html') <span class="form-error">{{ $message }}</span> @enderror

        <div style="margin-top:1.25rem; display:flex; justify-content:flex-end; gap:0.75rem;">
          <a href="{{ route('admin.raw-pages.index') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">{{ $mode === 'create' ? 'Create HTML File' : 'Save Changes to Disk' }}</button>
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
      lineWrapping: true,
      extraKeys: { 'Ctrl-Space': 'autocomplete' }
    });

    document.getElementById('raw-page-form')?.addEventListener('submit', () => {
      editor.save();
    });

    document.getElementById('btn-format-html')?.addEventListener('click', () => {
      if (window.html_beautify) {
        editor.setValue(window.html_beautify(editor.getValue(), { indent_size: 2, wrap_line_length: 120 }));
      }
    });

    // Auto-slugify from title on create mode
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
