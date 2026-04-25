<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
    <title>Sejarah Indonesia - Galeri & Informasi</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F9F9FC;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* ===== CAROUSEL LIMITER ===== */
        .main-carousel {
            max-width: 1280px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 24px;
        }

        .flickity-viewport {
            border-radius: 16px;
            overflow: hidden;
        }

        .flickity-slider {
            overflow: hidden;
        }

        .featured-news-card {
            width: 100%;
        }
        /* ============================= */

        /* Navbar */
        .nav-link {
            font-size: 13px;
            font-weight: 500;
            color: #1A1D26;
            padding: 8px 14px;
            border-radius: 50px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .nav-link:hover { background: #F1F5F9; }

        .nav-cta {
            font-size: 13px;
            font-weight: 600;
            color: white;
            background: #FF6B18;
            padding: 9px 20px;
            border-radius: 50px;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.2s;
        }
        .nav-cta:hover { opacity: 0.9; transform: translateY(-1px); }

        /* Section styles */
        .section-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #FF6B18;
            background: #FFF0E8;
            padding: 5px 12px;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 28px;
            font-weight: 800;
            color: #1A1D26;
            margin: 10px 0 0;
            line-height: 1.3;
        }

        /* Cards */
        .card { text-decoration: none; display: block; }

        .card-news {
            text-decoration: none;
            display: block;
            transition: transform 0.2s;
        }
        .card-news:hover { transform: translateY(-4px); }

        .news-card-inner {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #EEF0F7;
        }

        .news-thumb {
            position: relative;
            height: 160px;
            overflow: hidden;
        }

        .news-img { transition: transform 0.4s; }
        .card-news:hover .news-img { transform: scale(1.05); }

        .card-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            color: white;
            background: #FF6B18;
            padding: 4px 10px;
            border-radius: 50px;
            z-index: 1;
        }

        .agenda-card-inner {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: white;
            border-radius: 14px;
            border: 1px solid #EEF0F7;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .card:hover .agenda-card-inner {
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            transform: translateY(-2px);
        }

        .agenda-date {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            height: 44px;
            background: #FFF0E8;
            border-radius: 10px;
            color: #FF6B18;
        }

        /* Flickity */
        .featured-news-card { cursor: grab; }
        .featured-news-card:active { cursor: grabbing; }

        .slider-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(4px);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .slider-btn:hover { background: rgba(255,255,255,0.35); }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
        .fade-up-2 { animation: fadeUp 0.6s 0.1s ease forwards; opacity: 0; }
        .fade-up-3 { animation: fadeUp 0.6s 0.2s ease forwards; opacity: 0; }
    </style>
</head>
