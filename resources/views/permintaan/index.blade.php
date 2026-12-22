<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Peminjaman Kendaraan</title></head>
<body>
    <h1>Peminjaman Kendaraan</h1>
    <p>Login: {{ $user->name }} ({{ $user->role }})</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('sukses'))
        <p>{{ session('sukses') }}</p>
    @endif

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @if ($user->role !== 'admin')
        <h2>Ajukan permintaan</h2>
        <form method="POST" action="{{ route('permintaan.store') }}">
            @csrf
            <p>Kendaraan:
                <select name="kendaraan_id">
                    @foreach ($kendaraans as $k)
                        <option value="{{ $k->id }}">{{ $k->kode }} - {{ $k->nama }}</option>
                    @endforeach
                </select>
            </p>
            <p>Catatan:<br>
                <textarea name="catatan" maxlength="200">{{ old('catatan') }}</textarea>
            </p>
            <button type="submit">Kirim</button>
        </form>
    @endif

    <h2>Daftar permintaan</h2>
    <table border="1" cellpadding="4">
        <tr><th>Kode</th><th>Pemohon</th><th>Kendaraan</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($permintaans as $p)
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->kendaraan->nama }}</td>
                <td>{{ $p->status }}</td>
                <td>
                    <a href="{{ route('permintaan.show', $p) }}">Detail</a>
                    @if ($p->status === 'menunggu' && $p->user_id == $user->id)
                        <form method="POST" action="{{ route('permintaan.batal', $p) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada permintaan.</td></tr>
        @endforelse
    </table>
</body>
</html>