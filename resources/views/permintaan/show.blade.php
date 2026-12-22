<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail {{ $permintaan->kode }}</title></head>
<body>
    <p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
    <h1>Permintaan {{ $permintaan->kode }}</h1>
    <p>Pemohon: {{ $permintaan->user->name }}</p>
    <p>Kendaraan: {{ $permintaan->kendaraan->kode }} - {{ $permintaan->kendaraan->nama }}</p>
    <p>Status: {{ $permintaan->status }}</p>
    <p>Catatan pemohon: {{ $permintaan->catatan }}</p>
    <p>Catatan admin: {{ $permintaan->catatan_admin ?? '-' }}</p>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @if ($user->role === 'admin' && $permintaan->status === 'menunggu')
        <form method="POST" action="{{ route('permintaan.putusan', $permintaan) }}">
            @csrf
            @method('PATCH')
            <p>Catatan keputusan:<br>
                <textarea name="catatan_admin" maxlength="200"></textarea>
            </p>
            <button type="submit" name="status" value="disetujui">Setujui</button>
            <button type="submit" name="status" value="ditolak">Tolak</button>
        </form>
    @endif
</body>
</html>