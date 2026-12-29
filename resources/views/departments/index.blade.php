@extends('layouts.app')

@section('title', 'Departemen')
@section('page-title', 'Departemen')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>Daftar Departemen</h2>
            <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">Tambah Departemen</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Karyawan</th>
                        <th style="width:150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td><span class="code-tag">{{ $department->code }}</span></td>
                            <td><strong>{{ $department->name }}</strong></td>
                            <td style="color:#52525b;">{{ $department->description ?: '—' }}</td>
                            <td class="num">
                                <a href="{{ route('employees.index', ['department_id' => $department->id]) }}" class="text-link">
                                    {{ $department->employees_count }} orang
                                </a>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Hapus departemen ini? Karyawan di dalamnya juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color:#71717a; padding:28px;">Belum ada data departemen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($departments->hasPages())
            <div class="pagination-wrapper">
                {{ $departments->links() }}
            </div>
        @endif
    </div>
@endsection
