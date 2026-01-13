<x-admin-dashboard>
    <div class="card card-purple card-outline elevation-2">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-broadcast-tower mr-2"></i> Monitoring Proses Pemasangan
            </h3>
        </div>
        
        {{-- PANEL PENCARIAN --}}
        <div class="card-body border-bottom">
            <form action="{{ url('admin/pemasangan') }}" method="GET">
                <div class="row">
                    <div class="col-md-5">
                        <label>Cari No. SPK / Nama Pelanggan</label>
                        <input type="text" name="search" class="form-control" placeholder="Masukkan kata kunci..." value="{{ $search ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <label>Filter Berdasarkan Status</label>
                        <select name="status" class="form-control">
                            <option value="">-- Semua Status --</option>
                            <option value="scheduled" @if(isset($status) && $status == 'scheduled') selected @endif>Terjadwal</option>
                            <option value="working" @if(isset($status) && $status == 'working') selected @endif>Sedang Dikerjakan</option>
                            <option value="paused" @if(isset($status) && $status == 'paused') selected @endif>Dijeda</option>
                            <option value="installed" @if(isset($status) && $status == 'installed') selected @endif>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-purple"><i class="fas fa-search"></i> Filter</button>
                        <a href="{{ url('admin/pemasangan') }}" class="btn btn-default ml-2"><i class="fas fa-undo"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr class="bg-light">
                        <th class="text-center" style="width: 5%">Status</th>
                        <th>No. SPK / Pelanggan</th>
                        <th>Jadwal Pemasangan</th>
                        <th>Progres Terakhir</th>
                        <th class="text-right" style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td class="text-center align-middle">
                            @if($item->status == 'selesai')
                                <i class="fas fa-check-circle fa-2x text-success" title="Selesai Total"></i>
                            @elseif($item->status_teknis == 'working')
                                <i class="fas fa-spinner fa-spin fa-2x text-danger" title="Sedang Dikerjakan"></i>
                            @elseif($item->status_teknis == 'paused')
                                <i class="fas fa-pause-circle fa-2x text-warning" title="Dijeda"></i>
                            @elseif($item->status_teknis == 'scheduled')
                                <i class="fas fa-clock fa-2x text-info" title="Terjadwal"></i>
                            @else
                                <i class="fas fa-question-circle fa-2x text-secondary" title="Menunggu Jadwal"></i>
                            @endif
                        </td>
                        <td class="align-middle">
                            <span class="font-weight-bold">{{ $item->nomor_spk }}</span><br>
                            <small class="text-muted">{{ $item->nama_pelanggan }}</small>
                        </td>
                        <td class="align-middle">
                            @if($item->tgl_jadwal)
                                <i class="far fa-calendar-check text-muted"></i> {{ date('d M Y, H:i', strtotime($item->tgl_jadwal)) }}
                            @else
                                <span class="text-muted font-italic">- Belum diatur -</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            @if($item->logs->isNotEmpty())
                                {{ Str::limit($item->logs->last()->catatan, 30) }}
                                <br><small class="text-muted">{{ $item->logs->last()->created_at->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">Belum ada progres.</span>
                            @endif
                        </td>
                        <td class="text-right align-middle">
                            <a href="{{ url('admin/pemasangan', $item->id) }}" class="btn btn-sm btn-outline-purple">
                                <i class="fas fa-search-plus"></i> Lihat Detail Progres
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-gray-300"></i>
                            <h5 class="mt-2">Data Tidak Ditemukan</h5>
                            <p class="text-muted">Tidak ada data yang cocok dengan kriteria pencarian Anda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())
        <div class="card-footer">
            {{ $data->links() }}
        </div>
        @endif
    </div>
</x-admin-dashboard>