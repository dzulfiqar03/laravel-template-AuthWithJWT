<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow rounded-3">
                    <div class="card-body">
                        <h4 class="mb-4 text-center">Halo, {{ $user }}</h4>

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif


                        <form method="POST" action="{{ route('logout.submit') }}">
                            @csrf
                            <input type="text" name="token" hidden value="{{ $token }}">
                            <button type="submit">Logout</button>
                        </form>


                        <h1>Form Scraping</h1>
                        <form action="{{ route('scraping.run') }}" method="POST">
                            @csrf

                            <input type="text" hidden name="token" value="{{ $token }}">
                            <input type="text" hidden name="name" value="{{ $user }}">

                            <div class="mb-3">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control @error('firstName') is-invalid @enderror"
                                    name="first-name" id="firstName" value="{{ old('first-name') }}" required autofocus>
                                @error('firstName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label for="last-name" class="form-label">Last Name</label>
                                <input type="text" class="form-control @error('last-name') is-invalid @enderror"
                                    name="last-name" id="last-name" value="{{ old('last-name') }}" required autofocus>
                                @error('last-name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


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

                        @if (isset($hasil_log))
                            <p>{{ $hasil_log }}</p>
                        @endif


                        <p class="mt-3 text-center text-muted small">© {{ date('Y') }} Aplikasi Kamu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>







</body>

</html>
