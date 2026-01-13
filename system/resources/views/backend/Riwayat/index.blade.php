<x-backend>
     
    <div class="card card-primary card-outline elevation-2">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-history mr-2"></i> Riwayat Pendaftaran
            </h3>
            <p class="text-muted mb-0 mt-1" style="font-size: 0.9rem;">
                Menampilkan daftar pengajuan yang telah selesai diproses atau ditolak.
            </p>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr class="bg-light">
                        <th>#</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Pemohon</th>
                        <th>Alamat</th>
                        <th>Tanggal Selesai/Ditolak</th>
                        <th class="text-center">Status Akhir</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration + $data->firstItem() - 1 }}</td>
                        <td>
                            <span class="font-weight-bold">{{ $item->no_pendaftaran }}</span>
                        </td>
                        {{-- PERBAIKAN: Menggunakan kolom 'pemohon_nama' dari model --}}
                        <td>{{ $item->pemohon_nama }}</td>
                        {{-- PERBAIKAN: Menggunakan kolom 'alamat_pemasangan' dari model --}}
                        <td>{{ Str::limit($item->alamat_pemasangan, 35) }}</td>
                        <td>{{ $item->updated_at->format('d M Y, H:i') }}</td>
                        <td class="text-center">
                            {{-- PERBAIKAN: Logika status disesuaikan dengan model --}}
                            @if($item->progress_status == 'INSTALLED')
                                <span class="badge badge-success">Selesai Pemasangan</span>
                            @elseif($item->status == 'REJECTED')
                                <span class="badge badge-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="text-right">
                            {{-- PERBAIKAN: Menggunakan url() bukan route() --}}
                            <a href="{{ url('backend/riwayat', $item->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada Riwayat</h5>
                            <p>Data pendaftaran yang telah selesai akan muncul di sini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
        <div class="card-footer clearfix bg-white">
            <div class="float-right">
                {{ $data->links() }}
            </div>
        </div>
        @endif
    </div>


</x-backend>