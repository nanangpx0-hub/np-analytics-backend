@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between;">
            <h2>Daftar Fenomena</h2>
            <a class="btn" href="{{ route('admin.phenomena.create') }}">Tambah Fenomena</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Indikator</th>
                    <th>Dampak</th>
                    <th>Urutan</th>
                    <th>UUID</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($phenomena as $phenomenon)
                    <tr>
                        <td>{{ $phenomenon->title }}</td>
                        <td class="muted">{{ $phenomenon->indicator?->title ?? '-' }}</td>
                        <td><span class="badge">{{ ucfirst($phenomenon->impact) }}</span></td>
                        <td>{{ $phenomenon->order }}</td>
                        <td class="muted" style="font-size: 12px;">{{ $phenomenon->uuid }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.phenomena.edit', $phenomenon) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.phenomena.destroy', $phenomenon) }}" onsubmit="return confirm('Hapus fenomena ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Belum ada data fenomena.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $phenomena->links() }}
        </div>
    </div>
@endsection
