@extends('layouts.admin')
@section('title', 'Settings')
@section('page', 'settings')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Company & Thermal Receipt Settings</h4>
            <button form="settingsForm" class="btn btn-primary">Save Settings</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Business & Receipt Configuration</h4></div>
            <div class="card-body">
                <form id="settingsForm" method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3"><label class="form-label">Company / Brand Name (Printed on Receipt)</label><input id="sCompany" name="company_name" class="form-control" value="{{ old('company_name', $settings['company_name']) }}" required /></div>
                    <div class="mb-3"><label class="form-label">Tagline / Subtitle</label><input id="sTagline" name="tagline" class="form-control" value="{{ old('tagline', $settings['tagline']) }}" /></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">GSTIN</label><input id="sGstin" name="gstin" class="form-control" value="{{ old('gstin', $settings['gstin']) }}" /></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Support Phone</label><input id="sPhone" name="phone" class="form-control" value="{{ old('phone', $settings['phone']) }}" /></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Office / Depot Address</label><input id="sAddress" name="address" class="form-control" value="{{ old('address', $settings['address']) }}" /></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Receipt Number Prefix</label><input id="sPrefix" name="receipt_prefix" class="form-control" value="{{ old('receipt_prefix', $settings['receipt_prefix']) }}" /></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Default Thermal Paper Size</label>
                            <select id="sPaper" name="paper_width" class="form-select">
                                <option value="58mm" @selected(($settings['paper_width'] ?? '') === '58mm')>58 mm (Standard Portable)</option>
                                <option value="80mm" @selected(($settings['paper_width'] ?? '') === '80mm')>80 mm (Wide Thermal)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3"><label class="form-label">Receipt Footer Message</label><input id="sFooter" name="footer_note" class="form-control" value="{{ old('footer_note', $settings['footer_note']) }}" /></div>
                    <button type="submit" class="btn btn-primary">Save & Sync to Mobile Printers</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Live Thermal Receipt Preview</h4>
                <span class="badge bg-primary-subtle text-primary" id="previewWidthBadge">{{ $settings['paper_width'] }}</span>
            </div>
            <div class="card-body"><div id="liveReceiptPreview" class="receipt-preview mx-auto" style="max-width:280px;"></div></div>
        </div>
    </div>
</div>
@endsection
@push('page-scripts')
<script>
  const fields = {
    companyName: document.getElementById('sCompany'),
    tagline: document.getElementById('sTagline'),
    gstin: document.getElementById('sGstin'),
    phone: document.getElementById('sPhone'),
    receiptPrefix: document.getElementById('sPrefix'),
    paperWidth: document.getElementById('sPaper'),
    footerNote: document.getElementById('sFooter')
  };
  function updatePreview() {
    const w = fields.paperWidth.value;
    document.getElementById('previewWidthBadge').textContent = w;
    const box = document.getElementById('liveReceiptPreview');
    box.style.maxWidth = w === '58mm' ? '260px' : '360px';
    box.innerHTML =
      '<div class="text-center"><strong>' + (fields.companyName.value || "KOTHA'S PHANI") + '</strong><br/>' +
      fields.tagline.value + '<br/>GSTIN: ' + fields.gstin.value + '<br/>Ph: ' + fields.phone.value + '</div>' +
      '<div class="border-top border-dashed my-2"></div>' +
      '<div>Receipt: <strong>' + fields.receiptPrefix.value + '8846</strong></div>' +
      '<div>Shop: Sri Lakshmi Super Mart</div>' +
      '<div>Emp: Rajesh Kumar (EMP-104)</div>' +
      '<div class="border-top border-dashed my-2"></div>' +
      '<div>Full Cream Milk x 20 ... ₹640</div>' +
      '<div>Fresh Farm Curd x 10 ... ₹380</div>' +
      '<div class="border-top border-dashed my-2"></div>' +
      '<div><strong>TOTAL: ₹1,020.00</strong></div>' +
      '<div class="border-top border-dashed my-2"></div>' +
      '<div class="text-center">' + fields.footerNote.value + '</div>';
  }
  Object.keys(fields).forEach(function (k) {
    fields[k].addEventListener('input', updatePreview);
    fields[k].addEventListener('change', updatePreview);
  });
  updatePreview();
</script>
@endpush
