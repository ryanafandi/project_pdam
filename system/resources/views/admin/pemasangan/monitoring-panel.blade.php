<div class="row">
    <div class="col-md-6 border-right">
        <h5 class="text-muted mb-3"><i class="fas fa-history mr-1"></i> Riwayat Waktu Pengerjaan</h5>
        
        @if($row->logs->isEmpty())
            <div class="callout callout-info">
                <h5>Belum Ada Aktivitas</h5>
                <p>Tim lapangan belum memulai atau mencatat progres pengerjaan.</p>
            </div>
        @else
            <div class="timeline timeline-inverse">
                @foreach($row->logs->sortByDesc('created_at') as $log)
                    <div class="time-label">
                        <span class="bg-secondary">{{ $log->mulai_pada->format('d F Y') }}</span>
                    </div>
                    <div>
                        <i class="fas fa-hard-hat bg-primary"></i>
                        <div class="timeline-item shadow-sm">
                            <span class="time"><i class="far fa-clock"></i> {{ $log->mulai_pada->format('H:i') }}</span>
                            <h3 class="timeline-header">
                                Sesi Pengerjaan
                                @if(!$log->selesai_pada)
                                    <span class="badge badge-danger ml-2">Sedang Berlangsung</span>
                                @else
                                    <span class="text-muted ml-1">selesai pkl. <b>{{ $log->selesai_pada->format('H:i') }}</b></span>
                                @endif
                            </h3>
                            @if($log->catatan)
                                <div class="timeline-body bg-light border-top">
                                    <i class="fas fa-comment-dots text-secondary mr-1"></i> <em>"{{ $log->catatan }}"</em>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
                <div>
                    <i class="far fa-clock bg-gray"></i>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <h5 class="text-muted mb-3"><i class="fas fa-camera-retro mr-1"></i> Dokumentasi Foto Lapangan</h5>
        
        <div class="row">
            @forelse($row->fotos as $foto)
                <div class="col-sm-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <a href="{{ url($foto->foto_path) }}" target="_blank" class="d-block" style="height: 180px; overflow: hidden;">
                            <img src="{{ url($foto->foto_path) }}" class="img-fluid w-100" style="height: 100%; object-fit: cover;" alt="Dokumentasi">
                        </a>
                        <div class="card-body p-2 text-center">
                            <p class="card-text small text-muted mb-1">{{ $foto->keterangan ?? 'Foto Bukti' }}</p>
                            <span class="badge badge-light border">{{ $foto->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center text-muted" style="border-style: dashed !important;">
                        <i class="fas fa-images fa-3x mb-2 text-gray-300"></i><br>
                        Belum ada foto yang diunggah oleh tim lapangan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>