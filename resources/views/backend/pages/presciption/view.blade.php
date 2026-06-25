<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $member_data ? $member_data->patient->name : 'No patient found' }} Presciption Created By {{ $website->title }}</title>
<link rel="icon" href="{{ URL::to($website->favicon) }}" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;600;700&family=Playfair+Display:wght@700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --red: #c0392b;
    --green: #1a6b2a;
    --dark: #1a1a1a;
    --mid: #444;
    --light: #f9f6f1;
    --border: #c8b89a;
    --accent: #e8dfd0;
    --paper: #fdfaf5;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  @page {
    size: A4 portrait;
    margin: 0;
  }

  body {
    background: #c8bfb0;
    background-image: repeating-linear-gradient(45deg, transparent, transparent 40px, rgba(0,0,0,0.015) 40px, rgba(0,0,0,0.015) 80px);
    min-height: 100vh;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    font-family: 'Lato', sans-serif;
  }

  .prescription-wrap {
    width: 794px;
    max-width: 100%;
  }

  /* Print button */
  .print-btn {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 12px;
    gap: 10px;
  }
  .print-btn button {
    background: var(--green);
    color: white;
    border: none;
    padding: 9px 22px;
    border-radius: 4px;
    font-size: 13px;
    cursor: pointer;
    letter-spacing: 0.5px;
    font-weight: 700;
    transition: background 0.2s;
  }
  .print-btn button:hover { background: #145220; }
  .print-btn button.clear-btn { background: #888; }
  .print-btn button.clear-btn:hover { background: #555; }

  /* Main prescription card */
  .rx-card {
    background: var(--paper);
    border: 1px solid #bbb;
    box-shadow: 0 6px 40px rgba(0,0,0,0.18), 0 1px 3px rgba(0,0,0,0.08);
    padding: 0;
    position: relative;
    overflow: hidden;
    /* A4: 794px × 1123px at 96dpi */
    width: 794px;
    min-height: 1123px;
    display: flex;
    flex-direction: column;
  }

  /* Watermark */
  .rx-card::before {
    content: 'Rx';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 220px;
    font-family: 'Playfair Display', serif;
    color: rgba(192,57,43,0.04);
    pointer-events: none;
    user-select: none;
    z-index: 0;
    font-weight: 800;
  }

  /* ── HEADER ── */
  .header {
    background: linear-gradient(135deg, #fff 60%, #f5f0e8 100%);
    border-bottom: 3px solid var(--red);
    padding: 18px 28px 14px;
    display: flex;
    align-items: center;
    gap: 16px;
    position: relative;
  }

  .logo-circle{
    width:100px;
    height:100px;
    border-radius:50%;
    border:2.5px solid var(--red);
    background:#fff;

    display:flex;
    align-items:center;
    justify-content:center;

    overflow:hidden;
    padding:8px;
    box-sizing:border-box;
    }

    .logo-circle img{
        width:80%;
        height:80%;
        object-fit:contain;

        display:block;
        margin:auto;
    }
  .logo-circle svg { width: 30px; height: 30px; }

  .header-center {
    flex: 1;
    text-align: center;
  }
  .hospital-name-bn {
    font-family: 'Noto Serif Bengali', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--red);
    line-height: 1.2;
    letter-spacing: 0.3px;
  }
  .hospital-name-en {
    font-family: 'Playfair Display', serif;
    font-size: 11px;
    color: #114900;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 2px;
  }
  .hospital-address {
    font-size: 11.5px;
    color: #666;
    margin-top: 5px;
    font-family: 'Noto Serif Bengali', serif;
  }
  .hospital-phone {
    font-size: 11.5px;
    color: var(--green);
    font-weight: 700;
    margin-top: 2px;
  }

  .doc-badge {
    text-align: right;
    flex-shrink: 0;
    min-width: 165px;
  }
  .doc-badge .doc-name {
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    color: var(--red);
    font-weight: 700;
  }
  .doc-badge .doc-degree {
    font-size: 11px;
    color: var(--green);
    font-weight: 700;
    margin-top: 2px;
    line-height: 1.5;
  }
  .doc-badge .doc-reg {
    font-size: 10.5px;
    color: #888;
    margin-top: 3px;
  }
  .doc-badge .doc-chamber {
    font-size: 10.5px;
    color: #555;
    margin-top: 4px;
    line-height: 1.4;
    border-top: 1px dashed var(--border);
    padding-top: 4px;
  }

  /* Title strip */
  .title-strip {
    background: var(--green);
    text-align: center;
    padding: 5px;
  }
  .title-strip span {
    font-family: 'Noto Serif Bengali', serif;
    font-size: 13px;
    color: white;
    letter-spacing: 1px;
    font-weight: 600;
  }

  /* Patient info row */
  .patient-row {
    display: flex;
    align-items: center;
    gap: 0;
    padding: 10px 24px;
    border-bottom: 1px solid var(--border);
    background: #fffcf7;
    flex-wrap: wrap;
    gap: 8px;
  }
  .field-group {
    display: flex;
    align-items: center;
    gap: 6px;
    flex: 1;
    min-width: 140px;
  }
  .field-group label {
    font-size: 12px;
    font-weight: 700;
    color: var(--green);
    white-space: nowrap;
    font-family: 'Lato', sans-serif;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }
  .field-group input, .field-group select {
    border: none;
    border-bottom: 1.5px solid var(--border);
    background: transparent;
    font-size: 13px;
    color: var(--dark);
    font-family: 'Lato', sans-serif;
    padding: 2px 4px;
    flex: 1;
    outline: none;
    min-width: 0;
  }
  .field-group input:focus {
    border-bottom-color: var(--red);
  }

  /* Main body */
  .rx-body {
    display: grid;
    grid-template-columns: 240px 1fr;
    flex: 1;                      /* fills all remaining A4 space */
    min-height: 0;
    position: relative;
    z-index: 1;
  }

  /* Left column */
  .col-left {
    border-right: 1.5px solid var(--border);
    padding: 18px 16px 18px 20px;
    background: #fffcf6;
  }
  .col-left .section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--green);
    margin-bottom: 10px;
    padding-bottom: 4px;
    border-bottom: 1px dashed var(--border);
  }
  .col-left textarea {
    width: 100%;
    border: none;
    background: transparent;
    resize: none;
    font-size: 13px;
    font-family: 'Lato', sans-serif;
    color: var(--dark);
    line-height: 1.8;
    outline: none;
    min-height: 100px;
  }

  .vitals-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 6px;
  }
  .vital-item {
    background: white;
    border: 1px solid var(--accent);
    border-radius: 4px;
    padding: 6px 8px;
  }
  .vital-item label {
    font-size: 9.5px;
    font-weight: 700;
    text-transform: uppercase;
    color: #999;
    display: block;
    margin-bottom: 2px;
  }
  .vital-item input {
    border: none;
    background: transparent;
    font-size: 13px;
    font-weight: 700;
    color: var(--dark);
    width: 100%;
    outline: none;
    font-family: 'Lato', sans-serif;
  }

  /* Right column */
  .col-right {
    padding: 18px 22px;
    display: flex;
    flex-direction: column;
    gap: 0;
  }

  .rx-symbol {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    color: var(--red);
    font-weight: 800;
    line-height: 1;
    margin-bottom: 12px;
  }

  /* Medicine table */
  .med-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
  }
  .med-table thead tr {
    background: #4f4e4e;
    color: #fff;
  }
  .med-table thead th {
    padding: 7px 10px;
    text-align: left;
    font-size: 10.5px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    font-weight: 700;
  }
  .med-table tbody tr {
    border-bottom: 1px solid #eee;
  }
  .med-table tbody tr:nth-child(even) { background: #fffcf6; }
  .med-table tbody td {
    padding: 5px 8px;
  }
  .med-table tbody td input {
    border: none;
    background: transparent;
    font-size: 12.5px;
    font-family: 'Lato', sans-serif;
    color: var(--dark);
    width: 100%;
    outline: none;
    padding: 1px 2px;
  }
  .med-table tbody td input:focus {
    background: #fff8ee;
    border-radius: 2px;
  }

  .add-med-btn {
    background: none;
    border: 1.5px dashed var(--border);
    color: var(--green);
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    cursor: pointer;
    border-radius: 3px;
    margin-top: 8px;
    transition: all 0.18s;
    font-family: 'Lato', sans-serif;
  }
  .add-med-btn:hover { background: #f0fbf2; border-color: var(--green); }

  /* Advice section */
  .advice-block {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px dashed var(--border);
  }
  .advice-block .section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--green);
    margin-bottom: 8px;
  }
  .advice-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 8px;
  }
  .advice-tag {
    background: #eaf4ec;
    border: 1px solid #a8d8b0;
    color: var(--green);
    border-radius: 20px;
    padding: 3px 11px;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
  }
  .advice-tag.active {
    background: var(--green);
    color: white;
    border-color: var(--green);
  }
  .advice-tag:hover { opacity: 0.85; }
  .advice-block textarea {
    width: 100%;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: #fffcf7;
    font-size: 12.5px;
    font-family: 'Lato', sans-serif;
    color: var(--dark);
    padding: 8px 10px;
    resize: none;
    outline: none;
    min-height: 60px;
    line-height: 1.7;
  }
  .advice-block textarea:focus { border-color: var(--green); }

  /* Next visit */
  .next-visit {
    margin-top: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .next-visit label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--red);
    white-space: nowrap;
  }
  .next-visit input {
    border: none;
    border-bottom: 1.5px solid var(--border);
    background: transparent;
    font-size: 13px;
    font-family: 'Lato', sans-serif;
    color: var(--dark);
    padding: 2px 6px;
    outline: none;
    width: 140px;
  }

  /* Signature area */
  .sig-row {
    display: flex;
    justify-content: flex-end;
    padding: 14px 22px 18px;
    border-top: 1px solid var(--border);
    background: #fffcf6;
  }
  .sig-block {
    text-align: center;
  }
  .sig-line {
    border-bottom: 1.5px solid var(--dark);
    width: 160px;
    margin-bottom: 5px;
    height: 34px;
  }
  .sig-block p {
    font-size: 11px;
    color: #777;
    font-style: italic;
  }
  .sig-block strong {
    display: block;
    font-size: 12px;
    color: var(--red);
    font-family: 'Playfair Display', serif;
    margin-top: 2px;
  }

  /* Footer */
  .rx-footer {
    background: #213829;
    border: 2.5px solid var(--red);
    padding: 0;
    position: relative;
    overflow: hidden;
  }
  .rx-footer::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse at 10% 50%, rgba(255,255,255,0.06) 0%, transparent 60%),
      radial-gradient(ellipse at 90% 50%, rgba(0,0,0,0.08) 0%, transparent 60%);
    pointer-events: none;
  }
  .footer-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 28px;
    position: relative;
    z-index: 1;
    gap: 20px;
  }
  .footer-left,
  .footer-right {
    display: flex;
    flex-direction: column;
    gap: 7px;
  }
  .footer-right { align-items: flex-end; text-align: right; }

  .footer-row {
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .footer-right .footer-row { flex-direction: row-reverse; }

  .footer-icon-box {
    width: 28px; height: 28px;
    border-radius: 6px;
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    box-shadow: 0 1px 4px rgba(0,0,0,0.15);
  }
  .footer-text-group { display: flex; flex-direction: column; gap: 0; }
  .footer-key {
    font-size: 9.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.9px;
    color: rgba(255,255,255,0.6);
    line-height: 1.3;
  }
  .footer-val {
    font-size: 13px;
    font-weight: 700;
    color: #ffffff;
    font-family: 'Lato', sans-serif;
    line-height: 1.4;
    text-shadow: 0 1px 3px rgba(0,0,0,0.2);
  }
  .footer-val .highlight {
    color: #ffe88a;
  }

  .footer-center-divider {
    width: 1px;
    height: 50px;
    background: linear-gradient(180deg, transparent, rgba(255,255,255,0.25), transparent);
    flex-shrink: 0;
  }

  .footer-print-strip {
    background: rgba(0,0,0,0.15);
    border-top: 1px solid rgba(255,255,255,0.12);
    padding: 10px 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
  }
  .footer-print-btn {
    display: flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,0.15);
    border: 1.5px solid rgba(255,255,255,0.35);
    color: #fff;
    font-family: 'Lato', sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    padding: 7px 26px;
    border-radius: 6px;
    cursor: pointer;
    letter-spacing: 0.4px;
    transition: all 0.2s;
    backdrop-filter: blur(4px);
  }
  .footer-print-btn:hover {
    background: rgba(255,255,255,0.25);
    border-color: rgba(255,255,255,0.55);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }

  /* Remove row button */
  .remove-row {
    background: none;
    border: none;
    color: #ccc;
    cursor: pointer;
    font-size: 15px;
    padding: 0 4px;
    line-height: 1;
    transition: color 0.15s;
  }
  .remove-row:hover { color: var(--red); }

  @media print {
    body { background: white; padding: 0; margin: 0; }
    .print-btn { display: none; }
    .rx-card {
      box-shadow: none;
      border: none;
      width: 100%;
      min-height: 100vh;
    }
    .add-med-btn { display: none; }
    .remove-row { display: none; }
    .footer-print-strip { display: none; }
    .rx-footer { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    input, textarea, select { pointer-events: none; }
  }

  @media (max-width: 600px) {
    .rx-body { grid-template-columns: 1fr; }
    .col-left { border-right: none; border-bottom: 1.5px solid var(--border); }
    .header { flex-wrap: wrap; }
    .doc-badge { min-width: unset; text-align: left; }
    .hospital-name-bn { font-size: 19px; }
  }
  .cc-list ul{
        margin: 0;
        padding-left: 18px;
    }

    .cc-list li{
        font-size: 12px;
        line-height: 1.7;
    }
    .cc-list {
        font-size: 14px;
    }
</style>
</head>
<body>

<div class="prescription-wrap">
  <!-- <div class="print-btn">
    <button onclick="window.print()">🖨 Print / Save PDF</button>
  </div> -->

  <div class="rx-card">

    <!-- HEADER -->
    <div class="header">
      <!-- Logo Left -->
      <div class="logo-circle">
        <img src="{{ URL::to($website->logo) }}" alt="{{$website->title}}"
            class="logo-img" />
      </div>

      <!-- Center -->
      <div class="header-center">
        <div class="hospital-name-bn">{{$website->title}}</div>
        <div class="hospital-name-en"> PMKH Hospital & Diagnostic Center</div>
        <div class="hospital-address">📍 {{$website->address}}</div>
        <div class="hospital-address">{{ $prescription->type }}</div>
        <div class="hospital-phone">📞 {{ $prescription->user->phone ?? 'No Phone Number' }}</div>
      </div>

      <!-- Doctor Badge -->
      <div class="doc-badge">
        <div class="doc-name">{{ $prescription->user->name ?? 'No name found' }}</div>
        <div class="doc-degree">{{ $prescription->user->designation ?? 'No designation found' }}</div>
        <div class="doc-reg">{{ $prescription->user->specility ?? 'No specility found' }}</div>
        <div class="doc-chamber">
          ⏰ {{ $website->days }}: {{ $website->time }}<br>
          📍 PMKH Hospital, Savar
        </div>
      </div>
    </div>

    <!-- Green title strip -->
    <div class="title-strip">
      <span>রোগীর চিকিৎসা ব্যবস্থাপত্র &nbsp;|&nbsp; Patient Medical Prescription</span>
    </div>

    <!-- Patient Row -->
    <div class="patient-row">
      <div class="field-group" style="flex:2;">
        <label>Name:</label>
        <input type="text" id="p-name" value="{{ $member_data ? $member_data->patient->name : 'No patient found' }}" readonly/>
      </div>
      <div class="field-group" style="flex:0.6;">
        <label>Age:</label>
        <input type="text" id="p-age" value="{{ $member_data ? $member_data->patient->age : 'No patient found' }}" readonly style="max-width:70px;"/>
      </div>
      <div class="field-group" style="flex:0.8;">
        <label>Sex:</label>
        <input type="text" id="p-age" value="{{ $member_data ? $member_data->patient->sex : 'No patient found' }}" readonly readonly style="max-width:70px;"/>
      </div>
      <div class="field-group" style="flex:0.8;">
        <label>Date:</label>
        <input type="text" id="p-date" value="{{ $prescription->created_at->format('Y-m-d') }}" />
      </div>
    </div>

    <!-- Body -->
    <div class="rx-body">

      <!-- LEFT -->
      <div class="col-left">
         @if($prescription->cc)
            <div class="section-title">C/C — Chief Complaints</div>

            <div class="cc-list">
                {!! $prescription->cc !!}
            </div>
        @endif

        <div class="section-title" style="margin-top:16px;">O/E &nbsp;— On Examination</div>
        <div class="vitals-grid">
            @if($prescription->bp)
            <div class="vital-item">
                <label>B/P</label>
                <input type="text" id="bp" placeholder="110/70 mmHg" value="{{ $prescription->bp }}" />
            </div>
            @endif

            @if($prescription->weight)
            <div class="vital-item">
                <label>Weight</label>
                <input type="text" id="wt" placeholder="62 kg" value="{{ $prescription->weight }}" />
            </div>
            @endif
            @if($prescription->height)
            <div class="vital-item">
                <label>Height</label>
                <input type="text" id="wt" placeholder="62 kg" value="{{ $prescription->height }}" />
            </div>
            @endif

            @if($prescription->pulse)
            <div class="vital-item">
                <label>Pulse</label>
                <input type="text" id="pr" placeholder="80 bpm" value="{{ $prescription->pulse }}" />
            </div>
            @endif

            @if($prescription->blood_group)
            <div class="vital-item">
                <label>Blood</label>
                <input type="text" id="temp" placeholder="B+" value="{{ $prescription->blood_group }}" />
            </div>
            @endif

            @if($prescription->fm)
            <div class="vital-item">
                <label>F/M (Fetal Movement)</label>
                <input type="text" id="fm" placeholder="Good / N/A" value="{{ $prescription->fm }}" />
            </div>
            @endif
            @if($prescription->dm)
            <div class="vital-item">
                <label>DM</label>
                <input type="text" id="dm" placeholder="110/70 mmHg" value="{{ $prescription->dm }}" />
            </div>
            @endif

            @if($prescription->htn)
            <div class="vital-item">
                <label>HTN</label>
                <input type="text" id="htn" placeholder="62 kg" value="{{ $prescription->htn }}" />
            </div>
            @endif
            @if($prescription->kd)
            <div class="vital-item">
                <label>KD</label>
                <input type="text" id="kd" placeholder="62 kg" value="{{ $prescription->kd }}" />
            </div>
            @endif

            @if($prescription->cvd)
            <div class="vital-item">
                <label>CVD</label>
                <input type="text" id="cvd" placeholder="80 bpm" value="{{ $prescription->cvd }}" />
            </div>
            @endif

            @if($prescription->nc)
            <div class="vital-item">
                <label>NC</label>
                <input type="text" id="nc" placeholder="B+" value="{{ $prescription->nc }}" />
            </div>
            @endif

            @if($prescription->imd)
            <div class="vital-item">
                <label>IMD</label>
                <input type="text" id="imd" placeholder="Good / N/A" value="{{ $prescription->imd }}" />
            </div>
            @endif
        </div>
        @if($prescription->test)
            <div class="section-title" style="margin-top:16px;" >Investigation Advice</div>

            <div class="cc-list">
                {!! $prescription->test !!}
            </div>
        @endif
      </div>

      <!-- RIGHT -->
      <div class="col-right">
        <div class="rx-symbol">℞</div>
        <!-- Medicine Table -->
        <table class="med-table" id="medTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Medicine Name</th>
              <th>Frequency</th>
              <th>Duration</th>
              <th>Dose</th>
            </tr>
          </thead>
          <tbody id="medBody">
          </tbody>
            @php
                $product_ids = explode('|', $prescription->product_id);
                $days_arr = explode('|', $prescription->days);
                $time_arr = explode('|', $prescription->time);
                $comments_arr = explode('|', $prescription->comments);
                $products = \App\Models\Backend\Product::whereIn('id', $product_ids)->get()->keyBy('id'); // keyBy id diye easy access
            @endphp

           @foreach($product_ids as $index => $product)
            <tr>
                <td style="color:{{ isset($products[$product]) ? '#000' : '#000' }}; font-size:11px; text-align:center;">{{ $index + 1 }}</td>
                <td><input type="text" placeholder="Drug name / generic…" / Value="{{ $products[$product]->name ?? 'Unknown Product' }}"></td>
                <td><input type="text" placeholder="1-0-1" style="max-width:55px;" Value="{{ $time_arr[$index] ?? '' }}" / ></td>
                <td><input type="text" placeholder="7 days" style="max-width:60px;"  Value="{{ $days_arr[$index] ?? '' }}"/></td>
                <td><input type="text" placeholder="1 tab" style="max-width:80px;"  Value="{{ $comments_arr[$index] ?? '' }}" /></td>
            </tr>
            @endforeach
        </table>

        <!-- Advice -->
        @if($prescription->advice)
            <div class="advice-block">
            <div class="section-title">Advice / Follow-up Instructions</div>
            <textarea id="adviceText" rows="5" placeholder="Additional advice in Bangla or English…">{{ strip_tags($prescription->advice) }} </textarea>
            </div>
         @endif

        <!-- Next Visit -->
        @if($prescription->next_weak)
        <div class="next-visit">
          <label>Next Visit:</label>
          <input type="text" value="{{ $prescription->next_weak }}" style="border:none; border-bottom:1.5px solid var(--border); background:transparent; font-size:13px; font-family:'Lato',sans-serif; color:var(--dark); padding:2px 6px; outline:none; width:80px;" />
        </div>
        @endif
      </div>
    </div>

    <!-- Signature -->
    <div class="sig-row">
      <div class="sig-block">
        <div class="sig-line"></div>
        <p>Authorise Signature &amp; Seal</p>
        <strong>{{ auth()->user()->name ?? 'Unknown User' }}</strong>
      </div>
    </div>

    <!-- Footer -->
    <div class="rx-footer">
      <div class="footer-main">

        <!-- Left -->
        <div class="footer-left">
          <div class="footer-row">
            <div class="footer-icon-box">👨‍💼</div>
            <div class="footer-text-group">
              <span class="footer-key">Presciption Serial No #</span>
              <span class="footer-val"><span class="highlight">{{ $prescription->id }}</span></span>
            </div>
          </div>
          <div class="footer-row">
            <div class="footer-icon-box">📍</div>
            <div class="footer-text-group">
              <span class="footer-key">Branch Name</span>
              <span class="footer-val">{{ $prescription->user->branch_name ?? 'No name found' }}-{{ $prescription->user->b_code ?? 'NO Code' }}</span>
            </div>
          </div>
        </div>

        <div class="footer-center-divider"></div>

        <!-- Right -->
        <div class="footer-right">
          <div class="footer-row">
            <div class="footer-icon-box">📅</div>
            <div class="footer-text-group">
              <span class="footer-key">Visit Day</span>
              <span class="footer-val"><span class="highlight">{{$website->days}}</span></span>
            </div>
          </div>
          <div class="footer-row">
            <div class="footer-icon-box">⏰</div>
            <div class="footer-text-group">
              <span class="footer-key">Time</span>
              <span class="footer-val">{{$website->time}}</span>
            </div>
          </div>
        </div>

      </div>

      <div class="footer-print-strip">
        <button class="footer-print-btn" onclick="window.print()">
          🖨&nbsp; Print / Save PDF
        </button>
      </div>
    </div>

  </div><!-- /rx-card -->
</div>

<script>
  // Set today's date
  document.getElementById('p-date').valueAsDate = new Date();

  // Add medicine row
  function addMedRow() {
    const tbody = document.getElementById('medBody');
    const rowNum = tbody.rows.length + 1;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td style="color:#aaa;font-size:11px;text-align:center;">${rowNum}</td>
      <td><input type="text" placeholder="Drug name / generic…" /></td>
      <td><input type="text" placeholder="1 tab" style="max-width:55px;" /></td>
      <td><input type="text" placeholder="1-0-1" style="max-width:55px;" /></td>
      <td><input type="text" placeholder="7 days" style="max-width:60px;" /></td>
      <td><button class="remove-row" onclick="removeRow(this)">✕</button></td>
    `;
    tbody.appendChild(tr);
    tr.querySelector('input').focus();
  }

  // Remove medicine row
  function removeRow(btn) {
    const row = btn.closest('tr');
    const tbody = row.parentNode;
    if (tbody.rows.length > 1) {
      row.remove();
      // Renumber
      [...tbody.rows].forEach((r, i) => {
        r.cells[0].textContent = i + 1;
      });
    }
  }

  // Toggle advice tags
  function toggleTag(el) {
    el.classList.toggle('active');
    updateAdviceText();
  }

  function updateAdviceText() {
    const active = [...document.querySelectorAll('.advice-tag.active')].map(t => t.textContent);
    const ta = document.getElementById('adviceText');
    if (active.length > 0) {
      ta.placeholder = active.join(', ');
    } else {
      ta.placeholder = 'Additional advice in Bangla or English…';
    }
  }

  // Clear form
  function clearForm() {
    if (!confirm('Are you sure you want to clear all fields?')) return;
    document.querySelectorAll('input[type=text], textarea').forEach(el => el.value = '');
    document.getElementById('p-date').valueAsDate = new Date();
    document.querySelectorAll('.advice-tag.active').forEach(t => t.classList.remove('active'));
    document.getElementById('adv-note').value = '';
  }
</script>
</body>
</html>
