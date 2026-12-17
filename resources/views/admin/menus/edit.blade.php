@extends('admin.layouts.app')

@section('title', 'Edit Menu: '.$menu->name)
@section('breadcrumb', 'Menu Management / '.$menu->name)

@push('styles')
  <style>
    .menu-editor-grid { display: grid; grid-template-columns: 380px 1fr; gap: 1.5rem; align-items: start; }
    .menu-item-row {
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0.85rem 1rem;
      margin-bottom: 0.6rem;
    }
    .menu-item-head { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; }
    .drag-handle { cursor: grab; color: var(--text-muted); font-weight: 700; padding-right: 0.35rem; }
    .menu-children { margin-left: 1.75rem; margin-top: 0.65rem; border-left: 2px solid var(--bg-soft-violet); padding-left: 0.85rem; }
    @media (max-width: 1023px) { .menu-editor-grid { grid-template-columns: 1fr; } }
  </style>
@endpush

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">{{ $menu->name }}</h1>
      <p class="page-subtitle">Location: <strong>{{ ucfirst($menu->location) }}</strong> · Drag items to reorder and configure parent-child dropdowns.</p>
    </div>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">← All Menus</a>
  </div>

  <div class="menu-editor-grid">
    <div>
      <div class="card" style="margin-bottom:1.25rem;">
        <div class="card-header"><h2 style="font-size:1rem;">Menu Settings</h2></div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.menus.update', $menu) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label class="form-label" for="m-name">Menu Name</label>
              <input class="form-control" type="text" id="m-name" name="name" value="{{ $menu->name }}" required />
            </div>
            <div class="form-group">
              <label class="form-label" for="m-loc">Location</label>
              <select class="form-control" id="m-loc" name="location">
                <option value="header" {{ $menu->location === 'header' ? 'selected' : '' }}>Header</option>
                <option value="footer" {{ $menu->location === 'footer' ? 'selected' : '' }}>Footer</option>
              </select>
            </div>
            <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.88rem; margin-bottom:1rem;">
              <input type="checkbox" name="is_active" value="1" {{ $menu->is_active ? 'checked' : '' }} /> Active Menu
            </label>
            <button type="submit" class="btn btn-secondary btn-sm">Save Menu Settings</button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h2 style="font-size:1rem;">Add Menu Item</h2></div>
        <div class="card-body">
          @if(!empty($rawPages))
            <div class="form-group">
              <label class="form-label" for="raw-page-picker">Quick Fill from Raw Page</label>
              <select class="form-control" id="raw-page-picker">
                <option value="">-- Select Raw Page --</option>
                @foreach($rawPages as $rp)
                  <option value="{{ $rp['url'] }}" data-title="{{ $rp['title'] }}">{{ $rp['title'] }} ({{ $rp['url'] }})</option>
                @endforeach
              </select>
            </div>
          @endif

          <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}">
            @csrf
            <div class="form-group">
              <label class="form-label" for="item-label">Menu Label *</label>
              <input class="form-control" type="text" id="item-label" name="label" placeholder="e.g. About Us" required />
            </div>
            <div class="form-group">
              <label class="form-label" for="item-url">Menu URL *</label>
              <input class="form-control" type="text" id="item-url" name="url" placeholder="/about-us or https://..." required />
            </div>
            <div class="form-group">
              <label class="form-label" for="item-parent">Parent Menu Item</label>
              <select class="form-control" id="item-parent" name="parent_id">
                <option value="">None (Top Level)</option>
                @foreach($menu->rootItems as $root)
                  <option value="{{ $root->id }}">{{ $root->label }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="item-target">Target</label>
              <select class="form-control" id="item-target" name="target">
                <option value="_self">Same Tab (_self)</option>
                <option value="_blank">New Tab (_blank)</option>
              </select>
            </div>
            <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.88rem; margin-bottom:1rem;">
              <input type="checkbox" name="is_active" value="1" checked /> Active
            </label>
            <button type="submit" class="btn btn-primary" style="width:100%;">+ Add Menu Item</button>
          </form>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2 style="font-size:1rem;">Menu Structure (Drag &amp; Drop Order)</h2>
        <span id="reorder-status" class="badge badge-muted">Auto-saves order</span>
      </div>
      <div class="card-body">
        @if($menu->rootItems->isEmpty())
          <div class="empty-state">
            <h3>No Menu Items</h3>
            <p>Add your first item using the form on the left.</p>
          </div>
        @else
          <div id="menu-root-list">
            @foreach($menu->rootItems as $item)
              <div class="menu-item-row" data-id="{{ $item->id }}">
                <div class="menu-item-head">
                  <div>
                    <span class="drag-handle" title="Drag to reorder">⋮⋮</span>
                    <strong>{{ $item->label }}</strong>
                    <code style="font-size:0.78rem; color:var(--text-muted); margin-left:0.4rem;">{{ $item->url }}</code>
                    @if(!$item->is_active)
                      <span class="badge badge-muted">Inactive</span>
                    @endif
                  </div>
                  <div class="actions-row">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('.menu-item-row').querySelector('.inline-edit-form').hidden = !this.closest('.menu-item-row').querySelector('.inline-edit-form').hidden;">Edit</button>
                    <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $item]) }}" onsubmit="return confirm('Delete {{ $item->label }}?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </div>
                </div>

                <form method="POST" action="{{ route('admin.menus.items.update', [$menu, $item]) }}" class="inline-edit-form" hidden style="margin-top:0.85rem; padding-top:0.85rem; border-top:1px solid var(--border);">
                  @csrf @method('PUT')
                  <div class="form-grid">
                    <div class="form-group"><label class="form-label">Label</label><input class="form-control" name="label" value="{{ $item->label }}" required /></div>
                    <div class="form-group"><label class="form-label">URL</label><input class="form-control" name="url" value="{{ $item->url }}" required /></div>
                    <div class="form-group">
                      <label class="form-label">Target</label>
                      <select class="form-control" name="target">
                        <option value="_self" {{ $item->target === '_self' ? 'selected' : '' }}>_self</option>
                        <option value="_blank" {{ $item->target === '_blank' ? 'selected' : '' }}>_blank</option>
                      </select>
                    </div>
                    <div class="form-group" style="justify-content:center;">
                      <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.86rem;">
                        <input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} /> Active
                      </label>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary btn-sm">Save Item</button>
                </form>

                @if($item->children->isNotEmpty())
                  <div class="menu-children" data-parent-id="{{ $item->id }}">
                    @foreach($item->children as $child)
                      <div class="menu-item-row" data-id="{{ $child->id }}">
                        <div class="menu-item-head">
                          <div>
                            <span class="drag-handle">⋮⋮</span>
                            <strong>{{ $child->label }}</strong>
                            <code style="font-size:0.78rem; color:var(--text-muted); margin-left:0.4rem;">{{ $child->url }}</code>
                            @if(!$child->is_active)
                              <span class="badge badge-muted">Inactive</span>
                            @endif
                          </div>
                          <div class="actions-row">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('.menu-item-row').querySelector('.inline-edit-form').hidden = !this.closest('.menu-item-row').querySelector('.inline-edit-form').hidden;">Edit</button>
                            <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $child]) }}" onsubmit="return confirm('Delete {{ $child->label }}?');">
                              @csrf @method('DELETE')
                              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                          </div>
                        </div>

                        <form method="POST" action="{{ route('admin.menus.items.update', [$menu, $child]) }}" class="inline-edit-form" hidden style="margin-top:0.85rem; padding-top:0.85rem; border-top:1px solid var(--border);">
                          @csrf @method('PUT')
                          <div class="form-grid">
                            <div class="form-group"><label class="form-label">Label</label><input class="form-control" name="label" value="{{ $child->label }}" required /></div>
                            <div class="form-group"><label class="form-label">URL</label><input class="form-control" name="url" value="{{ $child->url }}" required /></div>
                            <div class="form-group">
                              <label class="form-label">Parent</label>
                              <select class="form-control" name="parent_id">
                                <option value="">None (Top Level)</option>
                                @foreach($menu->rootItems as $rootOpt)
                                  <option value="{{ $rootOpt->id }}" {{ $child->parent_id === $rootOpt->id ? 'selected' : '' }}>{{ $rootOpt->label }}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="form-group">
                              <label class="form-label">Target</label>
                              <select class="form-control" name="target">
                                <option value="_self" {{ $child->target === '_self' ? 'selected' : '' }}>_self</option>
                                <option value="_blank" {{ $child->target === '_blank' ? 'selected' : '' }}>_blank</option>
                              </select>
                            </div>
                            <div class="form-group">
                              <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.86rem;">
                                <input type="checkbox" name="is_active" value="1" {{ $child->is_active ? 'checked' : '' }} /> Active
                              </label>
                            </div>
                          </div>
                          <button type="submit" class="btn btn-primary btn-sm">Save Sub-Item</button>
                        </form>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
  <script>
    const picker = document.getElementById('raw-page-picker');
    picker?.addEventListener('change', () => {
      const opt = picker.selectedOptions[0];
      if (!opt || !opt.value) return;
      document.getElementById('item-url').value = opt.value;
      const labelEl = document.getElementById('item-label');
      if (labelEl && !labelEl.value) labelEl.value = opt.dataset.title || '';
    });

    const saveOrder = () => {
      const payload = [];
      document.querySelectorAll('#menu-root-list > .menu-item-row').forEach((row, idx) => {
        const parentId = Number(row.dataset.id);
        payload.push({ id: parentId, parent_id: null, sort_order: idx });
        row.querySelectorAll('.menu-children > .menu-item-row').forEach((child, cIdx) => {
          payload.push({ id: Number(child.dataset.id), parent_id: parentId, sort_order: cIdx });
        });
      });

      const status = document.getElementById('reorder-status');
      if (status) status.textContent = 'Saving...';

      fetch('{{ route('admin.menus.items.reorder', $menu) }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ items: payload })
      }).then(() => {
        if (status) status.textContent = 'Order saved ✓';
      });
    };

    const rootList = document.getElementById('menu-root-list');
    if (rootList && window.Sortable) {
      new Sortable(rootList, { handle: '.drag-handle', animation: 150, onEnd: saveOrder });
      document.querySelectorAll('.menu-children').forEach((el) => {
        new Sortable(el, { handle: '.drag-handle', animation: 150, onEnd: saveOrder });
      });
    }
  </script>
@endpush
