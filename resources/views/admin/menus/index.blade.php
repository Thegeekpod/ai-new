@extends('admin.layouts.app')

@section('title', 'Menu Management')
@section('breadcrumb', 'Menu Management')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Menu Management</h1>
      <p class="text-secondary small mb-0">Database-driven Header and Footer navigation menus.</p>
    </div>
  </div>

  <div class="card border shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white py-3">
      <h2 class="h6 fw-bold mb-0">Create New Menu</h2>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.menus.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-12 col-md-4">
          <label class="form-label fw-semibold small" for="menu-name">Menu Name *</label>
          <input class="form-control" type="text" id="menu-name" name="name" placeholder="e.g. Primary Header" required />
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label fw-semibold small" for="menu-location">Location *</label>
          <select class="form-select" id="menu-location" name="location">
            <option value="header">Header</option>
            <option value="footer">Footer</option>
          </select>
        </div>
        <div class="col-12 col-md-4 d-flex flex-wrap align-items-center gap-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="menu-active" checked />
            <label class="form-check-label small" for="menu-active">Active</label>
          </div>
          <button type="submit" class="btn btn-cms-primary">+ Create Menu</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h2 class="h6 fw-bold mb-0">Configured Menus</h2>
      <span class="badge text-bg-light border text-secondary">{{ $menus->count() }} menu(s)</span>
    </div>
    @if($menus->isEmpty())
      <div class="card-body text-center py-5">
        <h3 class="h5 fw-bold mb-1">No Menus Yet</h3>
        <p class="text-secondary small mb-0">Create a Header or Footer menu above to manage frontend navigation dynamically.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Menu Name</th>
              <th>Location</th>
              <th>Total Items</th>
              <th>Status</th>
              <th>Updated Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($menus as $menu)
              <tr>
                <td class="fw-semibold">{{ $menu->name }}</td>
                <td><span class="badge rounded-pill text-bg-light border text-primary">{{ ucfirst($menu->location) }}</span></td>
                <td>{{ $menu->items_count }}</td>
                <td>
                  @if($menu->is_active)
                    <span class="badge rounded-pill text-bg-success">Active</span>
                  @else
                    <span class="badge rounded-pill text-bg-secondary">Inactive</span>
                  @endif
                </td>
                <td class="text-nowrap">{{ $menu->updated_at->format('M d, Y H:i') }}</td>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-outline-secondary btn-sm">Edit Items</a>
                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Delete menu {{ $menu->name }} and all its items?');">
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
    @endif
  </div>
@endsection
