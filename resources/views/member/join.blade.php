<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Join Member - Rasa Nusantara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f8f4;
            margin: 0;
        }

        .hero {
            background: linear-gradient(rgba(20,70,30,.85), #2C5F2D),
                        url('/images/restaurant.jpg') center/cover;
            padding: 50px 20px;
            text-align: center;
            color: #fff;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .container {
            max-width: 600px;
            background: #fff;
            margin: -30px auto 60px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            color: #2e4e2e;
            display: block;
            margin-bottom: 6px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 6px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea {
            resize: none;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-primary {
            background: #2e6b3f;
            color: #fff;
            border: none;
            padding: 14px;
            flex: 1;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
            text-align: center;
            padding: 14px;
            flex: 1;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #245730;
        }

        /* POPUP */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn .3s ease;
        }

        .modal-box {
            background: #fff;
            padding: 40px 30px;
            width: 90%;
            max-width: 420px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            animation: scaleIn .35s ease;
        }

        .icon-success {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #2e6b3f, #4caf50);
            color: #fff;
            font-size: 46px;
            font-weight: bold;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px rgba(46,107,63,.45);
        }

        .modal-box h2 {
            color: #2e6b3f;
            margin-bottom: 12px;
            font-size: 24px;
        }

        .modal-box p {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .btn-ok {
            background: linear-gradient(135deg, #2e6b3f, #3f8f55);
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .25s ease;
        }

        .btn-ok:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46,107,63,.45);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes scaleIn {
            from {
                transform: scale(.85);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>

@if(session('success'))
<div id="successModal" class="modal">
    <div class="modal-box">
        <div class="icon-success">✓</div>
        <h2>Pendaftaran Berhasil</h2>
        <p>Selamat, Anda berhasil bergabung menjadi member.<br>
           Nikmati berbagai keuntungan eksklusif dari kami.</p>

        <button class="btn-ok" onclick="redirectHome()">
            OK
        </button>
    </div>
</div>
@endif

<body>

<div class="hero">
    <h1>Join Member</h1>
    <p>Bergabung dan nikmati berbagai keuntungan eksklusif</p>
</div>

<div class="container">
    <form action="{{ route('member.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Umur</label>
            <input type="number" name="umur" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="telepon" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-primary">Daftar</button>
            <a href="/" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
<script>
    function redirectHome() {
        window.location.href = "/";
    }
</script>

</body>
</html>
