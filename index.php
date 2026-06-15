<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Registrasi Sederhana</title>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; 
        }

        .kotak-pendaftaran {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            color: #333333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #555555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            width: 100%;
            background-color: #3038da; 
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

    </style>
</head>
<body>

    <div class="kotak-pendaftaran">
        
        <h2>Pendaftaran Kampus</h2>
        
        <form action="proses-regis.php" method="POST">
            
            <label>Nama Lengkap</label>
            <input type="text" name="nama_user" required placeholder="Masukkan nama anda">
            
            <label>Alamat Email</label>
            <input type="email" name="email_user" required placeholder="Masukkan email anda">
            
            <button type="submit" name="tombol_daftar">Daftar Sekarang</button>
            
        </form>

    </div>

</body>
</html>