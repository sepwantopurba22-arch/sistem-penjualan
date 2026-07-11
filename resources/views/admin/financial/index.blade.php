@extends('layout.app')

@section('title', 'Laporan Keuangan')

@section('content')

@php
    $month = request('month', date('m'));
    $year = request('year', date('Y'));
    $report = request('report', 'perhitungan_hasil_usaha');
    $months = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    $namaBulan = $months[$month] ?? $month;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Laporan Keuangan</h2>
        <small class="text-muted">Sesuai Permen Koperasi dan UKM No. 2/2004</small>
    </div>
    <form method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="report" value="{{ $report }}">
        <div class="col-auto">
            <select name="month" class="form-select">
                @foreach($months as $val => $label)
                    <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="year" class="form-select">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Tampilkan
            </button>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-outline-success" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </form>
</div>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $report == 'perhitungan_hasil_usaha' ? 'active fw-semibold' : '' }}"
            href="{{ route('admin.financial.index', ['report' => 'perhitungan_hasil_usaha', 'month' => $month, 'year' => $year]) }}">
            <i class="bi bi-bar-chart"></i> Perhitungan Hasil Usaha
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $report == 'neraca' ? 'active fw-semibold' : '' }}"
            href="{{ route('admin.financial.index', ['report' => 'neraca', 'month' => $month, 'year' => $year]) }}">
            <i class="bi bi-book"></i> Neraca
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $report == 'arus_kas' ? 'active fw-semibold' : '' }}"
            href="{{ route('admin.financial.index', ['report' => 'arus_kas', 'month' => $month, 'year' => $year]) }}">
            <i class="bi bi-cash"></i> Arus Kas
        </a>
    </li>
</ul>

@if ($report == 'perhitungan_hasil_usaha')
    @include('admin.financial.perhitungan_hasil_usaha')
@elseif ($report == 'neraca')
    @include('admin.financial.neraca')
@elseif ($report == 'arus_kas')
    @include('admin.financial.arus_kas')
@endif

<style>
@media print {
    .navbar, .nav-tabs, form, .btn, footer, .no-print { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    body { font-size: 11pt; }
}
.table-financial td, .table-financial th {
    padding: 0.5rem 0.75rem;
    vertical-align: middle;
}
.text-indent { padding-left: 2rem !important; }
.text-indent-2 { padding-left: 4rem !important; }
.border-bottom-double { border-bottom: 3px double #000; }
</style>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.nav-tabs a').forEach(function(tab) {
        tab.addEventListener('click', function() {
            // normal link behavior is fine
        });
    });
</script>
@endpush
