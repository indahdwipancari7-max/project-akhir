<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME')}}</title>
    <style>
        body { font-family: sans-serif; }
        .text-center { text-align: center; }
        
        /* CSS Utama Tabel */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed; /* Mencegah tabel meluap dari kertas */
        }
        
        .table-data th, .table-data td {
            border: 1px solid black;
            padding: 8px 4px;
            text-align: center;
            word-wrap: break-word; /* Memaksa teks panjang turun ke bawah */
            font-size: 11px;
        }

        .table-header { margin-bottom: 20px; }
        .table-header td { padding: 2px; font-size: 12px; }

        .img-signature {
            max-height: 40px;
            width: auto;
        }
    </style>
</head>
<body>

    <h1 class="text-center">{{ env('APP_NAME') }}</h1>

    <table class="table-header">
        <tr>
            <td width="120">Nama Kegiatan</td>
            <td width="10">:</td>
            <td><strong>{{ $presence->nama_kegiatan }}</strong></td>
        </tr>
        <tr>
            <td>Tanggal Kegiatan</td>
            <td>:</td>
            <td>{{ date('d F Y', strtotime($presence->tgl_kegiatan)) }}</td>
        </tr>
        <tr>
            <td>Waktu Mulai</td>
            <td>:</td>
            <td>{{ date('H:i', strtotime($presence->tgl_kegiatan)) }} WIB</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th width="30px">No.</th>
                <th width="120px">Waktu Absen</th> <th>Nama</th>
                <th>Jabatan</th>
                <th>Asal Instansi</th>
                <th width="120px">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($presenceDetails as $detail)
            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}
                </td>
                <td class="text-center">
                    {{ date('d/m/Y H:i', strtotime($detail->created_at)) }}
                </td>
                <td>{{ $detail->nama }}</td>
                <td>{{ $detail->jabatan }}</td>
                <td>{{ $detail->asal_instansi }}</td>
                <td class="text-center">
                    @if ($detail->tanda_tangan)
                        @php
                            $path = public_path('uploads/' . $detail->tanda_tangan);
                        @endphp

                        @if (file_exists($path))
                            @php
                                $type = pathinfo($path, PATHINFO_EXTENSION);
                                $data = file_get_contents($path);
                                $img = 'data:image/' . $type . ';base64,' . base64_encode($data);
                            @endphp
                            <img src="{{ $img }}" class="img-signature">
                        @else
                            <small style="color: red;">Gambar Hilang</small>
                        @endif
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data peserta</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
</body>
</html>