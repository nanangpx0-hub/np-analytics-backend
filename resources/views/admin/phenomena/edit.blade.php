@extends('layouts.admin')

@section('content')
    <div class="card">
        <h2>Edit Fenomena</h2>
        <form method="POST" action="{{ route('admin.phenomena.update', $phenomenon) }}" class="form-grid">
            @csrf
            @method('PUT')
            <div>
                <label for="indicator_id">Indikator</label>
                <select id="indicator_id" name="indicator_id" required>
                    <option value="">Pilih indikator</option>
                    @foreach ($indicators as $indicator)
                        <option value="{{ $indicator->id }}" @selected(old('indicator_id', $phenomenon->indicator_id) == $indicator->id)>
                            {{ $indicator->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title">Judul</label>
                <input id="title" name="title" type="text" value="{{ old('title', $phenomenon->title) }}" required>
            </div>

            <div>
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" required>{{ old('description', $phenomenon->description) }}</textarea>
            </div>

            <div class="row">
                <div>
                    <label for="impact">Dampak</label>
                    <select id="impact" name="impact" required>
                        <option value="positive" @selected(old('impact', $phenomenon->impact) === 'positive')>Positif</option>
                        <option value="negative" @selected(old('impact', $phenomenon->impact) === 'negative')>Negatif</option>
                        <option value="neutral" @selected(old('impact', $phenomenon->impact) === 'neutral')>Netral</option>
                    </select>
                </div>
                <div>
                    <label for="order">Urutan</label>
                    <input id="order" name="order" type="number" value="{{ old('order', $phenomenon->order) }}">
                </div>
                <div>
                    <label for="source">Sumber (opsional)</label>
                    <input id="source" name="source" type="text" value="{{ old('source', $phenomenon->source) }}">
                </div>
            </div>

            <div>
                <label>UUID</label>
                <input type="text" value="{{ $phenomenon->uuid }}" readonly>
            </div>

            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn secondary" href="{{ route('admin.phenomena.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
