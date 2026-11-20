<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self Care & Mindful Space - Puan</title>
    
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Fredoka:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple-main: #9333ea;
            --purple-light: #a855f7;
            --purple-subtle: #f3e8ff;
            --purple-glow: rgba(168, 85, 247, 0.22);
            --pink-accent: #f472b6;
            --pink-subtle: #fce7f3;
            --bg-gradient: linear-gradient(135deg, #fdf4ff 0%, #f3e8ff 50%, #e0e7ff 100%);
            --card-bg: rgba(255, 255, 255, 0.92);
            --text-dark: #334155;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text-dark);
            min-height: 100vh;
        }

        .font-latin { font-family: 'Dancing Script', cursive; }
        .font-cute { font-family: 'Fredoka', cursive; }
        .font-header { font-family: 'Quicksand', sans-serif; }

        .text-purple { color: #7e22ce !important; }
        .bg-purple-subtle { background-color: var(--purple-subtle) !important; }

        .warm-welcome-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(243, 232, 255, 0.7));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 1.5rem;
            padding: 1.5rem 2rem;
            box-shadow: 0 10px 25px -5px rgba(147, 51, 234, 0.08);
            position: relative;
            overflow: hidden;
        }

        .warm-welcome-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 6px; height: 100%;
            background: linear-gradient(180deg, var(--purple-light), var(--pink-accent));
        }

        .card-feature {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 1.5rem;
            padding: 2rem 1.75rem;
            min-height: 170px;
            display: flex;
            align-items: center;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 10px 25px -5px rgba(147, 51, 234, 0.08);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .card-feature::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 5px;
            background: linear-gradient(90deg, var(--purple-light), var(--pink-accent));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card-feature:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 35px -10px var(--purple-glow);
            border-color: rgba(168, 85, 247, 0.4);
        }

        .card-feature:hover::before { opacity: 1; }

        .card-icon-box {
            width: 68px; height: 68px;
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            border-radius: 1.25rem;
            background: linear-gradient(135deg, #f3e8ff, #fce7f3);
            color: #7e22ce;
            transition: transform 0.35s ease;
            box-shadow: 0 6px 15px rgba(147, 51, 234, 0.1);
        }

        .card-feature:hover .card-icon-box {
            transform: rotate(8deg) scale(1.1);
        }

        .btn-purple {
            background: linear-gradient(135deg, #9333ea, #a855f7);
            color: white; border: none; border-radius: 50rem;
            box-shadow: 0 4px 14px var(--purple-glow);
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background: linear-gradient(135deg, #7e22ce, #9333ea);
            color: white; transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(147, 51, 234, 0.35);
        }

        .transition-anim { transition: all 0.35s ease; opacity: 1; transform: translateY(0); }
        .transition-out { opacity: 0; transform: translateY(-12px); pointer-events: none; }
        .panel-transition-enter { animation: slideUpFade 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .breathing-wrapper {
            position: relative; width: 180px; height: 180px;
            margin: 0 auto; display: flex; align-items: center; justify-content: center;
        }

        .breathing-glow-ring {
            position: absolute; inset: -12px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.35), rgba(244, 114, 182, 0.35));
            filter: blur(14px);
            animation: pulseGlow 3s infinite alternate ease-in-out;
        }

        @keyframes pulseGlow {
            0% { opacity: 0.4; transform: scale(0.95); }
            100% { opacity: 0.85; transform: scale(1.1); }
        }

        .breathing-circle {
            width: 160px; height: 160px; border-radius: 50%;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; font-weight: 600; z-index: 2;
            box-shadow: 0 10px 30px rgba(168, 85, 247, 0.4);
            transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* --- STYLING UNTUK KARTU LAYOUT HORIZONTAL/SAMPING --- */
        .workout-horizontal-box {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1.25rem; overflow: hidden; background: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .workout-horizontal-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(147, 51, 234, 0.12);
        }

        .workout-img-side {
            min-height: 280px;
            height: 100%;
            overflow: hidden;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
        }

        .workout-img-side img {
            width: 100%;
            height: 100%;
            max-height: 280px;
            object-fit: contain;
            border-radius: 0.75rem;
            transition: transform 0.5s ease;
        }

        .workout-horizontal-box:hover .workout-img-side img {
            transform: scale(1.05);
        }

        .binder-compact-card {
            position: relative; background: rgba(255, 255, 255, 0.92);
            border-radius: 1.5rem; padding: 1.5rem 1.75rem;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            backdrop-filter: blur(10px);
        }

        .washi-tape-mini {
            position: absolute; top: -10px; left: 28px; width: 70px; height: 20px;
            background-color: rgba(244, 114, 182, 0.45);
            transform: rotate(-3deg);
            border-left: 2px dashed rgba(255,255,255,0.7);
            border-right: 2px dashed rgba(255,255,255,0.7);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }


        /* --- COMPACT BEAR WELCOME CARD --- */
        .diary-entry-wrap{display:flex;justify-content:center;align-items:center;width:100%;margin:0 auto 1.35rem;padding:8px 0 6px;}
        .diary-entry-card{position:relative;display:flex;align-items:center;width:100%;max-width:960px;min-height:76px;padding:9px 38px 9px 82px;border:1px solid rgba(216,180,254,.72);border-radius:52px;background:linear-gradient(110deg,#fff 0%,#fff5fa 52%,#f1eaff 100%);box-shadow:0 7px 18px rgba(147,51,234,.10);color:#7e22ce;text-align:left;cursor:pointer;overflow:visible;isolation:isolate;transition:transform .3s ease,box-shadow .3s ease,border-color .3s ease;}
        .diary-entry-card::before{content:"";position:absolute;inset:5px;border:1px solid rgba(255,255,255,.85);border-radius:inherit;pointer-events:none;z-index:-1;}
        .diary-entry-card:hover{transform:translateY(-3px);box-shadow:0 11px 23px rgba(147,51,234,.16);border-color:#d8b4fe;}
        .diary-entry-card:focus-visible{outline:3px solid rgba(168,85,247,.38);outline-offset:4px;}
        .diary-entry-copy{display:flex;flex-direction:column;align-items:flex-start;min-width:0;gap:2px;position:relative;z-index:2;}
        .diary-entry-eyebrow{font-size:.48rem;letter-spacing:1px;font-weight:800;color:#b36bbf;line-height:1.2;}
        .diary-entry-title{font-family:'Fredoka',sans-serif;font-size:1rem;font-weight:700;line-height:1.15;color:#8b55b5;}
        .diary-entry-desc{font-size:.55rem;line-height:1.3;color:#897b91;margin-top:1px;max-width:230px;}
        .diary-welcome-text{display:inline-block;margin-top:2px;color:#d16fa8;font-family:'Quicksand',sans-serif;font-size:.58rem;font-weight:700;opacity:0;animation:welcomeFade 1.4s ease .45s forwards;}
        @keyframes welcomeFade{from{opacity:0;transform:translateY(5px)}to{opacity:1;transform:translateY(0)}}
        .diary-entry-arrow{position:absolute;right:13px;bottom:12px;display:flex;align-items:center;justify-content:center;width:21px;height:21px;border:1px solid #eadcf7;border-radius:50%;background:rgba(255,255,255,.9);font-size:.65rem;color:#a855f7;transition:transform .25s ease;z-index:2;}
        .diary-entry-card:hover .diary-entry-arrow{transform:translate(2px,-2px);}
        .diary-mascot{position:absolute;z-index:3;left:-7px;bottom:-3px;width:86px;height:86px;overflow:visible;pointer-events:none;filter:drop-shadow(0 3px 4px rgba(88,28,135,.13));}
        .diary-mascot .bear-body{transform-box:fill-box;transform-origin:center;animation:bearBob 2.6s ease-in-out infinite;}
        .diary-mascot .bear-wave{transform-box:fill-box;transform-origin:20% 80%;animation:bearWave 2.3s ease-in-out infinite;}
        .diary-mascot .bear-eyes{transform-box:fill-box;transform-origin:center;animation:bearBlink 4.2s infinite;}
        .diary-entry-card:hover .bear-body{animation:bearExcited .55s ease-in-out infinite alternate;}
        .diary-entry-card:hover .bear-wave{animation-duration:.55s;}
        @keyframes bearBob{0%,100%{transform:translateY(1px)}50%{transform:translateY(-3px)}}
        @keyframes bearExcited{from{transform:translateY(1px) rotate(-1deg)}to{transform:translateY(-4px) rotate(1deg)}}
        @keyframes bearWave{0%,100%{transform:rotate(-5deg)}50%{transform:rotate(13deg)}}
        @keyframes bearBlink{0%,44%,48%,100%{transform:scaleY(1)}46%{transform:scaleY(.12)}}
        @media(max-width:575px){.diary-entry-wrap{margin-bottom:1.15rem;padding:8px 5px 6px}.diary-entry-card{width:100%;max-width:960px;min-height:74px;padding:8px 31px 8px 76px;border-radius:42px}.diary-mascot{width:80px;height:80px;left:-5px;bottom:-2px}.diary-entry-title{font-size:.94rem}.diary-entry-desc{font-size:.54rem;max-width:205px}.diary-entry-eyebrow{font-size:.44rem}.diary-welcome-text{font-size:.54rem}.diary-entry-arrow{right:11px;bottom:10px}}
        @media(prefers-reduced-motion:reduce){.diary-mascot *,.diary-welcome-text{animation:none!important;opacity:1!important}.diary-entry-card{transition:none;}}

        /* --- DIARY OF GROWTH --- */
        .diary-shell{position:relative;background:linear-gradient(145deg,#fff 0%,#fffafd 55%,#faf5ff 100%);border:1px solid rgba(216,180,254,.55);border-radius:28px;padding:2rem;box-shadow:0 18px 45px rgba(126,34,206,.09);overflow:visible}
        .diary-tape{position:absolute;top:-10px;left:48px;width:90px;height:23px;background:rgba(244,114,182,.42);transform:rotate(-3deg);border-left:3px dashed #fff;border-right:3px dashed #fff}
        .diary-kicker{font-size:.66rem;letter-spacing:1.7px;font-weight:800;color:#b05acb}
        .diary-heading h2{font-size:2rem}
        .diary-period-controls{min-width:145px}
        .diary-control{border:1px solid #e9d5ff;border-radius:13px;background:#fff;max-width:160px;font-weight:700;color:#7e22ce}
        .diary-months{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:6px}
        .diary-month-btn{border:1px solid #eadcf7;background:#fff;color:#77538d;border-radius:11px;padding:9px 3px;font-size:.72rem;font-weight:700;transition:.2s}
        .diary-month-btn:hover,.diary-month-btn.active{background:linear-gradient(135deg,#9333ea,#d46ac2);border-color:transparent;color:#fff;box-shadow:0 5px 13px rgba(147,51,234,.18)}
        .diary-calendar-note{font-size:.75rem;color:#967da2}
        .diary-calendar-scroll{width:100%;overflow-x:auto;padding-bottom:7px;scrollbar-color:#d8b4fe #faf5ff;scrollbar-width:thin}
        .diary-calendar-scroll::-webkit-scrollbar{height:7px}
        .diary-calendar-scroll::-webkit-scrollbar-thumb{background:#d8b4fe;border-radius:20px}
        .diary-calendar-scroll::-webkit-scrollbar-track{background:#faf5ff;border-radius:20px}
        .diary-paper,.diary-progress-card{background:rgba(255,255,255,.92);border:1px solid #f0e6f7;border-radius:21px;padding:1.25rem;box-shadow:0 8px 22px rgba(88,28,135,.045)}
        .diary-weekday-head{display:grid;grid-template-columns: minmax(150px,190px) repeat(var(--diary-day-count,31),34px) 58px;min-width:max-content;gap:6px;align-items:center;padding:0 8px 10px;border-bottom:1px dashed #e9d5ff;color:#9b7aaa;font-size:.62rem;font-weight:800;text-align:center}
        .diary-weekday-head span:first-child{text-align:left}
        .diary-activity-row{display:grid;grid-template-columns:minmax(150px,190px) repeat(var(--diary-day-count,31),34px) 58px;min-width:max-content;gap:6px;align-items:center;padding:12px 8px;border-bottom:1px solid #f4edf8;animation:slideUpFade .25s ease}
        .diary-activity-name{min-width:0;font-size:.82rem;font-weight:700;color:#49345a;overflow-wrap:anywhere}
        .diary-activity-meta{font-size:.65rem;color:#a18aa9;font-weight:500;margin-top:2px}
        .diary-check{width:23px;height:23px;accent-color:#a855f7;cursor:pointer;justify-self:center}
        .diary-day-mobile{display:none}
        .diary-row-actions{display:flex;gap:2px;justify-content:flex-end}
        .diary-row-actions button{border:0;background:transparent;color:#a78bb7;padding:4px;font-size:.85rem}
        .diary-row-actions button:hover{color:#9333ea}
        .diary-empty-art{font-size:3rem;filter:drop-shadow(0 6px 8px rgba(168,85,247,.15))}
        .diary-save-note{font-size:.68rem;color:#9c83a8}
        .diary-progress-card{background:linear-gradient(160deg,#fff 0%,#fff7fc 100%);text-align:center}
        .diary-progress-card>.diary-kicker{display:block;text-align:left}
        .diary-progress-card h5{text-align:left}
        .diary-progress-card>p{text-align:left}
        .growth-flower-wrap{display:flex;justify-content:center;align-items:center;padding:17px 0 13px;}
        /* Grafik cincin progres bulanan dengan pusat persentase dan orbit dekoratif. */
        .growth-flower{--progress-angle:0deg;width:204px;height:204px;position:relative;border-radius:50%;display:flex;align-items:center;justify-content:center;background:conic-gradient(from -90deg,#c084fc 0deg,#ec4899 var(--progress-angle),#f2e8ff var(--progress-angle) 360deg);box-shadow:0 12px 30px rgba(168,85,247,.17),inset 0 0 0 1px rgba(255,255,255,.8);transition:background .45s ease,transform .35s ease;}
        .growth-flower::before{content:"";position:absolute;inset:16px;border-radius:50%;background:radial-gradient(circle at 35% 25%,#fff 0%,#fff9fd 58%,#f8f0ff 100%);box-shadow:inset 0 3px 12px rgba(147,51,234,.08);}
        .growth-flower::after{content:"✦　✧　✦";position:absolute;inset:-9px;border:1px dashed rgba(196,165,232,.65);border-radius:50%;display:flex;align-items:flex-start;justify-content:center;padding-top:0;color:#d38bc9;font-size:11px;letter-spacing:8px;pointer-events:none;}
        .flower-center{position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#7e22ce;line-height:1.05;}
        .flower-center strong{font-family:'Fredoka',sans-serif;font-size:2.35rem;font-weight:700;letter-spacing:-1px;}
        .flower-center small{font-size:.66rem;color:#a17eaa;margin-top:5px;font-weight:800;letter-spacing:1.1px;}
        .flower-center span{font-size:.72rem;color:#9b83a6;margin-top:5px;font-weight:700;}
        .diary-progress-track{height:11px;width:100%;overflow:hidden;border-radius:20px;background:#f0e7f7;box-shadow:inset 0 1px 3px rgba(88,28,135,.07);margin:2px 0 7px;}
        .diary-progress-bar{height:100%;width:0;border-radius:20px;background:linear-gradient(90deg,#c084fc,#ec4899);transition:width .5s cubic-bezier(.22,1,.36,1);box-shadow:0 2px 7px rgba(236,72,153,.22);}
        .diary-progress-scale{display:flex;justify-content:space-between;align-items:center;font-size:.65rem;color:#a18aa9;font-weight:700;}
        .diary-milestone-list{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:5px;margin-top:15px;}
        .diary-milestone-step{padding:8px 3px 7px;border-radius:12px;border:1px solid #eee3f6;background:#fff;color:#aa91b7;text-align:center;font-size:.62rem;font-weight:800;transition:all .25s ease;}
        .diary-milestone-step i{display:block;font-size:.9rem;margin-bottom:3px;}
        .diary-milestone-step.reached{color:#9333a8;border-color:#f2c5e2;background:linear-gradient(145deg,#fff0f7,#f5efff);box-shadow:0 4px 10px rgba(236,72,153,.08);transform:translateY(-2px);}
        .diary-milestone-step.unavailable{opacity:.38;}
        .diary-milestone-toast{margin:12px 0 2px;padding:11px 13px;border:1px solid #f5c2e7;border-radius:15px;background:linear-gradient(120deg,#fff0f7,#f5efff);color:#80508e;font-size:.75rem;line-height:1.5;text-align:left;animation:diaryMilestonePop .45s ease both}
        .diary-milestone-toast strong{display:block;color:#9333a8;font-size:.82rem;margin-bottom:2px}
        @keyframes diaryMilestonePop{0%{opacity:0;transform:translateY(8px) scale(.97)}100%{opacity:1;transform:translateY(0) scale(1)}}
        .growth-summary{display:flex;justify-content:center;gap:28px;margin-top:3px}
        .growth-summary div{display:flex;flex-direction:column}
        .growth-summary strong{font-family:'Fredoka',sans-serif;font-size:1.55rem;color:#7e22ce;line-height:1.1}
        .growth-summary span{font-size:.65rem;color:#9b83a6}
        .diary-progress-caption{font-size:.72rem;color:#8c6a9c;margin-top:12px;min-height:32px}
        .diary-mini-stats{border-top:1px dashed #eadcf7;padding-top:12px;display:flex;flex-direction:column;gap:9px;text-align:left}
        .diary-mini-stats div{display:grid;grid-template-columns:22px 1fr auto;align-items:center;gap:7px;font-size:.72rem;color:#927b9c}
        .diary-mini-stats i{color:#b46acb}.diary-mini-stats strong{color:#76518b}
        .diary-footer-note{text-align:center;font-size:.72rem;color:#a17eaa}
        @media(max-width:900px){.diary-months{grid-template-columns:repeat(6,minmax(0,1fr))}}
        @media(max-width:575px){.diary-shell{padding:1.25rem .85rem;border-radius:22px}.diary-heading h2{font-size:1.7rem}.diary-months{grid-template-columns:repeat(4,minmax(0,1fr))}.diary-paper,.diary-progress-card{padding:1rem}.diary-weekday-head{font-size:.58rem}.diary-weekday-head,.diary-activity-row{grid-template-columns:minmax(125px,145px) repeat(var(--diary-day-count,31),30px) 54px;gap:4px}.diary-activity-row{padding:11px 3px}.diary-activity-name{font-size:.7rem}.diary-check{width:18px;height:18px}.diary-day-mobile{display:block;font-size:.55rem;color:#aa92b3;text-align:center}.diary-row-actions button{font-size:.75rem;padding:2px}.growth-flower{transform:scale(.9);margin:-8px 0}.diary-milestone-list{gap:4px}.diary-milestone-step{font-size:.56rem;padding:7px 2px}}

        .detox-overlay {
            position: fixed; inset: 0;
            background: radial-gradient(circle at center, #1e112a 0%, #0f172a 100%);
            z-index: 9999; display: none;
            flex-direction: column; align-items: center; justify-content: center;
            text-align: center; backdrop-filter: blur(8px);
        }

        .detox-countdown {
            font-size: 4.5rem; font-weight: 700; color: #e9d5ff;
            text-shadow: 0 0 20px rgba(216, 180, 254, 0.5); font-family: monospace;
        }

        .btn-detox-option {
            background: rgba(255, 255, 255, 0.85);
            border: 2px solid var(--purple-light);
            color: #7e22ce;
            border-radius: 1rem;
            padding: 0.8rem 1.2rem;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .btn-detox-option:hover {
            background: var(--purple-main);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px var(--purple-glow);
        }
    </style>
</head>
<body>

    <div class="container py-4" style="max-width: 1050px;">
        <main>
            <!-- HEADER -->
            <div class="text-center mb-4">
                <span class="badge bg-purple-subtle text-purple rounded-pill px-3 py-1.5 font-cute mb-2 fs-7">
                    <i class="bi bi-stars me-1"></i> Self Care Corner
                </span>
                <h1 class="font-latin text-purple display-4 fw-bold mb-1" style="text-shadow: 0 2px 10px rgba(147, 51, 234, 0.15);">
                    Ruang Teduh & Refleksi Puan
                </h1>
                <p class="text-muted small font-header">Tempat terbaik untuk jeda sejenak, merawat pikiran, dan menyayangi dirimu.</p>
            </div>

            <!-- BANNER WARM WELCOME -->
            <div class="warm-welcome-card mb-4 text-center text-md-start">
                <div class="d-flex flex-column flex-md-row align-items-center gap-3">
                    <div class="fs-1 text-purple">🌸</div>
                    <div>
                        <h6 class="fw-bold text-dark font-cute mb-1 fs-6">Halo, Jiwa Hangat! Terima Kasih Sudah Berjuang Hari Ini ✨</h6>
                        <p class="text-muted small mb-0">
                            Tidak apa-apa untuk merasa lelah, tidak apa-apa untuk melangkah perlahan. Di sini, kamu boleh melepaskan semua beban tanpa perlu berpura-pura kuat. Pilih aktivitas yang paling dibutuhkan hatimu saat ini, ya.
                        </p>
                    </div>
                </div>
            </div>

            <!-- CARD PANTAU KONSISTENSI: KARTU MINI DENGAN MASKOT BERUANG -->
            <div class="diary-entry-wrap">
                <button type="button" class="diary-entry-card" onclick="openSelfCareView('viewDiaryGrowth')" aria-label="Buka Pantau Konsistensi">
                    <svg class="diary-mascot" viewBox="0 0 110 110" role="img" aria-label="Beruang kecil lucu melambaikan tangan">
                        <g class="bear-body">
                            <!-- Badan mungil -->
                            <ellipse cx="53" cy="91" rx="25" ry="7" fill="#d9c8e9" opacity=".35"/>
                            <ellipse cx="53" cy="76" rx="23" ry="25" fill="#bd865f" stroke="#986344" stroke-width="1.8"/>
                            <ellipse cx="53" cy="79" rx="13" ry="16" fill="#f7dfc8"/>
                            <!-- Telinga bulat -->
                            <circle cx="33" cy="28" r="12" fill="#bd865f" stroke="#986344" stroke-width="1.8"/>
                            <circle cx="73" cy="28" r="12" fill="#bd865f" stroke="#986344" stroke-width="1.8"/>
                            <circle cx="33" cy="28" r="6" fill="#efb8ad"/>
                            <circle cx="73" cy="28" r="6" fill="#efb8ad"/>
                            <!-- Kepala -->
                            <ellipse cx="53" cy="49" rx="30" ry="27" fill="#c9946d" stroke="#986344" stroke-width="1.8"/>
                            <ellipse cx="53" cy="57" rx="15" ry="10" fill="#f8e5d2"/>
                            <!-- Mata dan moncong -->
                            <g class="bear-eyes" fill="#513b35">
                                <ellipse cx="42" cy="47" rx="2.3" ry="3.3"/>
                                <ellipse cx="64" cy="47" rx="2.3" ry="3.3"/>
                            </g>
                            <ellipse cx="53" cy="54" rx="3.2" ry="2.4" fill="#65443c"/>
                            <path d="M53 57 Q49 62 45 58 M53 57 Q57 62 61 58" fill="none" stroke="#80564b" stroke-width="1.5" stroke-linecap="round"/>
                            <ellipse cx="34" cy="55" rx="5" ry="3" fill="#f2a9a9" opacity=".65"/>
                            <ellipse cx="72" cy="55" rx="5" ry="3" fill="#f2a9a9" opacity=".65"/>
                            <!-- Tangan kiri melambai, bentuk paw sederhana -->
                            <g class="bear-wave">
                                <path d="M30 69 Q22 67 19 58" fill="none" stroke="#986344" stroke-width="7" stroke-linecap="round"/>
                                <circle cx="18" cy="55" r="6.5" fill="#c9946d" stroke="#986344" stroke-width="1.5"/>
                                <circle cx="15.5" cy="52" r="1.5" fill="#f8e5d2"/>
                                <circle cx="20.5" cy="51.5" r="1.5" fill="#f8e5d2"/>
                            </g>
                            <!-- Paw kecil di depan badan -->
                            <ellipse cx="39" cy="88" rx="8" ry="5.5" fill="#d6a47e" stroke="#986344" stroke-width="1.2"/>
                            <ellipse cx="67" cy="88" rx="8" ry="5.5" fill="#d6a47e" stroke="#986344" stroke-width="1.2"/>
                        </g>
                    </svg>
                    <span class="diary-entry-copy">
                        <span class="diary-entry-eyebrow">LITTLE STEPS, BIG GROWTH</span>
                        <span class="diary-entry-title">Pantau Konsistensi ✨</span>
                        <span class="diary-entry-desc">Rayakan setiap langkah kecil dan lihat kebiasaan baikmu bertumbuh.</span>
                        <span class="diary-welcome-text">Yuk, mulai hari baikmu! 💗</span>
                    </span>
                    <span class="diary-entry-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                </button>
            </div>

            <!-- MENU GRID -->
            <div id="mainMenuGrid" class="transition-anim">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card-feature" onclick="openSelfCareView('viewPernapasan')">
                            <div class="d-flex align-items-center gap-3.5 w-100">
                                <div class="card-icon-box"><i class="bi bi-wind fs-2"></i></div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1 font-cute">Pernapasan 4-7-8</h5>
                                    <p class="text-muted small mb-0">Rilekskan pikiran, urai kecemasan, dan temukan ketenangan batin lewat ritme napas yang lembut.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card-feature" onclick="openSelfCareView('viewStretching')">
                            <div class="d-flex align-items-center gap-3.5 w-100">
                                <div class="card-icon-box"><i class="bi bi-activity fs-2"></i></div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1 font-cute">Peregangan Tubuh</h5>
                                    <p class="text-muted small mb-0">Lepaskan ketegangan otot leher, punggung, dan bahu setelah beraktivitas seharian penuh.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card-feature" onclick="openSelfCareView('viewK10')">
                            <div class="d-flex align-items-center gap-3.5 w-100">
                                <div class="card-icon-box"><i class="bi bi-clipboard2-pulse fs-2"></i></div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1 font-cute">Evaluasi Batin (K10)</h5>
                                    <p class="text-muted small mb-0">Jawab 10 refleksi singkat untuk mengenali dan merawat tingkat kelelahan emosionalmu.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card-feature" onclick="bukaModalDetox()">
                            <div class="d-flex align-items-center gap-3.5 w-100">
                                <div class="card-icon-box"><i class="bi bi-moon-stars fs-2"></i></div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1 font-cute">Digital Detox</h5>
                                    <p class="text-muted small mb-0">Istirahatkan matamu sejenak dari riuk pikuk layar dan nikmati hening yang menenangkan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONTAINER DETAIL FITUR -->
            <div id="selfCareDetailContainer" class="d-none mt-3">
                
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 mb-3 shadow-sm font-cute text-muted" onclick="closeSelfCareView()">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu Utama
                </button>

                <!-- DISPLAY 1: PERNAPASAN -->
                <div id="viewPernapasan" class="view-panel d-none">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white text-center panel-transition-enter">
                        <h4 class="fw-bold text-purple font-cute mb-1">🧘‍♀️ Relaksasi Napas 4-7-8</h4>
                        <p class="text-muted small mb-4" id="subInstruksi">Tarik napas 4 detik, tahan 7 detik, lalu hembuskan 8 detik.</p>
                        
                        <div class="my-4 py-2">
                            <div class="breathing-wrapper">
                                <div class="breathing-glow-ring"></div>
                                <div id="circleNapas" class="breathing-circle font-cute">Siap</div>
                            </div>
                        </div>

                        <h5 id="instruksiNapas" class="fw-bold text-dark font-cute mt-3 mb-4">Mulai Saat Kamu Siap</h5>

                        <div>
                            <button id="btnNapas" class="btn btn-purple px-4 py-2.5 fw-semibold font-cute" onclick="toggleSiklusNapas()">
                                <i class="bi bi-play-circle me-1"></i> Mulai Atur Napas
                            </button>
                        </div>
                    </div>
                </div>

                <!-- DISPLAY 2: STRETCHING & WORKOUT -->
                <div id="viewStretching" class="view-panel d-none">
                    <div id="stretchingMainContent" class="card border-0 shadow-sm rounded-4 p-4 bg-white panel-transition-enter">
                        <ul class="nav nav-pills mb-4 justify-content-center gap-2" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active rounded-pill px-4 py-2 font-cute" id="pills-stretch-tab" data-bs-toggle="pill" data-bs-target="#pills-stretch" type="button">🧘‍♀️ Peregangan Ringan</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link rounded-pill px-4 py-2 font-cute" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button">🏠 Workout Rumah</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link rounded-pill px-4 py-2 font-cute" id="pills-gym-tab" data-bs-toggle="pill" data-bs-target="#pills-gym" type="button">🏋️‍♀️ Gym & Fitness</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="pills-tabContent">
                            <!-- TAB 1: PEREGANGAN RINGAN -->
                            <div class="tab-pane fade show active" id="pills-stretch">
                                <div class="alert alert-borderless bg-purple-subtle text-purple rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
                                    <div class="fs-3"><i class="bi bi-info-circle-fill"></i></div>
                                    <div>
                                        <h6 class="fw-bold font-cute mb-1">Tips Peregangan Ringan</h6>
                                        <p class="mb-0 small opacity-85">Lakukan gerakan secara perlahan tanpa dipaksa. Bernapaslah teratur dan nikmati setiap sensasi kelegaannya.</p>
                                    </div>
                                </div>

                                <!-- Kontainer Baris Layout Samping untuk Peregangan -->
                                <div class="d-flex flex-column gap-3" id="stretchingCardsContainer"></div>
                            </div>

                            <!-- TAB 2: WORKOUT RUMAH -->
                            <div class="tab-pane fade" id="pills-home">
                                <div class="alert alert-borderless bg-purple-subtle text-purple rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
                                    <div class="fs-3"><i class="bi bi-house-heart-fill"></i></div>
                                    <div>
                                        <h6 class="fw-bold font-cute mb-1">Tips Workout di Rumah</h6>
                                        <p class="mb-0 small opacity-85">Lakukan pemanasan singkat sebelum mulai. Sesuaikan jumlah repetisi dengan kemampuan tubuhmu dan jangan lupa minum air putih.</p>
                                    </div>
                                </div>
                                
                                <!-- Kontainer Baris Layout Samping untuk Workout -->
                                <div class="d-flex flex-column gap-3" id="workoutCardsContainer"></div>
                            </div>

                            <!-- TAB 3: GYM & FITNESS -->
                            <div class="tab-pane fade" id="pills-gym">
                                <div class="alert alert-borderless bg-purple-subtle text-purple rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
                                    <div class="fs-3"><i class="bi bi-lightning-charge-fill"></i></div>
                                    <div>
                                        <h6 class="fw-bold font-cute mb-1">Tips Gym & Fitness Puan</h6>
                                        <p class="mb-0 small opacity-85">Pilih beban yang nyaman dan gunakan teknik dasar yang tepat. Istirahat 60-90 detik antar set agar otot pulih optimal.</p>
                                    </div>
                                </div>

                                <!-- Kontainer Baris Layout Samping untuk Gym -->
                                <div class="d-flex flex-column gap-3" id="gymCardsContainer"></div>
                            </div>
                        </div>
                    </div>


                </div>

                <!-- DISPLAY 3: EVALUASI K10 -->
                <div id="viewK10" class="view-panel d-none">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white panel-transition-enter">
                        <div class="border-bottom pb-2.5 mb-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold text-dark mb-0 font-cute fs-6" id="k10TitleHeader">
                                    <i class="bi bi-clipboard2-pulse text-purple me-1.5"></i>Evaluasi Batin Resmi (Kessler-10)
                                </h6>
                                <span class="text-muted" style="font-size: 0.75rem;" id="k10DateBadge">10 Pertanyaan Refleksi Batin</span>
                            </div>
                            <span class="badge bg-purple-subtle text-purple rounded-pill px-3 py-1 font-cute" style="font-size: 0.7rem;" id="k10SetBadge">Set Soal #1</span>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-7">
                                <form id="formK10">
                                    <div id="k10QuestionsContainer" class="d-flex flex-column gap-2" style="max-height: 400px; overflow-y: auto; padding-right: 6px;">
                                    </div>
                                </form>
                                <button type="button" class="btn btn-purple w-100 py-2.5 mt-3 fw-semibold font-cute" onclick="prosesK10()">
                                    <i class="bi bi-calculator me-1"></i> Hitung Tingkat Kelelahan
                                </button>
                            </div>

                            <div class="col-lg-5 text-center d-flex flex-column align-items-center justify-content-center border-start ps-lg-4">
                                <div id="k10Placeholder" class="p-3">
                                    <i class="bi bi-heart-pulse text-purple fs-1 opacity-50 mb-2 d-inline-block"></i>
                                    <p class="text-muted small mb-0" style="font-size: 0.78rem;">Jawab 10 pertanyaan di samping untuk kalkulasi tingkat kelelahan emosionalmu secara objektif.</p>
                                </div>
                                <div id="k10Result" class="d-none w-100 p-3 bg-purple-subtle rounded-4 border">
                                    <span class="text-muted small font-cute">Skor Total Kelelahan</span>
                                    <h1 class="fw-bold text-purple display-5 mb-0" id="k10Score">0</h1>
                                    <h6 class="fw-bold mb-1 font-cute" id="k10Status" style="font-size: 0.9rem;">Status</h6>
                                    <p class="text-muted mb-3 px-1" id="k10Desc" style="font-size: 0.75rem;">-</p>
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 font-cute bg-white" onclick="resetK10()" style="font-size: 0.75rem;">
                                        <i class="bi bi-arrow-repeat me-1"></i> Lanjut ke Set Soal Berikutnya 🔄
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DISPLAY 4: DIARY OF GROWTH (HALAMAN TERPISAH) -->
                <div id="viewDiaryGrowth" class="view-panel d-none">
                                <section class="mt-0 mb-5" id="diaryOfGrowth">
                <div class="diary-shell">
                    <div class="diary-tape"></div>
                    <div class="diary-heading d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div>
                            <span class="diary-kicker"><i class="bi bi-stars me-1"></i> YOUR CONSISTENCY TRACKER</span>
                            <h2 class="font-cute text-purple fw-bold mb-1 mt-2">Pantau Konsistensi <span>✨</span></h2>
                            <p class="text-muted small mb-0">Pilih target kecilmu, lalu tandai tanggal saat kamu berhasil melakukannya. Tidak perlu sempurna, yang penting terus bertumbuh.</p>
                        </div>
                        <div class="diary-period-controls">
                            <label for="diaryYear" class="form-label small fw-bold mb-1">Tahun</label>
                            <input type="number" class="form-control diary-control" id="diaryYear" min="2000" max="2100" step="1" aria-label="Pilih tahun">
                        </div>
                    </div>

                    <div class="diary-months mt-4" id="diaryMonthButtons" aria-label="Pilih bulan"></div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-2">
                        <span class="small text-muted fw-semibold">Kalender konsistensi bulanan</span>
                        <span class="diary-calendar-note"><i class="bi bi-info-circle me-1"></i>Geser ke samping untuk melihat semua tanggal</span>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-lg-8">
                            <div class="diary-paper h-100">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                    <div>
                                        <span class="diary-kicker">MY LITTLE PROMISES</span>
                                        <h5 class="font-cute fw-bold mb-0 mt-1" id="diaryPeriodTitle">Aktivitas Bulanan</h5>
                                    </div>
                                    <button type="button" class="btn btn-purple rounded-pill px-3 py-2 btn-sm" id="diaryAddBtn"><i class="bi bi-plus-lg me-1"></i> Tambah Target</button>
                                </div>
                                <div class="diary-calendar-scroll">
                                    <div class="diary-weekday-head" id="diaryWeekdayHead"></div>
                                    <div id="diaryActivityList"></div>
                                </div>
                                <div class="diary-empty text-center py-5" id="diaryEmptyState">
                                    <div class="diary-empty-art">🌱</div>
                                    <h6 class="font-cute fw-bold text-purple mt-2">Mulai dari hal yang berarti untukmu</h6>
                                    <p class="small text-muted mb-3">Belum ada target. Tambahkan kebiasaan kecil yang ingin kamu jaga konsistensinya.</p>
                                    <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm px-3" id="diaryEmptyAddBtn"><i class="bi bi-plus-lg me-1"></i> Tambah target pertamamu</button>
                                </div>
                                <p class="diary-save-note mt-3 mb-0"><i class="bi bi-cloud-check me-1"></i> Perubahan tersimpan otomatis di browser ini.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="diary-progress-card h-100">
                                <span class="diary-kicker">YOUR CONSISTENCY GARDEN</span>
                                <h5 class="font-cute fw-bold mt-1 mb-0">Kebun progresmu 🌼</h5>
                                <p class="small text-muted mb-2">Setiap centang adalah satu langkah kecil selama sebulan.</p>
                                <div class="growth-flower-wrap">
                                    <div class="growth-flower" id="growthFlower" aria-label="Visualisasi progres bulanan">
                                        <span class="flower-center">
                                            <strong id="diaryRingPercent">0%</strong>
                                            <small>TERCAPAI</small>
                                            <span id="diaryRingCount">0/31 hari</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="diary-progress-track" role="progressbar" aria-label="Progres konsistensi bulanan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="diaryProgressTrack">
                                    <div class="diary-progress-bar" id="diaryProgressBar"></div>
                                </div>
                                <div class="diary-progress-scale"><span>Awal perjalanan</span><strong id="diaryProgressPercent">0% bulan ini</strong><span>Terus bertumbuh</span></div>
                                <div class="diary-milestone-list" aria-label="Pencapaian konsistensi">
                                    <div class="diary-milestone-step" data-milestone="10"><i class="bi bi-stars"></i>10 hari</div>
                                    <div class="diary-milestone-step" data-milestone="20"><i class="bi bi-heart-fill"></i>20 hari</div>
                                    <div class="diary-milestone-step" data-milestone="30"><i class="bi bi-award-fill"></i>30 hari</div>
                                    <div class="diary-milestone-step" data-milestone="31"><i class="bi bi-trophy-fill"></i>31 hari</div>
                                </div>
                                <div class="growth-summary mt-3">
                                    <div><strong id="diaryDoneCount">0</strong><span>selesai</span></div>
                                    <div><strong id="diaryTotalCount">0</strong><span>target ceklis</span></div>
                                </div>
                                <div class="diary-progress-caption" id="diaryProgressCaption">Tambahkan aktivitas untuk mulai menumbuhkan kebunmu.</div>
                                <div class="diary-milestone-toast d-none" id="diaryMilestoneToast" role="status" aria-live="polite"></div>
                                <div class="diary-mini-stats mt-3">
                                    <div><i class="bi bi-calendar-heart"></i><span>Tanggal konsisten</span><strong id="diaryActiveDays">0/0</strong></div>
                                    <div><i class="bi bi-flower1"></i><span>Target dibuat</span><strong id="diaryGoalCount">0</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="diary-footer-note mt-3"><i class="bi bi-heart-fill me-1"></i> Tidak harus sempurna setiap hari. Konsistensi kecil tetap sebuah kemajuan.</div>
                </div>
            </section>
                </div>

            </div>



        </main>
    </div>

    <!-- MODAL PILIHAN DURASI DIGITAL DETOX -->
    <div class="modal fade" id="modalDetoxOption" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 p-2">
                <div class="modal-header border-0 text-center flex-column pb-0">
                    <div class="fs-1 text-purple mb-1">🌙</div>
                    <h5 class="modal-title fw-bold font-cute text-purple">Pilih Durasi Digital Detox</h5>
                    <p class="text-muted small mb-0 font-header">Berapa lama kamu ingin mengistirahatkan pikiran dari layar?</p>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <button class="btn btn-detox-option font-cute w-100" onclick="pilihDurasiDetox(1)">
                                <i class="bi bi-clock me-1"></i> 1 Menit
                            </button>
                        </div>
                        <div class="col-6 col-md-4">
                            <button class="btn btn-detox-option font-cute w-100" onclick="pilihDurasiDetox(3)">
                                <i class="bi bi-clock me-1"></i> 3 Menit
                            </button>
                        </div>
                        <div class="col-6 col-md-4">
                            <button class="btn btn-detox-option font-cute w-100" onclick="pilihDurasiDetox(5)">
                                <i class="bi bi-clock me-1"></i> 5 Menit
                            </button>
                        </div>
                        <div class="col-6 col-md-6">
                            <button class="btn btn-detox-option font-cute w-100" onclick="pilihDurasiDetox(10)">
                                <i class="bi bi-clock me-1"></i> 10 Menit
                            </button>
                        </div>
                        <div class="col-6 col-md-6">
                            <button class="btn btn-detox-option font-cute w-100" onclick="pilihDurasiDetox(15)">
                                <i class="bi bi-clock me-1"></i> 15 Menit
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-4 font-cute" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- OVERLAY DETOX -->
    <div class="detox-overlay" id="overlayDetox">
        <i class="bi bi-moon-stars mb-3" style="font-size: 3.5rem; color: #d8b4fe;"></i>
        <h3 class="fw-bold text-white mb-2 font-cute">Digital Detox Berjalan... ✨</h3>
        <p class="text-white-50 px-3 mb-4 small" style="max-width: 420px; font-size: 0.85rem;">Tutup matamu, atur napas perlahan, dan istirahatkan pikiranmu sejenak dari riuk pikuk layar.</p>
        <div class="detox-countdown mb-4" id="hitungMundurDetox">00:00</div>
        <button class="btn btn-sm btn-outline-light rounded-pill px-4 py-1.5 opacity-75 font-cute" onclick="hentikanDigitalDetox()" style="font-size: 0.8rem;">Hentikan Paksa</button>
    </div>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // --- NAVIGASI PANELS ---
        function openSelfCareView(viewId) {
            const grid = document.getElementById('mainMenuGrid');
            const container = document.getElementById('selfCareDetailContainer');
            const diaryEntry = document.querySelector('.diary-entry-wrap');

            grid.classList.add('d-none');
            if (diaryEntry) diaryEntry.classList.add('d-none');
            container.classList.remove('d-none');

            const panels = container.querySelectorAll('.view-panel');
            panels.forEach(panel => panel.classList.add('d-none'));

            const activePanel = document.getElementById(viewId);
            if (activePanel) {
                activePanel.classList.remove('d-none');
                activePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function closeSelfCareView() {
            const grid = document.getElementById('mainMenuGrid');
            const container = document.getElementById('selfCareDetailContainer');
            const diaryEntry = document.querySelector('.diary-entry-wrap');

            const activePanels = container.querySelectorAll('.view-panel');
            activePanels.forEach(panel => panel.classList.add('d-none'));

            container.classList.add('d-none');
            grid.classList.remove('d-none');
            if (diaryEntry) diaryEntry.classList.remove('d-none');

            if (isNapasRunning) toggleSiklusNapas();
        }

        // --- ATUR NAPAS ---
        let intervalNapas;
        let isNapasRunning = false;

        function toggleSiklusNapas() {
            const btn = document.getElementById('btnNapas');
            const lingkaran = document.getElementById('circleNapas');
            const instruksi = document.getElementById('instruksiNapas');
            const subInstruksi = document.getElementById('subInstruksi');

            if (isNapasRunning) {
                clearInterval(intervalNapas);
                isNapasRunning = false;
                btn.innerHTML = '<i class="bi bi-play-circle me-1"></i> Mulai Atur Napas';
                btn.className = "btn btn-purple px-4 py-2.5 fw-semibold font-cute";
                lingkaran.style.transform = "scale(1)";
                lingkaran.innerText = "Siap";
                instruksi.innerText = "Mulai Saat Kamu Siap";
                subInstruksi.innerText = "Tarik napas 4 detik, tahan 7 detik, lalu hembuskan 8 detik.";
            } else {
                isNapasRunning = true;
                btn.innerText = "Hentikan Latihan";
                btn.className = "btn btn-outline-secondary px-4 py-2 fw-semibold rounded-pill font-cute";
                jalankanSiklusNapas(lingkaran, instruksi, subInstruksi);
            }
        }

        function jalankanSiklusNapas(lingkaran, instruksi, subInstruksi) {
            let tahap = 0; 
            let detik = 4;

            const siklus = () => {
                if (detik > 0) {
                    if (tahap === 0) {
                        lingkaran.style.transform = "scale(1.22)";
                        lingkaran.innerText = detik;
                        instruksi.innerText = "Tarik Napas 🌸";
                        subInstruksi.innerText = "Hirup udara perlahan dan dalam melalui hidungmu.";
                    } else if (tahap === 1) {
                        lingkaran.style.transform = "scale(1.22)";
                        lingkaran.innerText = detik;
                        instruksi.innerText = "Tahan Napas 🧘‍♀️";
                        subInstruksi.innerText = "Tahan dan rasakan ketenangan meresap ke tubuh.";
                    } else if (tahap === 2) {
                        lingkaran.style.transform = "scale(0.95)";
                        lingkaran.innerText = detik;
                        instruksi.innerText = "Hembuskan 💨";
                        subInstruksi.innerText = "Lepaskan seluruh beban dan ketegangan perlahan.";
                    }
                    detik--;
                } else {
                    tahap = (tahap + 1) % 3;
                    if (tahap === 0) detik = 4;
                    if (tahap === 1) detik = 7;
                    if (tahap === 2) detik = 8;
                }
            };

            siklus();
            intervalNapas = setInterval(siklus, 1000);
        }

        // --- DATA PEREGANGAN RINGAN ---
        const stretchExercises = [
            {
                nama: "Butterfly Stretch",
                durasi: "30 detik",
                gambar: "auth/uploads_pergerakan/butterflystretch.jpg",
                deskripsi: "Membuka paha bagian dalam dan melemaskan sendi pinggul.",
                langkah: [
                    "Duduk tegak dengan kedua telapak kaki saling menempel.",
                    "Pegang kedua kaki atau pergelangan kaki dengan tangan.",
                    "Dorong kedua lutut perlahan ke arah bawah.",
                    "Pertahankan punggung tetap tegak dan tahan posisi selama 30 detik."
                ]
            },
            {
                nama: "Cat-Cow Stretch",
                durasi: "8-10 Siklus",
                gambar: "auth/uploads_pergerakan/catcowstretch.jpg",
                deskripsi: "Melenturkan seluruh ruas tulang belakang dan fleksibilitas tubuh.",
                langkah: [
                    "Posisikan tubuh merangkak dengan tangan di bawah bahu dan lutut di bawah pinggul.",
                    "Cow: lengkungkan punggung ke bawah, angkat dada dan kepala perlahan.",
                    "Cat: bulatkan punggung ke atas sambil menundukkan kepala.",
                    "Lakukan gerakan secara perlahan dan bergantian sebanyak 8–10 kali."
                ]
            },
            {
                nama: "Bent Over Twist",
                durasi: "20-30 detik",
                gambar: "auth/uploads_pergerakan/Bentovertwist.jpg",
                deskripsi: "Membuka area dada dan memperbaiki postur tubuh bungkuk.",
                langkah: [
                    "Berdiri dengan kedua kaki sedikit terbuka.",
                    "Bungkukkan badan ke depan dan biarkan tangan menyentuh atau mendekati lantai.",
                    "Angkat satu tangan ke atas sambil memutar badan ke sisi tersebut.",
                    "Kembali ke posisi awal dan lakukan pada sisi lainnya secara bergantian."
                ]
            },
            {
                nama: "Cross Body Stretch",
                durasi: "20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/crosbodystretch.jpg",
                deskripsi: "Merilekskan otot bahu luar dan dada atas bagian samping.",
                langkah: [
                    "Luruskan tangan kanan melintasi dada ke arah kiri.",
                    "Kunci dan tarik lengan dengan tangan kiri mendekati dada.",
                    "Tahan, lalu lakukan secara bergantian pada lengan kiri."
                ]
            },
            {
                nama: "Hamstring Stretch",
                durasi: "20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/hamstringstretch.jpg",
                deskripsi: "Merenggangkan paha bagian belakang agar kaki terasa ringan.",
                langkah: [
                    "Berbaring telentang dengan kedua kaki lurus.",
                    "Angkat salah satu kaki ke atas.",
                    "Pegang bagian belakang paha atau betis dengan kedua tangan.",
                    "Tarik perlahan ke arah tubuh dan tahan, lalu ganti kaki."
                ]
            },
            {
                nama: "Hip Flexor Stretch",
                durasi: "20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/hipflexorstretch.jpg",
                deskripsi: "Merenggangkan pangkal paha kaku akibat terlalu lama duduk.",
                langkah: [
                    "Tekuk satu kaki ke depan 90°, tumpukan lutut satunya di lantai.",
                    "Dorong pinggul perlahan ke depan hingga terasa regangan.",
                    "Jaga tubuh tetap tegak, lalu bergantian kaki."
                ]
            },
            {
                nama: "Neck Tilt",
                durasi: "15-20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/necktiltt.jpg",
                deskripsi: "Merenggangkan otot leher kaku akibat menatap layar lama.",
                langkah: [
                    "Berdiri atau duduk dengan posisi tubuh tegak dan rileks.",
                    "Miringkan kepala secara perlahan ke arah bahu kanan.",
                    "Tahan posisi selama beberapa detik tanpa mengangkat bahu.",
                    "Kembali ke tengah dan ulangi gerakan ke sisi kiri."
                ]
            },
            {
                nama: "Seated Spinal Twist",
                durasi: "20-30 dtk / sisi",
                gambar: "auth/uploads_pergerakan/seatedspinaltwist.jpg",
                deskripsi: "Melepaskan ketegangan tulang belakang dan otot punggung.",
                langkah: [
                    "Duduk tegak dengan posisi kaki menyilang.",
                    "Letakkan tangan kanan pada lutut kiri sebagai tumpuan.",
                    "Putar badan perlahan ke arah kiri sambil menjaga posisi tetap tegak.",
                    "Tahan beberapa detik, kemudian kembali dan lakukan pada sisi lainnya."
                ]
            },
            {
                nama: "Shoulder Roll",
                durasi: "10x Putaran",
                gambar: "auth/uploads_pergerakan/ShoulderRoll.jpg",
                deskripsi: "Melancarkan sirkulasi darah pada area bahu dan belikat.",
                langkah: [
                    "Berdiri tegak dengan kedua tangan rileks di samping tubuh.",
                    "Putar bahu ke belakang sebanyak 10 kali dengan gerakan terkontrol.",
                    "Setelah itu, ulangi 10 kali putaran ke arah depan."
                ]
            },
            {
                nama: "Side Body Stretch",
                durasi: "15-20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/SideBodyStretch.jpg",
                deskripsi: "Merenggangkan otot pinggang dan rusuk samping.",
                langkah: [
                    "Berdiri tegak dengan kedua kaki sedikit terbuka.",
                    "Angkat tangan kanan ke atas kepala.",
                    "Miringkan tubuh perlahan ke arah kiri hingga sisi kanan terasa meregang.",
                    "Tahan 15–20 detik, lalu kembali ke posisi awal dan ganti sisi."
                ]
            },
            {
                nama: "Triceps Stretch",
                durasi: "15-20 dtk / sisi",
                gambar: "auth/uploads_pergerakan/TricepsStretch.jpg",
                deskripsi: "Melepaskan pegal pada lengan atas bagian belakang dan bahu.",
                langkah: [
                    "Berdiri tegak dan angkat tangan kanan ke atas kepala.",
                    "Tekuk siku sehingga tangan berada di belakang kepala.",
                    "Gunakan tangan kiri untuk menarik siku kanan perlahan ke arah kepala.",
                    "Tahan 15–20 detik, kemudian lakukan pada sisi lainnya."
                ]
            }
        ];

        // --- DATA 10 WORKOUT DI RUMAH ---
        const workoutExercises = [
            {
                nama: "Jumping Jacks",
                durasi: "30-45 Detik",
                gambar: "auth/uploads_pergerakan/JumpingJacks.jpg",
                deskripsi: "Latihan kardio ringan untuk memicu detak jantung dan membakar kalori.",
                langkah: [
                    "Berdiri tegak dengan kaki rapat dan tangan di samping tubuh.",
                    "Lompat sambil membuka kaki selebar bahu dan menepukkan kedua tangan di atas kepala.",
                    "Lompat kembali ke posisi awal secara berirama.",
                    "Ulangi gerakan dengan irama yang stabil selama 30-45 detik."
                ]
            },
            {
                nama: "Bodyweight Squats",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/BodyweightSquats.jpg",
                deskripsi: "Membentuk dan memperkuat otot paha, bokong, serta panggul.",
                langkah: [
                    "Berdiri tegak dengan kaki dibuka selebar bahu.",
                    "Turunkan pinggul ke bawah seperti hendak duduk di kursi.",
                    "Pastikan dada tetap tegak dan lutut tidak melebihi ujung jari kaki.",
                    "Dorong tubuh kembali ke posisi berdiri mengandalkan tumit."
                ]
            },
            {
                nama: "Push-Up (Knee / Standard)",
                durasi: "8-12 Repetisi",
                gambar: "auth/uploads_pergerakan/Push-Up.jpg",
                deskripsi: "Melatih kekuatan otot dada, bahu, dan lengan atas (triceps).",
                langkah: [
                    "Posisikan tubuh tengkurap bertumpu pada telapak tangan dan jari kaki (atau lutut).",
                    "Jaga tubuh tetap lurus dari kepala hingga tumit/lutut.",
                    "Turunkan dada perlahan hingga mendekati lantai dengan menekuk siku.",
                    "Dorong tubuh kembali ke atas hingga lengan lurus."
                ]
            },
            {
                nama: "Plank Hold",
                durasi: "30-60 Detik",
                gambar: "auth/uploads_pergerakan/PlankHold.jpg",
                deskripsi: "Memperkuat otot inti (perut), punggung bawah, dan stabilitas tubuh.",
                langkah: [
                    "Posisikan tubuh menghadap lantai bertumpu pada lengan bawah dan jari kaki.",
                    "Pastikan posisi siku berada tepat di bawah bahu.",
                    "Kencangkan otot perut dan jaga tubuh membentuk garis lurus dari kepala ke tumit.",
                    "Tahan posisi ini tanpa menurunkan atau menaikkan pinggul."
                ]
            },
            {
                nama: "High Knees",
                durasi: "30 Detik",
                gambar: "auth/uploads_pergerakan/HighKnees.jpg",
                deskripsi: "Meningkatkan stamina, koordinasi tubuh, dan pembakaran lemak.",
                langkah: [
                    "Berdiri tegak dengan kaki dibuka selebar pinggul.",
                    "Lari di tempat sambil mengangkat lutut kanan setinggi pinggang.",
                    "Ganti dengan lutut kiri secara cepat bergantian.",
                    "Jaga posisi dada tetap tegak dan ayunkan lengan secara alami."
                ]
            },
            {
                nama: "Glute Bridges",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/GluteBridges.jpg",
                deskripsi: "Mengencangkan otot bokong (glutes) dan meredakan pegal punggung bawah.",
                langkah: [
                    "Berbaring telentang dengan lutut ditekuk dan telapak kaki menapak di lantai.",
                    "Letakkan kedua tangan rileks di samping tubuh.",
                    "Angkat pinggul ke atas hingga tubuh membentuk garis lurus dari bahu ke lutut.",
                    "Tahan 1-2 detik di atas sambil mengencangkan bokong, lalu turunkan perlahan."
                ]
            },
            {
                nama: "Mountain Climbers",
                durasi: "30 Detik",
                gambar: "auth/uploads_pergerakan/MountainClimbers.jpg",
                deskripsi: "Latihan kardio intensif yang melatih otot perut dan bahu sekaligus.",
                langkah: [
                    "Mulai dengan posisi plank lurus (telapak tangan di lantai).",
                    "Tarik lutut kanan ke arah dada secara cepat.",
                    "Kembalikan kaki kanan lalu ganti tarik lutut kiri ke arah dada.",
                    "Lakukan gerakan berlari melintasi lantai secara bergantian dan stabil."
                ]
            },
            {
                nama: "Alternating Lunges",
                durasi: "10-12 Repetisi / Sisi",
                gambar: "auth/uploads_pergerakan/AlternatingLunges.jpg",
                deskripsi: "Melatih keseimbangan tubuh serta kekuatan paha depan dan belakang.",
                langkah: [
                    "Berdiri tegak dengan kedua tangan di pinggang.",
                    "Melangkah satu kaki ke depan dan turunkan pinggul hingga kedua lutut membentuk sudut 90°.",
                    "Pastikan lutut belakang hampir menyentuh lantai.",
                    "Dorong tubuh kembali ke posisi berdiri dan ganti dengan kaki lainnya."
                ]
            },
            {
                nama: "Superman Hold",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/SupermanHold.jpg",
                deskripsi: "Memperkuat otot punggung atas, bawah, dan postur tubuh belakang.",
                langkah: [
                    "Berbaring tengkurap dengan lengan diluruskan ke depan.",
                    "Angkat dada, lengan, dan kedua kaki secara bersamaan dari lantai.",
                    "Tahan posisi di atas selama 2-3 detik rasakan dorongan otot punggung.",
                    "Turunkan tubuh kembali secara perlahan ke lantai."
                ]
            },
            {
                nama: "Crunches",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/Crunches.jpg",
                deskripsi: "Fokus membentuk dan mengencangkan otot perut bagian atas.",
                langkah: [
                    "Berbaring telentang dengan lutut ditekuk dan jemari tangan di belakang kepala.",
                    "Angkat bahu dan punggung atas dari lantai menggunakan kekuatan otot perut.",
                    "Hembuskan napas saat terangkat ke atas, jangan menarik leher dengan tangan.",
                    "Turunkan punggung secara terkontrol kembali ke lantai."
                ]
            }
        ];

        // --- DATA 10 GYM & FITNESS ---
        const gymExercises = [
            {
                nama: "Dumbbell Goblet Squat",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/DumbbellGobletSquat.jpg",
                deskripsi: "Melatih kekuatan paha, bokong, dan otot inti dengan pegangan dumbbell di dada.",
                langkah: [
                    "Pegang satu dumbbell secara vertikal di depan dada dengan kedua tangan.",
                    "Berdiri tegak dengan kaki dibuka sedikit lebih lebar dari bahu.",
                    "Turunkan pinggul perlahan ke bawah seperti posisi jongkok tegak.",
                    "Dorong tumit ke lantai untuk kembali ke posisi awal berdiri."
                ]
            },
            {
                nama: "Dumbbell Romanian Deadlift",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/DumbbellRomanianDeadlift.jpg",
                deskripsi: "Fokus membentuk otot hamstring (paha belakang) dan panggul.",
                langkah: [
                    "Pegang dumbbell di depan paha dengan telapak tangan menghadap ke tubuh.",
                    "Dorong pinggul ke belakang sambil menurunkan beban sejajar betis.",
                    "Jaga punggung tetap lurus dan lutut sedikit ditekuk rileks.",
                    "Kencangkan otot bokong saat kembali tegak lurus."
                ]
            },
            {
                nama: "Barbell Hip Thrust",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/BarbellHipThrust.jpg",
                deskripsi: "Latihan beban terbaik untuk mengencangkan dan membentuk otot glutes (bokong).",
                langkah: [
                    "Bersandarkan punggung atas pada bangku gym (bench).",
                    "Letakkan barbell di atas pangkal paha dengan alas bantalan busa.",
                    "Dorong pinggul ke atas menggunakan kekuatan tumit hingga sejajar dada.",
                    "Tahan 1-2 detik di atas lalu turunkan beban perlahan."
                ]
            },
            {
                nama: "Lat Pulldown Machine",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/LatPulldownMachine.jpg",
                deskripsi: "Memperkuat otot punggung atas dan memperbaiki postur bahu tegak.",
                langkah: [
                    "Duduk di mesin lat pulldown dan pegang stang sedikit lebih lebar dari bahu.",
                    "Tarik stang ke bawah menuju bagian atas dada sambil membuka dada.",
                    "Jaga siku tetap mengarah ke bawah dan rasakan jepitan otot punggung.",
                    "Kembalikan stang ke atas secara terkontrol."
                ]
            },
            {
                nama: "Seated Cable Row",
                durasi: "12 Repetisi",
                gambar: "auth/uploads_pergerakan/SeatedCableRow.jpg",
                deskripsi: "Melatih tebal otot punggung tengah dan bahu bagian belakang.",
                langkah: [
                    "Duduk pada mesin cable row dengan kaki menumpu pada pijakan.",
                    "Pegang handle cable dan tegakkan posisi punggung.",
                    "Tarik handle ke arah perut bawah sambil menarik bahu ke belakang.",
                    "Luruskan kembali lengan perlahan tanpa membungkukkan badan."
                ]
            },
            {
                nama: "Dumbbell Shoulder Press",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/DumbbellShoulderPress.jpg",
                deskripsi: "Membentuk bahu yang indah, proporsional, dan kuat.",
                langkah: [
                    "Duduk tegak di bangku gym dengan sandaran lurus.",
                    "Pegang dumbbell di samping bahu dengan siku membentuk sudut 90°.",
                    "Dorong dumbbell ke atas kepala hingga lengan hampir lurus penuh.",
                    "Turunkan kembali ke level bahu secara perlahan."
                ]
            },
            {
                nama: "Dumbbell Chest Press",
                durasi: "10-12 Repetisi",
                gambar: "auth/uploads_pergerakan/DumbbellChestPress.jpg",
                deskripsi: "Melatih kekuatan otot dada atas, bahu depan, dan lengan.",
                langkah: [
                    "Berbaring datar di atas flat bench gym sambil memegang dumbbell.",
                    "Posisikan beban di samping dada dengan siku terbuka.",
                    "Dorong beban lurus ke atas hingga sejajar dada.",
                    "Turunkan dumbbell kembali perlahan merasakan regangan dada."
                ]
            },
            {
                nama: "Leg Press Machine",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/LegPressMachine.jpg",
                deskripsi: "Latihan beban terisolasi untuk membangun kekuatan otot paha utuh.",
                langkah: [
                    "Duduk manis di mesin leg press dengan punggung menempel rata.",
                    "Posisikan telapak kaki di plat dorong selebar bahu.",
                    "Lepas kunci pengaman lalu dorong beban menggunakan tumit.",
                    "Tekuk lutut perlahan hingga 90° lalu dorong kembali."
                ]
            },
            {
                nama: "Cable Triceps Pushdown",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/CableTricepsPushdown.jpg",
                deskripsi: "Mengencangkan lengan atas bagian belakang agar tidak bergelambir.",
                langkah: [
                    "Berdiri tegak menghadap mesin cable dengan tali (rope attachment).",
                    "Rapatkan siku di samping pinggang secara terkunci.",
                    "Dorong tali ke bawah hingga lengan lurus sambil memisahkan ujung tali.",
                    "Kembalikan lengan ke atas hingga sudut 90° saja."
                ]
            },
            {
                nama: "Dumbbell Biceps Curls",
                durasi: "12-15 Repetisi",
                gambar: "auth/uploads_pergerakan/DumbbellBicepsCurls.jpg",
                deskripsi: "Melatih toning dan kekuatan otot lengan depan (biceps).",
                langkah: [
                    "Berdiri tegak memegang dumbbell di samping paha.",
                    "Jaga siku tetap menempel stabil di dekat pinggang.",
                    "Tekuk lengan mengangkat dumbbell ke arah bahu secara bergantian.",
                    "Turunkan beban perlahan sampai lengan lurus kembali."
                ]
            }
        ];

        // FUNGSI RENDER UMUM UNTUK CARD LAYOUT HORIZONTAL/SAMPING
        function renderHorizontalCards(dataArray, targetContainerId) {
            const container = document.getElementById(targetContainerId);
            if (!container) return;

            container.innerHTML = dataArray.map(item => `
                <div class="workout-horizontal-box">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-5 col-lg-4">
                            <div class="workout-img-side">
                                <img src="${item.gambar}" alt="${item.nama}" onerror="this.src='https://via.placeholder.com/350x250?text=${encodeURIComponent(item.nama)}'">
                            </div>
                        </div>
                        <div class="col-md-7 col-lg-8 p-3.5 p-md-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h5 class="fw-bold text-dark mb-0 font-cute fs-5">${item.nama}</h5>
                                    <span class="badge bg-purple-subtle text-purple fs-7 px-3 py-1.5">${item.durasi}</span>
                                </div>
                                <p class="text-muted mb-3" style="font-size: 0.83rem;">${item.deskripsi}</p>
                            </div>
                            <div class="bg-light p-3 rounded-3">
                                <span class="fw-bold text-purple d-block mb-1.5" style="font-size: 0.78rem;">
                                    <i class="bi bi-list-check me-1"></i>Langkah-langkah:
                                </span>
                                <ol class="ps-3 mb-0 text-muted" style="font-size: 0.78rem;">
                                    ${item.langkah.map(step => `<li>${step}</li>`).join('')}
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // --- BANK SOAL EVALUASI BATIN (K10) BERVARIASI ---
        const k10QuestionSets = [
            {
                namaSet: "Refleksi Batin Harian",
                soal: [
                    "Seberapa sering kamu merasa lelah tanpa alasan yang jelas?",
                    "Seberapa sering kamu merasa gugup atau cemas saat memulai hari?",
                    "Seberapa sering kamu merasa sangat cemas hingga sulit merasa tenang?",
                    "Seberapa sering kamu merasa tidak berdaya menghadapai rutinitas harian?",
                    "Seberapa sering kamu merasa gelisah atau pikiran berpacu keras?",
                    "Seberapa sering kamu merasa sangat gelisah hingga tidak bisa duduk diam?",
                    "Seberapa sering kamu merasa murung atau hampa tiba-tiba?",
                    "Seberapa sering kamu merasa segala sesuatu membutuhkan usaha yang sangat berat?",
                    "Seberapa sering kamu merasa sangat sedih hingga tidak ada yang bisa menghiburmu?",
                    "Seberapa sering kamu merasa kurang menghargai pencapaian dirimu sendiri?"
                ]
            },
            {
                namaSet: "Refleksi Beban Kerja & Pikiran",
                soal: [
                    "Seberapa sering kamu merasa kewalahan dengan tumpukan tugas atau tanggung jawab?",
                    "Seberapa sering kamu merasa cemas akan ekspektasi orang lain terhadapmu?",
                    "Seberapa sering kamu merasa sulit fokus karena pikiran yang terlalu penuh?",
                    "Seberapa sering kamu merasa kehilangan motivasi untuk menyelesaikan pekerjaan?",
                    "Seberapa sering kamu merasa khawatir berlebihan tentang masa depanmu?",
                    "Seberapa sering kamu merasa tidak sabar dan mudah terpancing emosi?",
                    "Seberapa sering kamu merasa lelah secara mental meskipun fisikmu cukup istirahat?",
                    "Seberapa sering kamu merasa ingin lari atau bersembunyi sejenak dari dinamika harimu?",
                    "Seberapa sering kamu merasa ragu pada kemampuan terbaik yang kamu miliki?",
                    "Seberapa sering kamu lupa memberikan apresiasi kecil untuk dirimu hari ini?"
                ]
            },
            {
                namaSet: "Refleksi Hubungan & Diri",
                soal: [
                    "Seberapa sering kamu merasa sendirian meskipun berada di tengah keramaian?",
                    "Seberapa sering kamu menahan perasaanmu sendiri karena takut merepotkan orang lain?",
                    "Seberapa sering kamu merasa kelelahan akibat berusaha menyenangkan semua orang?",
                    "Seberapa sering kamu merasa disalahpahami atau tidak didengar dengan baik?",
                    "Seberapa sering kamu membandingkan proses hidupmu dengan orang lain di media sosial?",
                    "Seberapa sering kamu menyalahkan diri sendiri atas kegagalan yang bukan sepenuhnya salahmu?",
                    "Seberapa sering kamu merasa memikul beban emosional yang sulit diceritakan?",
                    "Seberapa sering kamu merasa butuh pelukan atau kata-kata penguatan hangat?",
                    "Seberapa sering kamu merasa kurang nyaman dengan kondisi dirimu saat ini?",
                    "Seberapa sering kamu merasa sulit memberikan maaf untuk kesalahan dirimu di masa lalu?"
                ]
            },
            {
                namaSet: "Refleksi Burnout & Energi Batin",
                soal: [
                    "Seberapa sering kamu merasa kehilangan minat pada hal-hal yang dulu sangat kamu sukai?",
                    "Seberapa sering kamu merasa bangun tidur dengan kondisi tubuh yang masih terasa berat dan lelah?",
                    "Seberapa sering kamu merasa terjebak dalam rutinitas yang membosankan dan hampa?",
                    "Seberapa sering kamu merasa ingin menangis tanpa tahu alasan pasti di baliknya?",
                    "Seberapa sering kamu merasa energi emosionalmu benar-benar habis di akhir hari?",
                    "Seberapa sering kamu merasa sulit tidur karena overthinking di malam hari?",
                    "Seberapa sering kamu merasa ingin rehat total tanpa gangguan siapapun?",
                    "Seberapa sering kamu merasa tertekan oleh standar tinggi yang kamu buat sendiri?",
                    "Seberapa sering kamu merasa hubungan sosialmu terasa menguras energi?",
                    "Seberapa sering kamu lupa untuk menarik napas dalam dan menikmati momen saat ini?"
                ]
            }
        ];

        let currentK10SetIndex = 0;

        function renderK10Questions() {
            const container = document.getElementById('k10QuestionsContainer');
            const setBadge = document.getElementById('k10SetBadge');
            const dateBadge = document.getElementById('k10DateBadge');
            
            if (!container) return;

            const activeSet = k10QuestionSets[currentK10SetIndex];
            if (setBadge) setBadge.innerText = `Set #${currentK10SetIndex + 1}`;
            if (dateBadge) dateBadge.innerText = activeSet.namaSet;

            container.innerHTML = activeSet.soal.map((q, idx) => `
                <div class="p-2.5 border rounded-3 bg-light-subtle">
                    <p class="mb-1.5 text-dark fw-medium" style="font-size: 0.78rem;">${idx + 1}. ${q}</p>
                    <select class="form-select form-select-sm k10-select" style="font-size: 0.75rem;">
                        <option value="1">Tidak Pernah (1)</option>
                        <option value="2">Jarang (2)</option>
                        <option value="3">Kadang-kadang (3)</option>
                        <option value="4">Sering (4)</option>
                        <option value="5">Setiap Saat (5)</option>
                    </select>
                </div>
            `).join('');
        }

        function prosesK10() {
            const selects = document.querySelectorAll('.k10-select');
            let total = 0;
            selects.forEach(s => total += parseInt(s.value));

            document.getElementById('k10Placeholder').classList.add('d-none');
            document.getElementById('k10Result').classList.remove('d-none');

            document.getElementById('k10Score').innerText = total;

            const statusEl = document.getElementById('k10Status');
            const descEl = document.getElementById('k10Desc');

            if (total < 20) {
                statusEl.innerText = "Kondisi Baik (Sangat Rendah)";
                statusEl.className = "fw-bold text-success mb-1 font-cute";
                descEl.innerText = "Kondisi emosionalmu tergolong stabil. Tetap jaga pola hidup sehat dan rileks.";
            } else if (total <= 24) {
                statusEl.innerText = "Kelelahan Ringan";
                statusEl.className = "fw-bold text-info mb-1 font-cute";
                descEl.innerText = "Kamu mungkin mengalami sedikit stres. Istirahat sejenak dan lakukan latihan pernapasan.";
            } else if (total <= 29) {
                statusEl.innerText = "Kelelahan Sedang";
                statusEl.className = "fw-bold text-warning mb-1 font-cute";
                descEl.innerText = "Tingkat stres cukup terasa. Pertimbangkan untuk mengurangi beban kerja dan bercerita ke teman dekat.";
            } else {
                statusEl.innerText = "Kelelahan Tinggi";
                statusEl.className = "fw-bold text-danger mb-1 font-cute";
                descEl.innerText = "Beban emosionalmu cukup berat. Sangat disarankan untuk berkonsultasi dengan konselor atau profesional.";
            }
        }

        function resetK10() {
            // Rotasi set pertanyaan ke set berikutnya
            currentK10SetIndex = (currentK10SetIndex + 1) % k10QuestionSets.length;
            renderK10Questions();

            document.getElementById('formK10').reset();
            document.getElementById('k10Result').classList.add('d-none');
            document.getElementById('k10Placeholder').classList.remove('d-none');
        }

        // --- DIGITAL DETOX PILIHAN DURASI ---
        let detoxTimer;
        let detoxModalInstance;

        function bukaModalDetox() {
            if (!detoxModalInstance) {
                detoxModalInstance = new bootstrap.Modal(document.getElementById('modalDetoxOption'));
            }
            detoxModalInstance.show();
        }

        function pilihDurasiDetox(menit) {
            if (detoxModalInstance) {
                detoxModalInstance.hide();
            }
            mulaiDigitalDetox(menit);
        }

        function mulaiDigitalDetox(menit) {
            let totalDetik = menit * 60;
            const overlay = document.getElementById('overlayDetox');
            const display = document.getElementById('hitungMundurDetox');

            overlay.style.display = "flex";

            detoxTimer = setInterval(() => {
                let m = Math.floor(totalDetik / 60);
                let s = totalDetik % 60;

                display.innerText = `${m < 10 ? '0' + m : m}:${s < 10 ? '0' + s : s}`;

                if (totalDetik <= 0) {
                    clearInterval(detoxTimer);
                    alert("Digital Detox selesai! Semoga pikiranmu jauh lebih segar dan tenang.");
                    hentikanDigitalDetox();
                }
                totalDetik--;
            }, 1000);
        }

        function hentikanDigitalDetox() {
            clearInterval(detoxTimer);
            document.getElementById('overlayDetox').style.display = "none";
        }


        // --- PANTAU KONSISTENSI: KALENDER BULANAN & CHECKLIST TANGGAL ---
        const diaryMonths = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const diaryMonthShort = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const diaryDays = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
        const diaryStorageKey = 'mindher_diary_growth_v1';
        const diaryMilestoneStorageKey = 'mindher_diary_milestones_v1';
        let diaryStore = {};
        let diaryMilestones = {};
        let diaryMilestoneTimer = null;
        let diaryMonth = new Date().getMonth();
        let diaryYear = new Date().getFullYear();

        function diaryDaysInMonth(){ return new Date(diaryYear, diaryMonth + 1, 0).getDate(); }
        function diaryPeriodKey(){ return `${diaryYear}-${String(diaryMonth+1).padStart(2,'0')}-M`; }
        function diaryGetActivities(){
            const key = diaryPeriodKey();
            if(Array.isArray(diaryStore[key])) return diaryStore[key];

            // Migrasikan progres versi lama yang tersimpan per minggu ke kalender bulanan.
            const migrated = new Map();
            const offset = (new Date(diaryYear, diaryMonth, 1).getDay() + 6) % 7;
            const totalDays = diaryDaysInMonth();
            for(let week=1; week<=6; week++){
                const oldKey = `${diaryYear}-${String(diaryMonth+1).padStart(2,'0')}-W${week}`;
                const oldList = Array.isArray(diaryStore[oldKey]) ? diaryStore[oldKey] : [];
                oldList.forEach(oldItem=>{
                    if(!migrated.has(oldItem.id)) migrated.set(oldItem.id,{id:oldItem.id,name:oldItem.name,days:Array(totalDays).fill(false)});
                    const item = migrated.get(oldItem.id);
                    (oldItem.days || []).forEach((checked, index)=>{
                        const date = (week-1)*7 + index - offset + 1;
                        if(checked && date>=1 && date<=totalDays) item.days[date-1]=true;
                    });
                });
            }
            diaryStore[key] = Array.from(migrated.values());
            return diaryStore[key];
        }
        function diarySave(){ try { localStorage.setItem(diaryStorageKey, JSON.stringify(diaryStore)); } catch(e) { console.warn('Progres tidak dapat disimpan:',e); } }
        function diaryEscape(value){ return String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c])); }

        function diaryInit(){
            try { diaryStore = JSON.parse(localStorage.getItem(diaryStorageKey) || '{}') || {}; } catch(e) { diaryStore = {}; }
            try { diaryMilestones = JSON.parse(localStorage.getItem(diaryMilestoneStorageKey) || '{}') || {}; } catch(e) { diaryMilestones = {}; }
            const yearInput = document.getElementById('diaryYear');
            yearInput.value = diaryYear;
            yearInput.addEventListener('change', () => {
                const value = Number(yearInput.value);
                if(Number.isInteger(value) && value >= 2000 && value <= 2100){ diaryYear=value; diaryRender(); diarySave(); }
                else { yearInput.value=diaryYear; alert('Pilih tahun antara 2000 sampai 2100.'); }
            });
            document.getElementById('diaryMonthButtons').innerHTML = diaryMonths.map((m,i)=>`<button type="button" class="diary-month-btn ${i===diaryMonth?'active':''}" data-month="${i}">${diaryMonthShort[i]}</button>`).join('');
            document.getElementById('diaryMonthButtons').addEventListener('click',e=>{
                const btn=e.target.closest('[data-month]'); if(!btn)return;
                diaryMonth=Number(btn.dataset.month); diaryRender(); diarySave();
            });
            document.getElementById('diaryAddBtn').addEventListener('click',diaryAddActivity);
            document.getElementById('diaryEmptyAddBtn').addEventListener('click',diaryAddActivity);
            document.getElementById('diaryActivityList').addEventListener('change',e=>{
                const cb=e.target.closest('[data-activity-check]'); if(!cb || cb.disabled)return;
                const list=diaryGetActivities();
                const beforeDays=diaryCountActiveDates(list,diaryDaysInMonth());
                const item=list.find(a=>a.id===cb.dataset.id); if(!item)return;
                const dayIndex=Number(cb.dataset.day);
                if(!Array.isArray(item.days)) item.days=Array(diaryDaysInMonth()).fill(false);
                item.days[dayIndex]=cb.checked;
                diarySave();
                diaryRender();
                const afterDays=diaryCountActiveDates(list,diaryDaysInMonth());
                if(afterDays>beforeDays) diaryCheckMilestone(beforeDays,afterDays,diaryDaysInMonth());
            });
            document.getElementById('diaryActivityList').addEventListener('click',e=>{
                const action=e.target.closest('[data-action]'); if(!action)return;
                const list=diaryGetActivities(); const index=list.findIndex(a=>a.id===action.dataset.id); if(index<0)return;
                if(action.dataset.action==='edit'){
                    const next=prompt('Ubah nama target atau kebiasaan:',list[index].name);
                    if(next===null)return; if(!next.trim()){alert('Nama target tidak boleh kosong.');return;}
                    list[index].name=next.trim(); diarySave(); diaryRender();
                } else if(action.dataset.action==='delete'){
                    if(confirm(`Hapus target "${list[index].name}" beserta progresnya?`)){list.splice(index,1);diarySave();diaryRender();}
                }
            });
            diaryRender();
        }

        function diaryAddActivity(){
            const name=prompt('Kebiasaan atau target kecil apa yang ingin kamu lakukan secara konsisten?');
            if(name===null)return; if(!name.trim()){alert('Tulis nama target terlebih dahulu, ya.');return;}
            const list=diaryGetActivities();
            list.push({id:`a${Date.now()}${Math.random().toString(16).slice(2,7)}`,name:name.trim(),days:Array(diaryDaysInMonth()).fill(false)});
            diaryStore[diaryPeriodKey()]=list; diarySave(); diaryRender();
        }

        function diaryRender(){
            const dayCount=diaryDaysInMonth();
            document.getElementById('diaryYear').value=diaryYear;
            document.querySelectorAll('.diary-month-btn').forEach(b=>b.classList.toggle('active',Number(b.dataset.month)===diaryMonth));
            document.getElementById('diaryPeriodTitle').textContent=`${diaryMonths[diaryMonth]} ${diaryYear} · ${dayCount} hari`;
            const header=document.getElementById('diaryWeekdayHead');
            const gridStyle=`--diary-day-count:${dayCount}`;
            header.style.cssText=gridStyle;
            header.innerHTML='<span>Target / Aktivitas</span>'+Array.from({length:dayCount},(_,i)=>{
                const date=i+1; const weekday=diaryDays[new Date(diaryYear,diaryMonth,i+1).getDay()];
                return `<span title="${weekday}, ${date} ${diaryMonths[diaryMonth]}">${weekday}<br><strong style="font-size:.82rem;color:#7e22ce">${date}</strong></span>`;
            }).join('')+'<span>Aksi</span>';
            const list=diaryGetActivities();
            const container=document.getElementById('diaryActivityList');
            container.style.cssText=gridStyle;
            document.getElementById('diaryEmptyState').classList.toggle('d-none',list.length>0);
            container.innerHTML=list.map(item=>{
                if(!Array.isArray(item.days)) item.days=[];
                if(item.days.length<dayCount) item.days.length=dayCount;
                const checkedCount=item.days.slice(0,dayCount).filter(Boolean).length;
                const checks=Array.from({length:dayCount},(_,i)=>{
                    const date=i+1; const weekday=diaryDays[new Date(diaryYear,diaryMonth,date).getDay()];
                    return `<label class="text-center" title="${weekday}, ${date} ${diaryMonths[diaryMonth]}"><input class="diary-check" type="checkbox" data-activity-check data-id="${diaryEscape(item.id)}" data-day="${i}" ${item.days[i]?'checked':''} aria-label="${weekday} ${date}: ${diaryEscape(item.name)}"></label>`;
                }).join('');
                return `<div class="diary-activity-row" style="${gridStyle}"><div class="diary-activity-name">${diaryEscape(item.name)}<div class="diary-activity-meta">${checkedCount} dari ${dayCount} tanggal</div></div>${checks}<div class="diary-row-actions"><button type="button" data-action="edit" data-id="${diaryEscape(item.id)}" title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></button><button type="button" data-action="delete" data-id="${diaryEscape(item.id)}" title="Hapus" aria-label="Hapus"><i class="bi bi-trash3"></i></button></div></div>`;
            }).join('');
            diarySave();
            diaryUpdateProgress(list,dayCount);
        }

        function diaryCountActiveDates(list,dayCount){
            const activeDates=new Set();
            list.forEach(item=>(item.days||[]).slice(0,dayCount).forEach((checked,i)=>{
                if(checked) activeDates.add(i+1);
            }));
            return activeDates.size;
        }

        function diaryCheckMilestone(beforeDays,afterDays,dayCount){
            const milestones=[
                {day:10,title:'10 HARI? KAMU KEREN BANGET, DEAR! 🌷',message:'Lihat, kamu berhasil! Selama 10 hari ini kamu sudah berusaha menepati janji kecil kepada dirimu sendiri. Itu bukan hal sepele, lho. Kamu pantas bangga dan memberi dirimu sedikit hadiah hari ini. 💗'},
                {day:20,title:'20 HARI — LOOK AT YOU, GIRL! ✨',message:'Dua puluh hari penuh usaha, dan kamu masih memilih untuk terus melangkah. Kamu hebat bukan karena selalu sempurna, tetapi karena mau kembali mencoba. Jangan lupa, kamu layak diapresiasi sebesar ini! 🌸'},
                {day:30,title:'30 HARI! YOU DID THAT, BEAUTIFUL! 💖',message:'Tiga puluh hari menjaga komitmenmu sendiri! Coba lihat sejauh apa kamu sudah melangkah. Kamu sedang membuktikan bahwa dirimu bisa diandalkan. Bangga banget sama usahamu—rayakan pencapaian ini, ya! 🥹'},
                {day:31,title:'31 HARI — THAT’S MY GIRL! 🎀',message:'Sebulan penuh kamu berusaha dan bertumbuh. Ini bukan sekadar angka di kalender; ini bukti bahwa kamu mampu menjaga sesuatu yang berarti untuk dirimu sendiri. Kamu luar biasa, dan kamu pantas merasa bangga hari ini! 🌷'}
            ];
            const period=diaryPeriodKey();
            if(!diaryMilestones[period]) diaryMilestones[period]=[];
            const milestone=milestones.find(m=>m.day<=dayCount && beforeDays<m.day && afterDays>=m.day && !diaryMilestones[period].includes(m.day));
            if(!milestone) return;
            diaryMilestones[period].push(milestone.day);
            try{localStorage.setItem(diaryMilestoneStorageKey,JSON.stringify(diaryMilestones));}catch(e){console.warn('Apresiasi belum dapat disimpan:',e);}
            const toast=document.getElementById('diaryMilestoneToast');
            toast.innerHTML=`<strong>${milestone.title}</strong>${milestone.message}`;
            toast.classList.remove('d-none');
            if(diaryMilestoneTimer) clearTimeout(diaryMilestoneTimer);
            diaryMilestoneTimer=setTimeout(()=>toast.classList.add('d-none'),9000);
        }

        function diaryUpdateProgress(list,dayCount){
            const total=list.length*dayCount;
            let done=0;
            list.forEach(item=>(item.days||[]).slice(0,dayCount).forEach(checked=>{if(checked)done++;}));
            const activeDays=diaryCountActiveDates(list,dayCount);
            document.getElementById('diaryDoneCount').textContent=done;
            document.getElementById('diaryTotalCount').textContent=total;
            document.getElementById('diaryActiveDays').textContent=`${activeDays}/${dayCount}`;
            document.getElementById('diaryGoalCount').textContent=list.length;

            // Lingkaran terisi berdasarkan tanggal aktif dalam sebulan: 8 hari tidak akan membuatnya penuh.
            const monthPercent=dayCount?Math.min(100,(activeDays/dayCount)*100):0;
            const flower=document.getElementById('growthFlower');
            flower.style.setProperty('--progress-angle',`${monthPercent*3.6}deg`);
            flower.setAttribute('aria-label',`Progres ${activeDays} dari ${dayCount} hari, ${Math.round(monthPercent)} persen`);
            document.getElementById('diaryRingCount').textContent=`${activeDays}/${dayCount} hari`;
            document.getElementById('diaryRingPercent').textContent=`${Math.round(monthPercent)}%`;
            document.getElementById('diaryProgressBar').style.width=`${monthPercent}%`;
            document.getElementById('diaryProgressPercent').textContent=`${Math.round(monthPercent)}% bulan ini`;
            const progressTrack=document.getElementById('diaryProgressTrack');
            progressTrack.setAttribute('aria-valuenow',String(Math.round(monthPercent)));
            document.querySelectorAll('[data-milestone]').forEach(step=>{
                const target=Number(step.dataset.milestone);
                step.classList.toggle('reached',activeDays>=target);
                step.classList.toggle('unavailable',target>dayCount);
                step.setAttribute('aria-label',target>dayCount?`Pencapaian ${target} hari tidak tersedia pada bulan ini`:activeDays>=target?`Pencapaian ${target} hari berhasil diraih`:`Pencapaian ${target} hari belum diraih`);
            });

            const pct=total?Math.round(done/total*100):0;
            document.getElementById('diaryProgressCaption').textContent=!list.length?'Tambahkan target untuk mulai mencatat konsistensimu.':activeDays===dayCount?'Satu bulan penuh terisi langkah-langkah hebatmu. Kamu pantas bangga! 🌸':`${activeDays} dari ${dayCount} hari memiliki progres (${Math.round(monthPercent)}%). Setiap langkah kecil berarti!`;
        }

        // --- INIT SAAT DOM SIAP ---
        document.addEventListener('DOMContentLoaded', () => {
            renderK10Questions();
            diaryInit();
            renderHorizontalCards(stretchExercises, 'stretchingCardsContainer');
            renderHorizontalCards(workoutExercises, 'workoutCardsContainer');
            renderHorizontalCards(gymExercises, 'gymCardsContainer');
        });
    </script>
</body>
</html>