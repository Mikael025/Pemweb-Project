@extends('layouts.app')
@section('title', 'Daftar Surat Bebas Lab (BL-11)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daftar Surat Bebas Lab (BL-11)</h4>
        <p class="text-muted small mb-0">Riwayat penerbitan surat keterangan bebas tanggungan alat laboratorium.</p>
    </div>
    @can('surat_bebas_lab.create')
        <a href="{{ route('surat-bebas-lab.create') }}" class="btn btn-primary">
            + Buat Surat Baru
        </a>
    @endcan
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('surat-bebas-lab.index') }}" method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari berdasarkan nomor surat, nama mahasiswa, atau NIM...">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th>Nomor Surat</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIM</th>
                        <th>Tanggal Terbit</th>
                        <th>Petugas</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($surats as $item)
                        <tr>
                            <td>{{ $surats->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $item->nomor_surat }}</strong>
                            </td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->nim }}</td>
                            <td>{{ $item->tanggal_terbit ? $item->tanggal_terbit->format('d/m/Y') : '-' }}</td>
                            <td>{{ $item->penerbit->name ?? '-' }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('surat-bebas-lab.cetak', $item) }}" class="btn btn-sm btn-info text-white" target="_blank" title="Preview / Cetak">
                                        Preview & Cetak
                                    </a>
                                    @hasanyrole('admin|teknisi')
                                        <form action="{{ route('surat-bebas-lab.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data surat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">Hapus</button>
                                        </form>
                                    @endhasanyrole
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada surat bebas lab yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($surats->hasPages())
        <div class="card-footer">
            {{ $surats->links() }}
        </div>
    @endif
</div>
@endsection
