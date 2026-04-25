<h2>Data Pengajuan</h2>

<a href="/pengajuan/create">Tambah Pengajuan</a>

<table border="1">
    <tr>
        <th>Jenis</th>
        <th>Keterangan</th>
        <th>Status</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->jenis }}</td>
        <td>{{ $d->keterangan }}</td>
        <td>{{ $d->status }}</td>
    </tr>
    @endforeach
</table>