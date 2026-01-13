<x-admin-dashboard>
    <div class="row">
        <div class="col-md-4">
            {{-- INFO PELANGGAN --}}
            <div class="card card-purple card-outline">
                <div class="card-body box-profile">
                    <div class="text-center mb-3">
                        @if($row->status == 'selesai')
                            <i class="fas fa-check-circle fa-4x text-success"></i>
                        @elseif($row->status_teknis == 'working')
                            <i class="fas fa-hard-hat fa-4x text-danger"></i>
                        @else
                            <i class="fas fa-user-circle fa-4x text-secondary"></i>
                        @endif
                    </div>
                    <h3 class="profile-username text-center">{{ $row->nama_pelanggan }}</h3>
                    <p class="text-muted text-center">{{ $row->nomor_spk }}</p>

                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Alamat</b> <a class="float-right text-dark text-right">{{ $row->alamat }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>Status Saat Ini</b> 
                            <a class="float-right">
                                @if($row->status == 'selesai') <span class="badge badge-success">SELESAI</span>
                                @elseif($row->status_teknis == 'working') <span class="badge badge-danger">KERJA</span>
                                @elseif($row->status_teknis == 'paused') <span class="badge badge-warning">DIJEDA</span>
                                @elseif($row->status_teknis == 'scheduled') <span class="badge badge-info">TERJADWAL</span>
                                @else <span class="badge badge-secondary">PENDING</span> @endif
                            </a>
                        </li>
                    </ul>
                    <a href="{{ url('admin/pemasangan') }}" class="btn btn-default btn-block"><i class="fas fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            {{-- PANEL MONITORING (LOG & FOTO) --}}
            <div class="card card-purple card-tabs">
                <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs">
                        <li class="nav-item"><a class="nav-link active" href="#tab-log" data-toggle="tab"><i class="fas fa-history"></i> Riwayat Log</a></li>
                        <li class="nav-item"><a class="nav-link" href="#tab-foto" data-toggle="tab"><i class="fas fa-camera"></i> Dokumentasi Foto</a></li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        {{-- Tab 1: Riwayat Log --}}
                        <div class="tab-pane active" id="tab-log">
                            @if($row->logs->isEmpty())
                                <div class="text-center py-5 text-muted">Belum ada aktivitas pengerjaan.</div>
                            @else
                                <div class="timeline">
                                    @foreach($row->logs->sortByDesc('created_at') as $log)
                                    <div>
                                        <i class="fas fa-tools bg-purple"></i>
                                        <div class="timeline-item">
                                            <span class="time"><i class="fas fa-clock"></i> {{ $log->created_at->format('d M, H:i') }}</span>
                                            <h3 class="timeline-header">
                                                Sesi Pengerjaan
                                                @if(!$log->selesai_pada) <span class="badge badge-danger">Aktif</span> @endif
                                            </h3>
                                            @if($log->catatan)
                                            <div class="timeline-body">
                                                <em>"{{ $log->catatan }}"</em>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                    <div><i class="fas fa-clock bg-gray"></i></div>
                                </div>
                            @endif
                        </div>
                        {{-- Tab 2: Dokumentasi Foto --}}
                        <div class="tab-pane" id="tab-foto">
                            <div class="row">
                                @forelse($row->fotos as $foto)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <a href="{{ url($foto->foto_path) }}" target="_blank">
                                            <img src="{{ url($foto->foto_path) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                                        </a>
                                        <div class="card-body p-2">
                                            <p class="card-text small text-muted">{{ $foto->keterangan ?? 'Foto dokumentasi' }}</p>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-5 text-muted">Belum ada foto yang diunggah.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-dashboard>