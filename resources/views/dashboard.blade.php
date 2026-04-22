<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warehouse Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .navbar {
            background: #4e73df;
            color: white;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 18px; }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 14px;
        }
        .navbar a:hover { background: rgba(255,255,255,0.3); }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 24px;
            margin-bottom: 24px;
        }
        .card h3 { margin-bottom: 16px; color: #333; font-size: 16px; }
        .form-row { display: flex; gap: 12px; flex-wrap: wrap; }
        .form-group { flex: 1; min-width: 160px; }
        label { display: block; font-size: 13px; color: #555; margin-bottom: 4px; }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #4e73df; }
        .btn-primary {
            background: #4e73df;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 18px;
        }
        .btn-primary:hover { background: #375abd; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            background: #4e73df;
            color: white;
            padding: 10px 12px;
            text-align: left;
        }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        tr:hover td { background: #f8f9fc; }
        .btn-edit {
            background: #f6c23e;
            color: #333;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-delete {
            background: #e74a3b;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-edit:hover { background: #e0a800; }
        .btn-delete:hover { background: #c0392b; }
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Warehouse Admin</h1>
        <div>
            <span style="margin-right:14px; font-size:14px;">
                Halo, {{ Auth::user()->name }}
            </span>
            <a href="/logout">Logout</a>
        </div>
    </div>

    <div class="container">

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h3>Tambah Produk Baru</h3>
            <form method="POST" action="/products">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk"
                               placeholder="Nama Produk" required>
                    </div>
                    <div class="form-group">
                        <label>Kode Produk</label>
                        <input type="text" name="kode_produk"
                               placeholder="Kode Produk (unik)" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok"
                               placeholder="Jumlah Stok" required min="0">
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga"
                               placeholder="Harga" required min="0">
                    </div>
                </div>
                <button type="submit" class="btn-primary">+ Simpan Produk</button>
            </form>
        </div>

        <div class="card">
            <h3>Daftar Produk di Gudang</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kode Produk</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $product->nama_produk }}</td>
                        <td>{{ $product->kode_produk }}</td>
                        <td>{{ $product->stok }}</td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>{{ $product->user->name }}</td>
                        <td>
                            <a href="/products/{{ $product->id }}/edit"
                               class="btn-edit">Edit</a>
                            <form method="POST"
                                  action="/products/{{ $product->id }}"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:#999; padding:20px;">
                            Belum ada produk. Tambahkan produk baru di atas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>