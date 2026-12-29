@extends('layouts.app')

@section('title', 'Karyawan')
@section('page-title', 'Karyawan')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>Daftar Karyawan</h2>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <form action="{{ route('employees.index') }}" method="GET" class="filter-bar">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, NIP, email..."
                    >
                    <select name="department_id" class="form-control">
                        <option value="">Semua Departemen</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
                    @if (request()->filled('search') || request()->filled('department_id'))
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                    @endif
                </form>
                <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Tambah Karyawan</a>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Masuk</th>
                        <th>Status</th>
                        <th style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td><code>{{ $employee->employee_code }}</code></td>
                            <td><strong>{{ $employee->name }}</strong></td>
                            <td>
                                <span class="code-tag">
                                    {{ $employee->department ? $employee->department->name : '—' }}
                                </span>
                            </td>
                            <td>{{ $employee->position }}</td>
                            <td style="color:#52525b;">{{ $employee->email }}</td>
                            <td class="num" style="color:#52525b;">{{ $employee->join_date ? $employee->join_date->format('d M Y') : '—' }}</td>
                            <td>
                                @if ($employee->status === 'active')
                                    <span class="status-dot active">Aktif</span>
                                @else
                                    <span class="status-dot inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Hapus data karyawan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; color:#71717a; padding:28px;">Tidak ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="pagination-wrapper">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
@endsection
