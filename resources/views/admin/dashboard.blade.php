@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Ringkasan Data</h2>
        <div class="row" style="margin-top: 12px;">
            <div class="card">
                <div class="muted">Kategori</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $stats['categories'] }}</div>
            </div>
            <div class="card">
                <div class="muted">Indikator</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $stats['indicators'] }}</div>
            </div>
            <div class="card">
                <div class="muted">Fenomena</div>
                <div style="font-size: 24px; font-weight: 700;">{{ $stats['phenomena'] }}</div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h3>Sync API</h3>
        <p class="muted">Gunakan endpoint ini untuk sinkronisasi data dari aplikasi mobile.</p>
        <div class="row">
            <div>
                <div class="muted">Pull</div>
                <div><code>GET /api/sync/pull?since=ISO8601</code></div>
            </div>
            <div>
                <div class="muted">Push</div>
                <div><code>POST /api/sync/push</code></div>
            </div>
        </div>
    </div>
@endsection
