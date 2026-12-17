@extends('admin.layouts.app')

@section('title', 'Edit Menu: '.$menu->name)
@section('breadcrumb', 'Menu Management / '.$menu->name)

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">{{ $menu->name }}</h1>
      <p class="text-secondary small mb-0">Location: <strong>{{ ucfirst($menu->location) }}</strong> · Drag items to reorder and configure parent-child dropdowns.</p>
    </div>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary btn-sm">← All Menus</a>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-12 col-lg-4">
      <div class="card border shadow-sm rounded-3 mb-3">
        <div class="card-header bg-white py-3"><h2 class="h6 fw-bold mb-0">Menu Settings</h2></div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.menus.update', $menu) }}">
            @csrf @method('PUT')
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="m-name">Menu Name</label>
              <input class="form-control" type="text" id="m-name" name="name" value="{{ $menu->name }}" required />
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="m-loc">Location</label>
              <select class="form-select" id="m-loc" name="location">
                <option value="header" {{ $menu->location === 'header' ? 'selected' : '' }}>Header</option>
                <option value="footer" {{ $menu->location === 'footer' ? 'selected' : '' }}>Footer</option>
              </select>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="m-active" {{ $menu->is_active ? 'checked' : '' }} />
              <label class="form-check-label small" for="m-active">Active Menu</label>
            </div>
            <button type="submit" class="btn btn-outline-secondary btn-sm">Save Menu Settings</button>
          </form>
        </div>
      </div>

      <div class="card border shadow-sm rounded-3">
        <div class="card-header bg-white py-3"><h2 class="h6 fw-bold mb-0">Add Menu Item</h2></div>
        <div class="card-body">
          @if(!empty($rawPages))
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="raw-page-picker">Quick Fill from Raw Page</label>
              <select class="form-select" id="raw-page-picker">
                <option value="">-- Select Raw Page --</option>
                @foreach($rawPages as $rp)
                  <option value="{{ $rp['url'] }}" data-title="{{ $rp['title'] }}">{{ $rp['title'] }} ({{ $rp['url'] }})</option>
                @endforeach
              </select>
            </div>
          @endif

          <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="item-label">Menu Label *</label>
              <input class="form-control" type="text" id="item-label" name="label" placeholder="e.g. About Us" required />
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="item-url">Menu URL *</label>
              <input class="form-control" type="text" id="item-url" name="url" placeholder="/about-us or https://..." required />
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="item-parent">Parent Menu Item</label>
              <select class="form-select" id="item-parent" name="parent_id">
                <option value="">None (Top Level)</option>
                @foreach($menu->rootItems as $root)
                  <option value="{{ $root->id }}">{{ $root->label }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold small" for="item-target">Target</label>
              <select class="form-select" id="item-target" name="target">
                <option value="_self">Same Tab (_self)</option>
                <option value="_blank">New Tab (_blank)</option>
              </select>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="item-active" checked />
              <label class="form-check-label small" for="item-active">Active</label>
            </div>
            <button type="submit" class="btn btn-cms-primary w-100">+ Add Menu Item</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-8">
      <div class="card border shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h2 class="h6 fw-bold mb-0">Menu Structure (Drag &amp; Drop Order)</h2>
          <span id="reorder-status" class="badge text-bg-light border text-secondary">Auto-saves order</span>
        </div>
        <div class="card-body">
          @if($menu->rootItems->isEmpty())
            <div class="text-center py-5">
              <h3 class="h5 fw-bold mb-1">No Menu Items</h3>
              <p class="text-secondary small mb-0">Add your first item using the form on the left.</p>
            </div>
          @else
            <div id="menu-root-list">
              @foreach($menu->rootItems as $item)
                <div class="cms-menu-item-row p-3 mb-2" data-id="{{ $item->id }}">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                      <span class="cms-drag-handle" title="Drag to reorder">⋮⋮</span>
                      <strong>{{ $item->label }}</strong>
                      <code class="small text-muted">{{ $item->url }}</code>
                      @if(!$item->is_active)
                        <span class="badge text-bg-secondary">Inactive</span>
                      @endif
                    </div>
                    <div class="d-flex gap-1">
                      <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit-item-{{ $item->id }}">Edit</button>
                      <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $item]) }}" onsubmit="return confirm('Delete {{ $item->label }}?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                      </form>
                    </div>
                  </div>

                  <div class="collapse mt-3 pt-3 border-top" id="edit-item-{{ $item->id }}">
                    <form method="POST" action="{{ route('admin.menus.items.update', [$menu, $item]) }}" class="row g-2 align-items-end">
                      @csrf @method('PUT')
                      <div class="col-12 col-sm-6"><label class="form-label small fw-semibold">Label</label><input class="form-control form-control-sm" name="label" value="{{ $item->label }}" required /></div>
                      <div class="col-12 col-sm-6"><label class="form-label small fw-semibold">URL</label><input class="form-control form-control-sm" name="url" value="{{ $item->url }}" required /></div>
                      <div class="col-6 col-sm-4">
                        <label class="form-label small fw-semibold">Target</label>
                        <select class="form-select form-select-sm" name="target">
                          <option value="_self" {{ $item->target === '_self' ? 'selected' : '' }}>_self</option>
                          <option value="_blank" {{ $item->target === '_blank' ? 'selected' : '' }}>_blank</option>
                        </select>
                      </div>
                      <div class="col-6 col-sm-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act-{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }} />
                          <label class="form-check-label small" for="act-{{ $item->id }}">Active</label>
                        </div>
                      </div>
                      <div class="col-12 col-sm-4 text-sm-end">
                        <button type="submit" class="btn btn-cms-primary btn-sm">Save Item</button>
                      </div>
                    </form>
                  </div>

                  @if($item->children->isNotEmpty())
                    <div class="cms-menu-children ms-3 ms-md-4 mt-3 ps-3" data-parent-id="{{ $item->id }}">
                      @foreach($item->children as $child)
                        <div class="cms-menu-item-row p-2 px-3 mb-2" data-id="{{ $child->id }}">
                          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                              <span class="cms-drag-handle">⋮⋮</span>
                              <strong>{{ $child->label }}</strong>
                              <code class="small text-muted">{{ $child->url }}</code>
                              @if(!$child->is_active)
                                <span class="badge text-bg-secondary">Inactive</span>
                              @endif
                            </div>
                            <div class="d-flex gap-1">
                              <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit-item-{{ $child->id }}">Edit</button>
                              <form method="POST" action="{{ route('admin.menus.items.destroy', [$menu, $child]) }}" onsubmit="return confirm('Delete {{ $child->label }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                              </form>
                            </div>
                          </div>

                          <div class="collapse mt-3 pt-3 border-top" id="edit-item-{{ $child->id }}">
                            <form method="POST" action="{{ route('admin.menus.items.update', [$menu, $child]) }}" class="row g-2 align-items-end">
                              @csrf @method('PUT')
                              <div class="col-12 col-sm-6"><label class="form-label small fw-semibold">Label</label><input class="form-control form-control-sm" name="label" value="{{ $child->label }}" required /></div>
                              <div class="col-12 col-sm-6"><label class="form-label small fw-semibold">URL</label><input class="form-control form-control-sm" name="url" value="{{ $child->url }}" required /></div>
                              <div class="col-12 col-sm-4">
                                <label class="form-label small fw-semibold">Parent</label>
                                <select class="form-select form-select-sm" name="parent_id">
                                  <option value="">None (Top Level)</option>
                                  @foreach($menu->rootItems as $rootOpt)
                                    <option value="{{ $rootOpt->id }}" {{ $child->parent_id === $rootOpt->id ? 'selected' : '' }}>{{ $rootOpt->label }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="col-6 col-sm-4">
                                <label class="form-label small fw-semibold">Target</label>
                                <select class="form-select form-select-sm" name="target">
                                  <option value="_self" {{ $child->target === '_self' ? 'selected' : '' }}>_self</option>
                                  <option value="_blank" {{ $child->target === '_blank' ? 'selected' : '' }}>_blank</option>
                                </select>
                              </div>
                              <div class="col-6 col-sm-4">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act-{{ $child->id }}" {{ $child->is_active ? 'checked' : '' }} />
                                  <label class="form-check-label small" for="act-{{ $child->id }}">Active</label>
                                </div>
                              </div>
                              <div class="col-12 text-end">
                                <button type="submit" class="btn btn-cms-primary btn-sm">Save Sub-Item</button>
                              </div>
                            </form>
                          </div>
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
      document.querySelectorAll('#menu-root-list > .cms-menu-item-row').forEach((row, idx) => {
        const parentId = Number(row.dataset.id);
        payload.push({ id: parentId, parent_id: null, sort_order: idx });
        row.querySelectorAll('.cms-menu-children > .cms-menu-item-row').forEach((child, cIdx) => {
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
      new Sortable(rootList, { handle: '.cms-drag-handle', animation: 150, onEnd: saveOrder });
      document.querySelectorAll('.cms-menu-children').forEach((el) => {
        new Sortable(el, { handle: '.cms-drag-handle', animation: 150, onEnd: saveOrder });
      });
    }
  </script>
@endpush
