<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Piutang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Daftar Piutang Pelanggan</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('piutang.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah (Rp)" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="keterangan" class="form-control" placeholder="Keterangan">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($semuaPiutang as $p)
                <tr>
                    <td>{{ $p->nama_pelanggan }}</td>
                    <td>Rp {{ number_format($p->jumlah) }}</td>
                    <td>{{ $p->keterangan }}</td>
                    <td><span class="badge bg-warning text-dark">{{ $p->status }}</span></td>
                </tr>
                <td>
    <form action="{{ route('piutang.update', $p->id) }}" method="POST" style="display:inline;">
        @csrf @method('PUT')
        <button class="btn btn-sm btn-success">Set Lunas</button>
    </form>
    
    <form action="{{ route('piutang.destroy', $p->id) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
    </form>
</td>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>