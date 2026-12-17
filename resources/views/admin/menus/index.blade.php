@extends('admin.layouts.app')

@section('title', 'Menu Management')
@section('breadcrumb', 'Menu Management')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">Menu Management</h1>
      <p class="page-subtitle">Database-driven Header and Footer navigation menus.</p>
    </div>
  </div>

  <div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header">
      <h2 style="font-size:1.05rem;">Create New Menu</h2>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.menus.store') }}" class="form-grid" style="align-items:end;">
        @csrf
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="menu-name">Menu Name *</label>
          <input class="form-control" type="text" id="menu-name" name="name" placeholder="e.g. Primary Header" required />
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="menu-location">Location *</label>
          <select class="form-control" id="menu-location" name="location">
            <option value="header">Header</option>
            <option value="footer">Footer</option>
          </select>
        </div>
        <div style="display:flex; align-items:center; gap:1rem;">
          <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.88rem;">
            <input type="checkbox" name="is_active" value="1" checked /> Active
          </label>
          <button type="submit" class="btn btn-primary">+ Create Menu</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 style="font-size:1.05rem;">Configured Menus</h2>
      <span class="badge badge-muted">{{ $menus->count() }} menu(s)</span>
    </div>
    @if($menus->isEmpty())
      <div class="empty-state">
        <h3>No Menus Yet</h3>
        <p>Create a Header or Footer menu above to manage frontend navigation dynamically.</p>
      </div>
    @else
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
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
                <td><strong>{{ $menu->name }}</strong></td>
                <td><span class="badge badge-violet">{{ ucfirst($menu->location) }}</span></td>
                <td>{{ $menu->items_count }}</td>
                <td>
                  @if($menu->is_active)
                    <span class="badge badge-success">Active</span>
                  @else
                    <span class="badge badge-muted">Inactive</span>
                  @endif
                </td>
                <td>{{ $menu->updated_at->format('M d, Y H:i') }}</td>
                <td>
                  <div class="actions-row">
                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-secondary btn-sm">Edit Items</a>
                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Delete menu {{ $menu->name }} and all its items?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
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
