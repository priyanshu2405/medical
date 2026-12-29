@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
  <div class="page-head">
    <div>
      <h1>Dashboard</h1>
      <p>Quick overview of your live pharmacy website and weekly stock list.</p>
    </div>
    <div class="actions-row">
      <a class="btn btn-primary" href="{{ route('admin.medicines') }}">Upload CSV / Manage Stock</a>
      <a class="btn btn-secondary" href="{{ route('admin.settings') }}">Edit Licences &amp; Photo</a>
    </div>
  </div>

  <div class="stats">
    <div class="stat">
      <strong>{{ $total }}</strong>
      <span>Total medicines listed</span>
    </div>
    <div class="stat">
      <strong>{{ $inStock }}</strong>
      <span>In stock</span>
    </div>
    <div class="stat">
      <strong>{{ $outStock }}</strong>
      <span>Out of stock</span>
    </div>
    <div class="stat">
      <strong style="font-size:1.3rem;padding-top:6px;">{{ $store['updated_on'] ?? '-' }}</strong>
      <span>Last updated ({{ $store['update_schedule'] ?? 'Weekly' }})</span>
    </div>
  </div>

  <div class="grid-2">
    <div class="card">
      <h2>Store compliance summary</h2>
      <table style="font-size:0.89rem;">
        <tr>
          <th style="width:42%;background:transparent;border-bottom:1px solid #E5ECE9;">Firm name</th>
          <td>{{ $store['name'] }}</td>
        </tr>
        <tr>
          <th style="background:transparent;border-bottom:1px solid #E5ECE9;">Proprietor / Partner</th>
          <td>{{ $store['holder'] }}</td>
        </tr>
        <tr>
          <th style="background:transparent;border-bottom:1px solid #E5ECE9;">Pharmacist (UPSPC)</th>
          <td>{{ $store['pharmacist'] }} ({{ $store['registration'] }})</td>
        </tr>
        <tr>
          <th style="background:transparent;border-bottom:0;">Proposal watermark</th>
          <td>
            @if(!empty($store['proposal_watermark']))
              <span class="pill pill-out">Enabled</span>
            @else
              <span class="pill pill-in">Disabled (Live)</span>
            @endif
          </td>
        </tr>
      </table>
      <div style="margin-top:16px;">
        <a class="btn btn-secondary btn-sm" href="{{ route('admin.settings') }}">Update store &amp; licence details</a>
      </div>
    </div>

    <div class="card">
      <h2>Recently updated medicines</h2>
      @if($recent->isEmpty())
        <p style="color:var(--ink-muted);margin:0;">No medicines added yet. Go to Medicines &amp; CSV to upload your stock list.</p>
      @else
        <table>
          <thead>
            <tr>
              <th>Brand</th>
              <th>MRP</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recent as $med)
              <tr>
                <td>
                  <strong>{{ $med->brand }}</strong><br>
                  <span style="color:var(--ink-muted);font-size:0.82rem;">{{ $med->generic }}</span>
                </td>
                <td style="font-variant-numeric:tabular-nums;">₹{{ number_format($med->mrp, 2) }}</td>
                <td>
                  <span class="pill {{ $med->available ? 'pill-in' : 'pill-out' }}">
                    {{ $med->available ? 'In Stock' : 'Out of Stock' }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
@endsection
