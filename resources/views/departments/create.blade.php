@extends('layouts.app')

@section('title', 'Tambah Departemen')
@section('page-title', 'Tambah Departemen')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>Form Tambah Departemen</h2>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('departments.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="code" class="form-label">Kode Departemen</label>
                        <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" placeholder="Contoh: ENG" required>
                        @error('code')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">Nama Departemen</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Engineering" required>
                        @error('name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Deskripsi singkat tugas departemen">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
