<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Login | Aplikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    
    <h1>Form Scraping</h1>
    <form action="{{ route('scraping.run') }}" method="POST">
        @csrf
        <label>First Name:</label>
        <input type="text" name="first-name" required><br><br>

        <label>Last Name:</label>
        <input type="text" name="last-name" required><br><br>

        <label>Pilihan:</label>
        <select name="pilihan">
            <option value="">--Pilih--</option>
            <option value="Igracias">Igracias</option>
            <option value="LHKPN">LHKPN</option>
            <option value="Minerba">Minerba</option>
        </select><br><br>

        <button type="submit">Jalankan</button>
    </form>

    @if (isset($nama_lengkap))
        <p><strong>Nama Lengkap:</strong> {{ $nama_lengkap }}</p>
    @endif

    <h1>{{ $hasil_log }}</h1>
</body>

</html>
