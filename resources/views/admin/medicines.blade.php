@extends('admin.layout')

@section('title', 'Medicines & CSV Upload')

@section('content')
  <div class="page-head">
    <div>
      <h1>Medicines &amp; CSV Upload</h1>
      <p>Upload your weekly CSV from Marg / Busy / Excel, or add and edit individual medicines below.</p>
    </div>
    <div class="actions-row">
      <a class="btn btn-secondary" href="{{ route('stock.export') }}">Download current CSV</a>
    </div>
  </div>

  <!-- Bulk CSV Upload -->
  <div class="card">
    <h2>Bulk upload weekly stock (CSV)</h2>
    <p style="margin:0 0 14px;color:var(--ink-muted);font-size:0.9rem;">
      Upload a <code>.csv</code> file with headers: <strong>Brand Name, Generic / Salt Name, Manufacturer, Dosage Form / Pack Size, MRP (INR), Availability Status, Category</strong>. Updating automatically sets the website's "Last Updated" date to today.
    </p>
    <form method="POST" action="{{ route('admin.medicines.import') }}" enctype="multipart/form-data">
      @csrf
      <div class="grid-3" style="align-items:end;">
        <div class="field">
          <label for="csv_file">Select CSV file</label>
          <input id="csv_file" name="csv_file" type="file" accept=".csv,.txt" required>
        </div>
        <div class="field">
          <label for="mode">Import mode</label>
          <select id="mode" name="mode">
            <option value="append">Add new / update matching items</option>
            <option value="replace">Replace entire stock list with this CSV</option>
          </select>
        </div>
        <div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Upload &amp; publish stock</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Add single medicine -->
  <div class="card">
    <h2>Add a single medicine</h2>
    <form method="POST" action="{{ route('admin.medicines.store') }}">
      @csrf
      <div class="grid-3">
        <div class="field">
          <label for="brand">Brand name *</label>
          <input id="brand" name="brand" type="text" placeholder="e.g. Dolo 650" required>
        </div>
        <div class="field">
          <label for="generic">Generic / salt name *</label>
          <input id="generic" name="generic" type="text" placeholder="e.g. Paracetamol 650 mg" required>
        </div>
        <div class="field">
          <label for="manufacturer">Manufacturer</label>
          <input id="manufacturer" name="manufacturer" type="text" placeholder="e.g. Micro Labs Ltd">
        </div>
        <div class="field">
          <label for="pack">Dosage form / pack size</label>
          <input id="pack" name="pack" type="text" placeholder="e.g. 15 tablets strip">
        </div>
        <div class="field">
          <label for="mrp">MRP (₹) *</label>
          <input id="mrp" name="mrp" type="number" step="0.01" min="0" placeholder="33.60" required>
        </div>
        <div class="field">
          <label for="category">Category</label>
          <input id="category" name="category" type="text" placeholder="e.g. Fever & pain" list="catList">
          <datalist id="catList">
            @foreach($categories as $cat)
              <option value="{{ $cat }}">
            @endforeach
          </datalist>
        </div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
        <label class="checkbox-inline">
          <input type="checkbox" name="available" value="1" checked>
          In stock
        </label>
        <button type="submit" class="btn btn-primary">Add medicine</button>
      </div>
    </form>
  </div>

  <!-- Search + list -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
      <h2 style="margin:0;">Current stock list ({{ $medicines->count() }})</h2>
      <form method="GET" action="{{ route('admin.medicines') }}" class="actions-row" style="margin:0;">
        <input name="q" type="search" value="{{ $search }}" placeholder="Search medicine..." style="padding:8px 11px;border:1px solid var(--line-hair);border-radius:6px;font:inherit;font-size:0.88rem;">
        <select name="stock" style="padding:8px 11px;border:1px solid var(--line-hair);border-radius:6px;font:inherit;font-size:0.88rem;">
          <option value="all" {{ $stockFilter === 'all' ? 'selected' : '' }}>All</option>
          <option value="in" {{ $stockFilter === 'in' ? 'selected' : '' }}>In Stock</option>
          <option value="out" {{ $stockFilter === 'out' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      </form>
    </div>

    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>S. No.</th>
            <th>Brand &amp; generic</th>
            <th>Manufacturer</th>
            <th>Pack</th>
            <th>MRP (₹)</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($medicines as $i => $med)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>
                <strong>{{ $med->brand }}</strong><br>
                <span style="color:var(--ink-muted);font-size:0.82rem;">{{ $med->generic }}</span>
              </td>
              <td>{{ $med->manufacturer }}</td>
              <td>{{ $med->pack }}</td>
              <td style="font-variant-numeric:tabular-nums;">{{ number_format($med->mrp, 2) }}</td>
              <td>{{ $med->category }}</td>
              <td>
                <form method="POST" action="{{ route('admin.medicines.toggle', $med) }}" style="margin:0;">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="pill {{ $med->available ? 'pill-in' : 'pill-out' }}" style="border:0;cursor:pointer;" title="Click to toggle stock status">
                    {{ $med->available ? 'In Stock' : 'Out of Stock' }}
                  </button>
                </form>
              </td>
              <td>
                <div class="actions-row">
                  <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEdit('edit-{{ $med->id }}')">Edit</button>
                  <form method="POST" action="{{ route('admin.medicines.destroy', $med) }}" style="margin:0;" onsubmit="return confirm('Delete {{ addslashes($med->brand) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
            <tr id="edit-{{ $med->id }}" hidden style="background:#FAFCFB;">
              <td colspan="8">
                <form method="POST" action="{{ route('admin.medicines.update', $med) }}">
                  @csrf
                  @method('PUT')
                  <div class="grid-3">
                    <div class="field">
                      <label>Brand</label>
                      <input name="brand" value="{{ $med->brand }}" required>
                    </div>
                    <div class="field">
                      <label>Generic / salt</label>
                      <input name="generic" value="{{ $med->generic }}" required>
                    </div>
                    <div class="field">
                      <label>Manufacturer</label>
                      <input name="manufacturer" value="{{ $med->manufacturer }}">
                    </div>
                    <div class="field">
                      <label>Pack size</label>
                      <input name="pack" value="{{ $med->pack }}">
                    </div>
                    <div class="field">
                      <label>MRP (₹)</label>
                      <input name="mrp" type="number" step="0.01" min="0" value="{{ $med->mrp }}" required>
                    </div>
                    <div class="field">
                      <label>Category</label>
                      <input name="category" value="{{ $med->category }}">
                    </div>
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;flex-wrap:wrap;gap:10px;">
                    <label class="checkbox-inline">
                      <input type="checkbox" name="available" value="1" {{ $med->available ? 'checked' : '' }}>
                      In stock
                    </label>
                    <div class="actions-row">
                      <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEdit('edit-{{ $med->id }}')">Cancel</button>
                      <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                    </div>
                  </div>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;color:var(--ink-muted);padding:28px;">No medicines found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function toggleEdit(id) {
      var row = document.getElementById(id);
      if (row) row.hidden = !row.hidden;
    }
  </script>
@endsection
