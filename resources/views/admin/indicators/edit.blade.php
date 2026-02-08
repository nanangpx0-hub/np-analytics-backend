@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Edit Indikator</h2>
        <form method="POST" action="{{ route('admin.indicators.update', $indicator) }}" class="form-grid">
            @csrf
            @method('PUT')
            <div>
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $indicator->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title">Judul</label>
                <input id="title" name="title" type="text" value="{{ old('title', $indicator->title) }}" required>
            </div>

            <div class="row">
                <div>
                    <label for="value">Nilai</label>
                    <input id="value" name="value" type="number" step="0.0001" value="{{ old('value', $indicator->value) }}" required>
                </div>
                <div>
                    <label for="unit">Satuan</label>
                    <input id="unit" name="unit" type="text" value="{{ old('unit', $indicator->unit) }}" required>
                </div>
                <div>
                    <label for="year">Tahun</label>
                    <input id="year" name="year" type="number" value="{{ old('year', $indicator->year) }}" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label for="trend">Trend (%)</label>
                    <input id="trend" name="trend" type="number" step="0.0001" value="{{ old('trend', $indicator->trend) }}">
                </div>
                <div>
                    <label for="is_higher_better">Logika Trend</label>
                    <select id="is_higher_better" name="is_higher_better" required>
                        <option value="1" @selected(old('is_higher_better', (string) $indicator->is_higher_better) == '1')>Naik = Positif</option>
                        <option value="0" @selected(old('is_higher_better', (string) $indicator->is_higher_better) == '0')>Naik = Negatif</option>
                    </select>
                </div>
                <div>
                    <label for="image_path">Image Path (opsional)</label>
                    <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $indicator->image_path) }}">
                </div>
            </div>

            <div>
                <label for="description">Deskripsi (opsional)</label>
                <textarea id="description" name="description">{{ old('description', $indicator->description) }}</textarea>
            </div>

            <div>
                <label>UUID</label>
                <input type="text" value="{{ $indicator->uuid }}" readonly>
            </div>

            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn secondary" href="{{ route('admin.indicators.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
