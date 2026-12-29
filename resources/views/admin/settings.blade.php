@extends('admin.layout')

@section('title', 'Store & License Settings')

@section('content')
  @php
    $lic = $store['licences'] ?? [];
    $f20 = $lic[0] ?? ['number' => '', 'valid_till' => ''];
    $f21 = $lic[1] ?? ['number' => '', 'valid_till' => ''];
    $h1  = $lic[2] ?? ['number' => '', 'valid_till' => ''];
  @endphp

  <div class="page-head">
    <div>
      <h1>Store &amp; License Settings</h1>
      <p>Update Form 20 / Form 21 licence details, registered pharmacist photo, contact info, and admin password.</p>
    </div>
  </div>

  <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf

    <div class="card">
      <h2>Store details &amp; premises</h2>
      <div class="grid-2">
        <div class="field">
          <label for="name">Store / firm name (as per Drug License)</label>
          <input id="name" name="name" value="{{ old('name', $store['name']) }}" required>
        </div>
        <div class="field">
          <label for="tagline">Tagline</label>
          <input id="tagline" name="tagline" value="{{ old('tagline', $store['tagline']) }}" required>
        </div>
        <div class="field">
          <label for="holder">Proprietor / Partner Name(s)</label>
          <input id="holder" name="holder" value="{{ old('holder', $store['holder']) }}" required>
        </div>
        <div class="field">
          <label for="gstin">GSTIN (optional)</label>
          <input id="gstin" name="gstin" value="{{ old('gstin', $store['gstin']) }}">
        </div>
        <div class="field" style="grid-column:1 / -1;">
          <label for="address">Licensed premises address</label>
          <textarea id="address" name="address" required>{{ old('address', $store['address']) }}</textarea>
        </div>
        <div class="field">
          <label for="phone">Contact number</label>
          <input id="phone" name="phone" value="{{ old('phone', $store['phone']) }}" required>
        </div>
        <div class="field">
          <label for="whatsapp">WhatsApp number (digits with country code)</label>
          <input id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $store['whatsapp']) }}">
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" value="{{ old('email', $store['email']) }}" required>
        </div>
        <div class="field">
          <label for="hours">Opening hours</label>
          <input id="hours" name="hours" value="{{ old('hours', $store['hours']) }}" required>
        </div>
        <div class="field">
          <label for="website">Live website URL (used for QR code)</label>
          <input id="website" name="website" type="url" value="{{ old('website', $store['website']) }}" required>
        </div>
        <div class="field">
          <label for="delivery_note">Pickup / delivery note</label>
          <input id="delivery_note" name="delivery_note" value="{{ old('delivery_note', $store['delivery_note']) }}">
        </div>
      </div>
    </div>

    <div class="card">
      <h2>Drug licence numbers</h2>
      <div class="grid-2">
        <div class="field">
          <label for="licence_form20_no">Form 20 licence number</label>
          <input id="licence_form20_no" name="licence_form20_no" value="{{ old('licence_form20_no', $f20['number']) }}" required>
        </div>
        <div class="field">
          <label for="licence_form20_valid">Form 20 valid up to (DD/MM/YYYY)</label>
          <input id="licence_form20_valid" name="licence_form20_valid" value="{{ old('licence_form20_valid', $f20['valid_till']) }}">
        </div>
        <div class="field">
          <label for="licence_form21_no">Form 21 licence number</label>
          <input id="licence_form21_no" name="licence_form21_no" value="{{ old('licence_form21_no', $f21['number']) }}" required>
        </div>
        <div class="field">
          <label for="licence_form21_valid">Form 21 valid up to (DD/MM/YYYY)</label>
          <input id="licence_form21_valid" name="licence_form21_valid" value="{{ old('licence_form21_valid', $f21['valid_till']) }}">
        </div>
        <div class="field">
          <label for="licence_h1_no">Schedule H1 / Narcotics licence (optional)</label>
          <input id="licence_h1_no" name="licence_h1_no" value="{{ old('licence_h1_no', $h1['number']) }}">
        </div>
        <div class="field">
          <label for="licence_h1_valid">Schedule H1 valid up to (DD/MM/YYYY)</label>
          <input id="licence_h1_valid" name="licence_h1_valid" value="{{ old('licence_h1_valid', $h1['valid_till']) }}">
        </div>
      </div>
    </div>

    <div class="card">
      <h2>Registered pharmacist &amp; photo</h2>
      <div class="grid-2" style="align-items:start;">
        <div>
          <div class="field" style="margin-bottom:14px;">
            <label for="pharmacist">Pharmacist full name</label>
            <input id="pharmacist" name="pharmacist" value="{{ old('pharmacist', $store['pharmacist']) }}" required>
          </div>
          <div class="field" style="margin-bottom:14px;">
            <label for="qualification">Qualification / council label</label>
            <input id="qualification" name="qualification" value="{{ old('qualification', $store['qualification']) }}" required>
          </div>
          <div class="field" style="margin-bottom:14px;">
            <label for="registration">UPSPC Registration Number</label>
            <input id="registration" name="registration" value="{{ old('registration', $store['registration']) }}" required>
          </div>
          <div class="field" style="margin-bottom:14px;">
            <label for="registration_valid_till">Registration valid up to (DD/MM/YYYY)</label>
            <input id="registration_valid_till" name="registration_valid_till" value="{{ old('registration_valid_till', $store['registration_valid_till']) }}">
          </div>
          <div class="field">
            <label for="pharmacist_note">Short pharmacist bio / note</label>
            <textarea id="pharmacist_note" name="pharmacist_note">{{ old('pharmacist_note', $store['pharmacist_note']) }}</textarea>
          </div>
        </div>

        <div class="field">
          <label>Current pharmacist photo</label>
          <img src="{{ asset($store['photo']) }}" alt="Current pharmacist photo" style="width:160px;aspect-ratio:4/5;object-fit:cover;border-radius:8px;border:1px solid var(--line-hair);margin-bottom:12px;">
          <label for="pharmacist_photo">Upload new photo (JPG/PNG/WebP, max 4 MB)</label>
          <input id="pharmacist_photo" name="pharmacist_photo" type="file" accept="image/jpeg,image/png,image/webp">
        </div>
      </div>
    </div>

    <div class="card">
      <h2>Weekly schedule &amp; display options</h2>
      <div class="grid-2">
        <div class="field">
          <label for="updated_on">Stock "Last Updated" date (DD/MM/YYYY)</label>
          <input id="updated_on" name="updated_on" value="{{ old('updated_on', $store['updated_on']) }}" required>
        </div>
        <div class="field">
          <label for="update_schedule">Weekly schedule label</label>
          <input id="update_schedule" name="update_schedule" value="{{ old('update_schedule', $store['update_schedule']) }}" required>
        </div>
        <div class="field" style="grid-column:1 / -1;">
          <label for="counter_qr_notice">Counter A4 QR notice text</label>
          <input id="counter_qr_notice" name="counter_qr_notice" value="{{ old('counter_qr_notice', $store['counter_qr_notice']) }}" required>
        </div>
      </div>
      <div style="display:flex;gap:24px;flex-wrap:wrap;margin-top:16px;">
        <label class="checkbox-inline">
          <input type="checkbox" name="proposal_watermark" value="1" {{ !empty($store['proposal_watermark']) ? 'checked' : '' }}>
          Show "Dummy website for proposal only" watermark
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="hospital" value="1" {{ !empty($store['hospital']) ? 'checked' : '' }}>
          Hospital pharmacy mode (adds PTR &amp; PTC columns)
        </label>
      </div>
    </div>

    <div class="card">
      <h2>Change admin password (optional)</h2>
      <div class="grid-2">
        <div class="field">
          <label for="new_password">New password (min 8 characters)</label>
          <input id="new_password" name="new_password" type="password" autocomplete="new-password">
        </div>
        <div class="field">
          <label for="new_password_confirmation">Confirm new password</label>
          <input id="new_password_confirmation" name="new_password_confirmation" type="password" autocomplete="new-password">
        </div>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;">
      <button type="submit" class="btn btn-primary">Save all settings</button>
    </div>
  </form>
@endsection
