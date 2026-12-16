<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Step 1</h1>

    <div>
        <h1>Form Registrasi</h1>
        <form action="{{ route('registrasi.store') }}" method="POST">
            @csrf
            <div>
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="gelombang_id">Gelombang:</label>
                <select id="gelombang_id" name="gelombang_id" required>
                    @foreach ($gelombangs as $gelombang)
                        <option value="{{ $gelombang->id }}">{{ $gelombang->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Daftar</button>
        </form>
    </div>
</body>
</html>