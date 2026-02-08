@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Edit Kategori</h2>
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="form-grid">
            @csrf
            @method('PUT')
            <div>
                <label for="name">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
            </div>
            <div>
                <label for="icon">Icon (opsional)</label>
                <input id="icon" name="icon" type="text" value="{{ old('icon', $category->icon) }}">
            </div>
            <div>
                <label>UUID</label>
                <input type="text" value="{{ $category->uuid }}" readonly>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn secondary" href="{{ route('admin.categories.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
