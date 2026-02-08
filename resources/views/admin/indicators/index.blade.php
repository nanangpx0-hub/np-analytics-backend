@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between;">
            <h2>Daftar Indikator</h2>
            <a class="btn" href="{{ route('admin.indicators.create') }}">Tambah Indikator</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Nilai</th>
                    <th>UUID</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($indicators as $indicator)
                    <tr>
                        <td>{{ $indicator->title }}</td>
                        <td class="muted">{{ $indicator->category?->name ?? '-' }}</td>
                        <td>{{ $indicator->year }}</td>
                        <td>{{ $indicator->value }} {{ $indicator->unit }}</td>
                        <td class="muted" style="font-size: 12px;">{{ $indicator->uuid }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.indicators.edit', $indicator) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.indicators.destroy', $indicator) }}" onsubmit="return confirm('Hapus indikator ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Belum ada data indikator.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $indicators->links() }}
        </div>
    </div>
@endsection
