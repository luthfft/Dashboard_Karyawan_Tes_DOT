@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Departemen</div>
            <div class="stat-value">{{ $totalDepartments }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value">{{ $totalEmployees }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Karyawan Aktif</div>
            <div class="stat-value">{{ $activeEmployees }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Data Karyawan / Departemen</h2>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('departments.create') }}" class="btn btn-secondary btn-sm">Tambah Departemen</a>
                <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Tambah Karyawan</a>
            </div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Departemen</th>
                        <th>Karyawan</th>
                        <th style="width:140px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td><span class="code-tag">{{ $department->code }}</span></td>
                            <td><strong>{{ $department->name }}</strong></td>
                            <td class="num">{{ $department->employees_count }}</td>
                            <td style="text-align:right;">
                                <a href="{{ route('employees.index', ['department_id' => $department->id]) }}" class="text-link">
                                    Lihat daftar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:#71717a; padding:28px;">Belum ada data departemen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
