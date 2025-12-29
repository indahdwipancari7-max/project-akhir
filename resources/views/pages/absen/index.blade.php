<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sig-wrapper {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            background-color: #f8f9fa;
            cursor: crosshair;
        }
        canvas {
            width: 100% !important;
            height: auto;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="text-center mb-4">{{ env('APP_NAME') }}</h4>
            <table class="table table-borderless mb-0">
                <tr>
                    <td width="150">Nama Kegiatan</td>
                    <td width="20">:</td>
                    <td>{{ $presence->nama_kegiatan }}</td>
                </tr>
                <tr>
                    <td>Tanggal Kegiatan</td>
                    <td>:</td>
                    <td>{{ date('d F Y', strtotime($presence->tgl_kegiatan)) }}</td>
                </tr>
                <tr>
                    <td>Waktu Mulai</td>
                    <td>:</td>
                    <td>{{ date('H:i', strtotime($presence->tgl_kegiatan)) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Form Absensi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('absen.save', $presence->id) }}" method="post" id="absenForm">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $presence->slug }}">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" class="form-control" name="jabatan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Asal Instansi</label>
                            <input type="text" class="form-control" name="asal_instansi" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label d-block">Tanda Tangan</label>
                            <div class="sig-wrapper">
                                <canvas id="signature-pad" height="200"></canvas>
                            </div>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0" id="clear">Hapus Tanda Tangan</button>
                            <textarea name="signature" id="signature64" class="d-none"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Kehadiran</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">Daftar Kehadiran</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Instansi</th>
                                    <th>TTD</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($presenceDetails as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                    {{ date('d/m/Y H:i', strtotime($detail->created_at)) }}
                </td>
                                        <td>{{ $detail->nama }}</td>
                                        <td>{{ $detail->jabatan }}</td>
                                        <td>{{ $detail->asal_instansi }}</td>
                                        <td>
                                            @if($detail->tanda_tangan)
                                            <img src="{{ asset('uploads/'. $detail->tanda_tangan )}}" alt="Tanda Tangan" width="100">
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data kehadiran</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="{{ asset('js/signature.min.js') }}"></script>

<script>
    $(function() {
        let canvas = document.getElementById('signature-pad');
        let wrapper = $('.sig-wrapper');
        
        function resizeCanvas() {
            canvas.width = wrapper.width();
        }

        window.onresize = resizeCanvas;
        resizeCanvas();

        let signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'rgb(0, 0, 0)'
        });

        $('#clear').on('click', function() {
            signaturePad.clear();
        });

        $('#absenForm').on('submit', function(e) {
            if (signaturePad.isEmpty()) {
                alert("Silakan tanda tangan terlebih dahulu!");
                e.preventDefault();
            } else {
                let data = signaturePad.toDataURL('image/png');
                $('#signature64').val(data);
            }
        });
    });
</script>
</body>
</html>