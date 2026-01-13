<x-backend>
   <div class="card card-primary card-outline elevation-2">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-file-alt mr-2"></i> Detail Riwayat Pendaftaran
            </h3>
            <div class="card-tools">
                {{-- PERBAIKAN: Menggunakan url() bukan route() --}}
                <a href="{{ url('backend/riwayat') }}" class="btn btn-sm btn-default">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- Kolom Kiri: Informasi Detail Pemohon --}}
                <div class="col-md-7 border-right">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-user-circle fa-2x text-primary mr-3"></i>
                        <div>
                            <h4 class="font-weight-bold text-dark mb-0">Informasi Pemohon</h4>
                            <p class="text-muted mb-0">Data sesuai dengan formulir pendaftaran.</p>
                        </div>
                    </div>
                    
                    <dl class="row mt-4">
                        <dt class="col-sm-4 text-muted">No. Pendaftaran</dt>
                        <dd class="col-sm-8 font-weight-bold">{{ $data->no_pendaftaran }}</dd>

                        <dt class="col-sm-4 text-muted">Nama Lengkap</dt>
                        {{-- PERBAIKAN: Menggunakan 'pemohon_nama' dari Model --}}
                        <dd class="col-sm-8">{{ $data->pemohon_nama }}</dd>

                        <dt class="col-sm-4 text-muted">Alamat Pemasangan</dt>
                        {{-- PERBAIKAN: Menggunakan 'alamat_pemasangan' dari Model --}}
                        <dd class="col-sm-8">{{ $data->alamat_pemasangan }}</dd>

                        {{-- <dt class="col-sm-4 text-muted">No. KTP</dt>
                        <dd class="col-sm-8">{{ $data->no_ktp ?? '-' }}</dd> --}}

                        <dt class="col-sm-4 text-muted">No. Telepon</dt>
                        <dd class="col-sm-8">{{ $data->nomor_telepon }}</dd>
                        
                        <dt class="col-sm-4 text-muted">Tanggal Pengajuan</dt>
                        <dd class="col-sm-8">{{ $data->created_at->format('d F Y') }}</dd>
                    </dl>
                </div>

                {{-- Kolom Kanan: Status Akhir yang Visual --}}
                <div class="col-md-5 d-flex flex-column align-items-center justify-content-center">
                     <h4 class="font-weight-bold text-dark mb-3">Status Akhir</h4>

                    @if($data->progress_status == 'INSTALLED')
                        <div class="p-4 text-center bg-success rounded shadow w-100">
                            <i class="fas fa-check-circle fa-4x text-white mb-3"></i>
                            <h4 class="text-white font-weight-bold mb-1">PEMASANGAN SELESAI</h4>
                            <p class="text-white-50 mb-0">Pemasangan telah berhasil pada {{ $data->updated_at->format('d M Y') }}</p>
                        </div>

                    @elseif($data->status == 'REJECTED')
                        <div class="p-4 text-center bg-danger rounded shadow w-100">
                            <i class="fas fa-times-circle fa-4x text-white mb-3"></i>
                            <h4 class="text-white font-weight-bold mb-1">PENDAFTARAN DITOLAK</h4>
                        </div>
                        
                        @if($data->catatan_direktur)
                            <div class="callout callout-danger mt-3 w-100">
                                <h5><i class="icon fas fa-info-circle"></i> Alasan Penolakan:</h5>
                                <p class="mb-0 font-italic">"{{ $data->catatan_direktur }}"</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-backend>