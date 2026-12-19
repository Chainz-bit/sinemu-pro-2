<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>404 — Halaman Ikut Hilang! | SiNemu</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('img/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/favicon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #5a3ff6;
            --primary-mid: #7a61ff;
            --primary-surface: #ede7ff;
            --primary-soft: #c6b7ff;
            --cream: #f7f0e7;
            --text: #12101b;
            --muted: #6c635a;
            --pink: #ff8fb1;
            --butter: #ffe58f;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 198, 224, 0.45), transparent 34%),
                radial-gradient(circle at 88% 14%, rgba(198, 183, 255, 0.52), transparent 36%),
                radial-gradient(circle at 82% 88%, rgba(255, 229, 143, 0.42), transparent 34%),
                linear-gradient(145deg, var(--cream) 0%, #f9f6ff 52%, var(--primary-surface) 100%);
            overflow-x: hidden;
            position: relative;
        }

        .bg-bubble {
            position: fixed;
            border-radius: 999px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.5;
            animation: drift 8s ease-in-out infinite;
        }

        .bg-bubble.b1 {
            width: 110px;
            height: 110px;
            top: 8%;
            left: 6%;
            background: radial-gradient(circle at 30% 30%, #ffffff, #dcd1ff);
        }

        .bg-bubble.b2 {
            width: 76px;
            height: 76px;
            bottom: 12%;
            left: 11%;
            background: radial-gradient(circle at 30% 30%, #ffffff, #ffd6e6);
            animation-delay: -3s;
        }

        .bg-bubble.b3 {
            width: 130px;
            height: 130px;
            bottom: 6%;
            right: 7%;
            background: radial-gradient(circle at 30% 30%, #ffffff, #d9e8ff);
            animation-delay: -5s;
        }

        .bg-bubble.b4 {
            width: 58px;
            height: 58px;
            top: 15%;
            right: 12%;
            background: radial-gradient(circle at 30% 30%, #ffffff, #fff0b3);
            animation-delay: -1.5s;
        }

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 660px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border: 2px solid rgba(90, 63, 246, 0.12);
            border-radius: 32px;
            padding: 36px 32px 32px;
            text-align: center;
            box-shadow:
                0 24px 60px rgba(90, 63, 246, 0.12),
                0 6px 20px rgba(18, 16, 27, 0.05);
            overflow: visible;
        }

        .sparkle {
            position: absolute;
            pointer-events: none;
            animation: twinkle 2.8s ease-in-out infinite;
        }

        .sparkle.s1 { top: 22px; left: 26px; width: 24px; height: 24px; }
        .sparkle.s2 { top: 34px; right: 30px; width: 20px; height: 20px; animation-delay: -1s; }
        .sparkle.s3 { bottom: 32px; left: 32px; width: 16px; height: 16px; animation-delay: -1.8s; }
        .sparkle.s4 { bottom: 26px; right: 28px; width: 22px; height: 22px; animation-delay: -0.6s; }

        .pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-surface);
            color: var(--primary);
            border: 1px solid rgba(90, 63, 246, 0.18);
            font-size: 13px;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 999px;
            margin-bottom: 18px;
            letter-spacing: 0.01em;
        }

        .pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--pink);
            box-shadow: 0 0 0 4px rgba(255, 143, 177, 0.28);
        }

        .speech-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 6px;
            min-height: 44px;
        }

        .speech-bubble {
            position: relative;
            display: inline-block;
            background: #ffffff;
            color: var(--text);
            font-size: 13.5px;
            font-weight: 700;
            padding: 9px 18px;
            border-radius: 18px;
            border: 2px solid rgba(90, 63, 246, 0.2);
            box-shadow: 0 8px 20px rgba(90, 63, 246, 0.1);
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .speech-bubble::after {
            content: "";
            position: absolute;
            bottom: -9px;
            left: 50%;
            width: 14px;
            height: 14px;
            background: #ffffff;
            border-right: 2px solid rgba(90, 63, 246, 0.2);
            border-bottom: 2px solid rgba(90, 63, 246, 0.2);
            transform: translateX(-50%) rotate(45deg);
        }

        .speech-bubble.pop {
            transform: scale(1.06);
        }

        .hero-404 {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 6px 0 4px;
            user-select: none;
        }

        .digit {
            font-size: clamp(72px, 16vw, 128px);
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(160deg, var(--primary) 0%, #9b7dff 65%, #ff8fb1 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 8px 18px rgba(90, 63, 246, 0.2));
        }

        .mascot-stage {
            position: relative;
            width: clamp(120px, 24vw, 166px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            outline: none;
            -webkit-tap-highlight-color: transparent;
        }

        .mascot-stage:focus-visible .mascot-img {
            box-shadow: 0 0 0 4px rgba(90, 63, 246, 0.35);
            border-radius: 28px;
        }

        .mascot-img {
            width: 100%;
            height: auto;
            display: block;
            animation: sinuFloat 3.2s ease-in-out infinite;
            transform-origin: center bottom;
            filter: drop-shadow(0 12px 20px rgba(90, 63, 246, 0.22));
            transition: transform 0.15s ease;
        }

        .mascot-stage:hover .mascot-img {
            transform: scale(1.06);
        }

        .mascot-stage.wiggle .mascot-img {
            animation: sinuWiggle 0.55s ease;
        }

        .mascot-shadow {
            width: 68%;
            height: 14px;
            border-radius: 999px;
            background: radial-gradient(ellipse at center, rgba(90, 63, 246, 0.22) 0%, transparent 72%);
            margin-top: -2px;
            animation: shadowPulse 3.2s ease-in-out infinite;
        }

        .magnifier {
            position: absolute;
            right: -10px;
            bottom: 20px;
            width: 48px;
            height: 48px;
            animation: magBob 2.6s ease-in-out infinite;
            pointer-events: none;
            filter: drop-shadow(0 6px 10px rgba(90, 63, 246, 0.2));
        }

        .mascot-hint {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            opacity: 0.8;
            margin-bottom: 18px;
        }

        h1 {
            font-size: clamp(22px, 4.4vw, 30px);
            font-weight: 800;
            line-height: 1.28;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }

        .subtitle {
            font-size: 15px;
            line-height: 1.65;
            color: var(--muted);
            max-width: 490px;
            margin: 0 auto 26px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            padding: 13px 24px;
            border-radius: 999px;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-mid) 100%);
            color: #ffffff;
            box-shadow: 0 10px 24px rgba(90, 63, 246, 0.28);
        }

        .btn-primary:hover {
            box-shadow: 0 14px 28px rgba(90, 63, 246, 0.36);
        }

        .btn-secondary {
            background: var(--primary-surface);
            color: var(--primary);
            border: 1.5px solid rgba(90, 63, 246, 0.2);
        }

        .btn-secondary:hover {
            background: #e3dbff;
        }

        .back-link {
            display: inline-block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .brand-mini {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px dashed rgba(90, 63, 246, 0.18);
            width: 100%;
            justify-content: center;
            color: var(--muted);
            font-size: 12.5px;
            font-weight: 600;
        }

        .brand-mini img {
            height: 22px;
            width: auto;
            object-fit: contain;
        }

        @keyframes sinuFloat {
            0%, 100% { transform: translateY(0px) rotate(-1.5deg); }
            50% { transform: translateY(-10px) rotate(1.5deg); }
        }

        @keyframes shadowPulse {
            0%, 100% { transform: scaleX(1); opacity: 0.9; }
            50% { transform: scaleX(0.78); opacity: 0.45; }
        }

        @keyframes sinuWiggle {
            0% { transform: scale(1) rotate(0deg); }
            20% { transform: scale(1.08) rotate(-10deg); }
            45% { transform: scale(1.1) rotate(10deg); }
            70% { transform: scale(1.06) rotate(-6deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        @keyframes magBob {
            0%, 100% { transform: rotate(-10deg) translateY(0px); }
            50% { transform: rotate(6deg) translateY(-6px); }
        }

        @keyframes twinkle {
            0%, 100% { transform: scale(0.85) rotate(0deg); opacity: 0.55; }
            50% { transform: scale(1.18) rotate(18deg); opacity: 1; }
        }

        @keyframes drift {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-14px); }
        }

        @media (max-width: 520px) {
            .card {
                padding: 28px 20px 24px;
                border-radius: 26px;
            }

            .magnifier {
                width: 38px;
                height: 38px;
                right: -6px;
                bottom: 14px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bg-bubble,
            .sparkle,
            .mascot-img,
            .mascot-shadow,
            .magnifier {
                animation: none !important;
            }
        }
    </style>
</head>
<body>
    <span class="bg-bubble b1" aria-hidden="true"></span>
    <span class="bg-bubble b2" aria-hidden="true"></span>
    <span class="bg-bubble b3" aria-hidden="true"></span>
    <span class="bg-bubble b4" aria-hidden="true"></span>

    <main class="card">
        <svg class="sparkle s1" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" fill="#7a61ff" fill-opacity="0.7"/>
        </svg>
        <svg class="sparkle s2" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" fill="#ff8fb1" fill-opacity="0.85"/>
        </svg>
        <svg class="sparkle s3" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" fill="#ffc94a" fill-opacity="0.85"/>
        </svg>
        <svg class="sparkle s4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" fill="#5ad2f4" fill-opacity="0.8"/>
        </svg>

        <div class="pill-badge">
            <span class="pill-dot" aria-hidden="true"></span>
            <span>404 &bull; Halaman Tidak Ditemukan</span>
        </div>

        <div class="speech-wrap">
            <div class="speech-bubble" id="sinuBubble" aria-live="polite">Meow~ halaman ini ikut hilang?!</div>
        </div>

        <div class="hero-404">
            <span class="digit" aria-hidden="true">4</span>
            <button type="button" class="mascot-stage" id="sinuMascotBtn" aria-label="Klik Sinu untuk menyapa">
                <img src="{{ asset('img/chatbot-icon.png') }}" alt="Maskot Sinu" class="mascot-img">
                <svg class="magnifier" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <rect x="38" y="38" width="20" height="8" rx="4" transform="rotate(45 38 38)" fill="#5a3ff6"/>
                    <circle cx="27" cy="27" r="16" fill="#ede7ff" stroke="#5a3ff6" stroke-width="5"/>
                    <path d="M19 22C20.5 18.5 23.5 17 27 17" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
                <span class="mascot-shadow" aria-hidden="true"></span>
            </button>
            <span class="digit" aria-hidden="true">4</span>
        </div>
        <span class="mascot-hint">Klik Sinu untuk menyapa!</span>

        <h1>Waduh! Halamannya Ikut Hilang Nih...</h1>
        <p class="subtitle">
            Sinu sudah keliling Indramayu pakai kaca pembesar, tapi halaman yang kamu cari belum ketemu.
            Yuk balik ke beranda atau cari barang lainnya!
        </p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 10.5L12 3L21 10.5V20C21 20.5523 20.5523 21 20 21H15V14H9V21H4C3.44772 21 3 20.5523 3 20V10.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            <a href="{{ url('/#hilang-temuan') }}" class="btn btn-secondary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
                    <path d="M20 20L16.2 16.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Cari Barang Hilang &amp; Temuan</span>
            </a>
        </div>

        <a href="{{ url('/') }}" class="back-link" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ url('/') }}'; } return false;">
            &larr; Kembali ke halaman sebelumnya
        </a>

        <div class="brand-mini">
            <img src="{{ asset('img/logo.png') }}" alt="SiNemu">
            <span>Layanan Barang Hilang &amp; Temuan Indramayu</span>
        </div>
    </main>

    <script>
        (function () {
            var quips = [
                'Meow~ halaman ini ikut hilang?!',
                'Sinu sudah cek kolong meja, tetep gak ada!',
                'Kayaknya salah ketik URL deh, yuk balik~',
                'Jangan sedih, barang kamu masih bisa ketemu kok!',
                'Halaman ini belum dilaporin ke SiNemu nih!'
            ];
            var index = 0;
            var btn = document.getElementById('sinuMascotBtn');
            var bubble = document.getElementById('sinuBubble');
            if (!btn || !bubble) return;

            btn.addEventListener('click', function () {
                index = (index + 1) % quips.length;
                bubble.textContent = quips[index];

                bubble.classList.remove('pop');
                btn.classList.remove('wiggle');
                void btn.offsetWidth;
                bubble.classList.add('pop');
                btn.classList.add('wiggle');

                window.setTimeout(function () {
                    bubble.classList.remove('pop');
                }, 220);
            });
        })();
    </script>
</body>
</html>
