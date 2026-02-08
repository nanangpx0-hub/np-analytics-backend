@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between;">
            <h2>Daftar Kategori</h2>
            <a class="btn" href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Icon</th>
                    <th>UUID</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td class="muted">{{ $category->icon ?? '-' }}</td>
                        <td class="muted" style="font-size: 12px;">{{ $category->uuid }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
