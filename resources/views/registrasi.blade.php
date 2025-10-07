<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
</head>
<body>
    <h2>Registrasi Akun</h2>
    <form action="/prosesRegis" method="post">
        @csrf
        <label>email</label>
        <input type="email" name="email"><br></br>
        <label>nama</label>
        <input type="text" name="nama"><br></br>
        <label>password :</label>
        <input type="password" name="password"><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>