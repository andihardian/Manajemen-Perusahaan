<h2>Form Pengajuan</h2>

<form action="/pengajuan/store" method="POST">
    @csrf

    <label>Jenis:</label>
    <select name="jenis">
        <option value="cuti">Cuti</option>
        <option value="pelatihan">Pelatihan</option>
    </select><br>

    <label>Keterangan:</label>
    <textarea name="keterangan"></textarea><br>

    <label>Tanggal Mulai:</label>
    <input type="date" name="tanggal_mulai"><br>

    <label>Tanggal Selesai:</label>
    <input type="date" name="tanggal_selesai"><br>

    <button type="submit">Kirim</button>
</form>