<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KSOP KELAS III KIJANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(135deg, rgba(255,78,80,0.9), rgba(249,212,35,0.9)),
                        url('{{ asset("images/pelabuhan.jpg") }}') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Roboto', sans-serif;
            color: white;
            overflow: hidden;
        }
        .container {
            max-width: 800px;
            padding: 20px;
            animation: fadeIn 2s ease-in-out;
            position: relative;
            z-index: 2;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 10px;
            animation: zoomIn 1.5s ease-in-out;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
        }
        p {
            margin: 8px 0;
            font-size: 1.2rem;
            opacity: 0;
            animation: fadeUp 2s ease-in-out forwards;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
        }
        p:nth-of-type(1) { animation-delay: 0.5s; }
        p:nth-of-type(2) { animation-delay: 1s; }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 30px;
            font-size: 1rem;
            color: #fff;
            background: rgba(0,0,0,0.5);
            border: none;
            border-radius: 30px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            opacity: 0;
            animation: fadeUp 2s ease-in-out forwards;
            animation-delay: 1.5s;
        }
        .btn:hover {
            background: rgba(0,0,0,0.8);
            transform: scale(1.1);
        }

        /* Ikon dekorasi */
        .icon {
            position: absolute;
            font-size: 3rem;
            opacity: 0.3;
            z-index: 1;
        }
        .ship   { top: 10%; left: 5%; animation: float 6s ease-in-out infinite; }
        .anchor { bottom: 15%; right: 8%; animation: float 8s ease-in-out infinite; }
        .wave   { bottom: 10%; left: 20%; animation: waveMove 12s linear infinite; }
        .star   { top: 20%; right: 15%; animation: twinkle 2s ease-in-out infinite alternate; }

        /* Animasi */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes zoomIn { from { transform: scale(0.7); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes fadeUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
        @keyframes waveMove { 0% { transform: translateX(0); } 100% { transform: translateX(100vw); } }
        @keyframes twinkle { from { opacity: 0.2; } to { opacity: 0.8; } }
    </style>
</head>
<body>
    <!-- Ikon dekorasi -->
    <div class="icon ship">⛴️</div>
    <div class="icon anchor">⚓</div>
    <div class="icon wave">🌊</div>
    <div class="icon star">⭐</div>

    <!-- Konten utama -->
    <div class="container">
        <h1>KSOP KELAS III KIJANG</h1>
        <p><em>⚓⭐⚓⭐⚓⭐</em></p>
        <p>Selamat datang di Kantor Kesyahbandaran dan Otoritas Pelabuhan</p>
        <a href="index.php" class="btn">✍ Isi Buku Tamu</a>

    </div>
</body>
</html>
