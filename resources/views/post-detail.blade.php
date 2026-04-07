<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('output.css') }}" rel="stylesheet" />
    <link href="{{ asset('main.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <title>{{ $post->judul }} — SMK Indonesia Digital</title>
    <meta name="description" content="{{ Str::limit(strip_tags($post->isi), 160) }}" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #FF6B18;
            --primary-light: #FF9A5C;
            --primary-dark: #E55A0F;
            --secondary: #6366F1;
            --accent: #06B6D4;
            --dark: #0F172A;
            --darker: #020617;
            --light: #F8FAFC;
            --gray: #64748B;
            --gray-light: #94A3B8;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.16);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
            min-height: 100vh;
            color: #1E293B;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-mesh {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
        }

        .bg-mesh::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            top: -25%;
            left: -25%;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 107, 24, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(6, 182, 212, 0.08) 0%, transparent 40%);
            animation: meshMove 20s ease-in-out infinite;
        }

        @keyframes meshMove {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(2deg); }
            66% { transform: translate(-20px, 20px) rotate(-2deg); }
        }

        /* NAVBAR - Glassmorphism */
        #Navbar {
            max-width: 1200px;
            margin: 24px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 12px 16px 12px 24px;
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 20px;
            z-index: 100;
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(255, 107, 24, 0.4);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.3) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .logo-icon:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 25px rgba(255, 107, 24, 0.5);
        }

        .logo-icon:hover::before {
            opacity: 1;
        }

        .logo-icon img {
            width: 20px;
            height: 20px;
            filter: invert(1);
            position: relative;
            z-index: 1;
        }

        .logo-text {
            font-weight: 800;
            font-size: 15px;
            color: white;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
        }

        .logo-text::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .logo-container:hover .logo-text::after {
            width: 100%;
        }

        /* Nav Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            position: relative;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,107,24,0.2) 0%, rgba(255,154,92,0.1) 100%);
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 12px;
        }

        .nav-link:hover {
            color: white;
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: linear-gradient(180deg, transparent, rgba(255,255,255,0.3), transparent);
            margin: 0 12px;
        }

        .nav-cta {
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            font-size: 13px;
            font-weight: 700;
            border-radius: 14px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(255, 107, 24, 0.4);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s;
        }

        .nav-cta:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 30px rgba(255, 107, 24, 0.5);
        }

        .nav-cta:hover::before {
            left: 100%;
        }

        /* HERO SECTION */
        .hero-section {
            max-width: 1200px;
            margin: 40px auto;
            animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 24px;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 50px;
            text-decoration: none;
            margin-bottom: 24px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .back-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,107,24,0.2), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .back-btn:hover {
            color: white;
            transform: translateX(-8px);
            border-color: rgba(255, 107, 24, 0.4);
            box-shadow: 0 8px 25px rgba(255, 107, 24, 0.2);
        }

        .back-btn:hover::before {
            opacity: 1;
        }

        .back-btn svg {
            transition: transform 0.3s;
        }

        .back-btn:hover svg {
            transform: translateX(-4px);
        }

        /* Hero Detail - Modern Card */
        .hero-detail {
            position: relative;
            width: 100%;
            height: 500px;
            border-radius: 32px;
            overflow: hidden;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        .hero-detail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 12s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .hero-detail:hover img {
            transform: scale(1.08);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.6) 40%, rgba(15, 23, 42, 0.2) 100%),
                linear-gradient(135deg, rgba(255, 107, 24, 0.1) 0%, transparent 50%);
            z-index: 1;
        }

        .hero-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 2;
            padding: 48px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .breadcrumb a:hover {
            color: var(--primary);
            background: rgba(255, 107, 24, 0.15);
            border-color: rgba(255, 107, 24, 0.3);
            transform: translateY(-2px);
        }

        .breadcrumb .separator {
            color: rgba(255, 255, 255, 0.3);
            font-size: 14px;
        }

        .breadcrumb span {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
        }

        .kategori-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: linear-gradient(135deg, rgba(255, 107, 24, 0.9) 0%, rgba(255, 154, 92, 0.9) 100%);
            color: white;
            font-size: 11px;
            font-weight: 800;
            border-radius: 50px;
            letter-spacing: 1px;
            text-transform: uppercase;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 15px rgba(255, 107, 24, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(255, 107, 24, 0.3); }
            50% { box-shadow: 0 4px 25px rgba(255, 107, 24, 0.5); }
        }

        .hero-title {
            font-weight: 800;
            font-size: 42px;
            line-height: 1.2;
            color: white;
            margin-top: 16px;
            max-width: 800px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .meta-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .meta-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .meta-item svg {
            width: 16px;
            height: 16px;
            color: var(--primary-light);
        }

        /* CONTENT GRID */
        .content-grid {
            max-width: 1200px;
            margin: 48px auto;
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 32px;
            animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
        }

        /* Article Body - Glass Card */
        .article-body {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 48px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow:
                0 20px 40px -10px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.6);
            position: relative;
            overflow: hidden;
        }

        .article-body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
        }

        #Content-wrapper {
            font-size: 16px;
            line-height: 1.9;
            color: #334155;
        }

        #Content-wrapper p {
            margin-bottom: 20px;
        }

        #Content-wrapper h2, #Content-wrapper h3 {
            font-weight: 700;
            color: var(--dark);
            margin: 32px 0 16px;
            position: relative;
            padding-left: 20px;
        }

        #Content-wrapper h2::before, #Content-wrapper h3::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 80%;
            background: linear-gradient(180deg, var(--primary), var(--primary-light));
            border-radius: 3px;
        }

        #Content-wrapper img {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 24px 0;
            transition: transform 0.4s;
        }

        #Content-wrapper img:hover {
            transform: scale(1.02);
        }

        /* Gallery Section */
        .gallery-section {
            margin-top: 32px;
        }

        .gallery-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 28px;
            padding: 32px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
        }

        .gallery-section-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .gallery-section-title::before {
            content: '';
            width: 6px;
            height: 28px;
            background: linear-gradient(180deg, var(--primary), var(--primary-light));
            border-radius: 3px;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
        }

        .photo-grid-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .photo-grid-item:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .photo-grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .photo-grid-item:hover img {
            transform: scale(1.15);
        }

        .photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.4s;
            display: flex;
            align-items: flex-end;
            padding: 16px;
        }

        .photo-grid-item:hover .photo-overlay {
            opacity: 1;
        }

        .photo-caption {
            font-size: 12px;
            font-weight: 700;
            color: white;
            transform: translateY(10px);
            transition: transform 0.4s;
        }

        .photo-grid-item:hover .photo-caption {
            transform: translateY(0);
        }

        /* SIDEBAR */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .sidebar-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 28px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .sidebar-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 50px -10px rgba(0, 0, 0, 0.25);
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #F1F5F9;
            position: relative;
        }

        .sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 1px;
        }

        /* Author Card */
        .author-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            transition: all 0.4s;
        }

        .author-card:hover {
            background: linear-gradient(135deg, #F1F5F9 0%, #E2E8F0 100%);
            transform: scale(1.02);
        }

        .author-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 20px;
            box-shadow: 0 8px 20px rgba(255, 107, 24, 0.3);
            position: relative;
            overflow: hidden;
        }

        .author-avatar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.3) 100%);
        }

        .author-info h4 {
            font-size: 15px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .author-info span {
            font-size: 12px;
            font-weight: 600;
            color: var(--gray);
        }

        /* Kategori Tag Sidebar */
        .kategori-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: linear-gradient(135deg, rgba(255, 107, 24, 0.1) 0%, rgba(255, 154, 92, 0.1) 100%);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            border-radius: 12px;
            border: 2px solid rgba(255, 107, 24, 0.2);
            transition: all 0.4s;
        }

        .kategori-badge:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 24, 0.3);
        }

        /* Related Posts */
        .related-post-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #F1F5F9;
            text-decoration: none;
            transition: all 0.4s;
            border-radius: 12px;
            padding: 12px;
            margin: 0 -12px;
        }

        .related-post-item:hover {
            background: #F8FAFC;
            transform: translateX(8px);
        }

        .related-post-item:last-child {
            border-bottom: none;
        }

        .related-post-thumb {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .related-post-thumb::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(0,0,0,0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .related-post-item:hover .related-post-thumb::after {
            opacity: 1;
        }

        .related-post-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .related-post-item:hover .related-post-thumb img {
            transform: scale(1.15);
        }

        .related-post-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
            min-width: 0;
        }

        .related-post-info h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s;
        }

        .related-post-item:hover .related-post-info h4 {
            color: var(--primary);
        }

        .related-post-info span {
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-light);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* FOOTER */
        footer {
            margin-top: 100px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 32px 0;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(255, 107, 24, 0.3);
        }

        .footer-icon img {
            width: 16px;
            height: 16px;
            filter: invert(1);
        }

        .footer-text {
            font-weight: 700;
            font-size: 14px;
            color: white;
        }

        .footer-copy {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
        }

        /* LIGHTBOX */
        .lightbox-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(20px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .lightbox-overlay.active {
            display: flex;
            opacity: 1;
        }

        .lightbox-overlay img {
            max-width: 90%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 20px;
            box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.5);
            transform: scale(0.9);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .lightbox-overlay.active img {
            transform: scale(1);
        }

        .lightbox-close {
            position: absolute;
            top: 32px;
            right: 32px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s;
            backdrop-filter: blur(10px);
        }

        .lightbox-close:hover {
            background: rgba(255, 107, 24, 0.9);
            border-color: var(--primary);
            transform: rotate(90deg) scale(1.1);
        }

        .lightbox-close svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--primary-light));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                order: 2;
            }

            .hero-title {
                font-size: 32px;
            }
        }

        @media (max-width: 768px) {
            #Navbar {
                margin: 16px;
                padding: 10px 14px;
            }

            .nav-links {
                display: none;
            }

            .hero-content {
                padding: 24px;
            }

            .hero-title {
                font-size: 24px;
            }

            .article-body {
                padding: 24px;
            }

            .photo-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Loading Animation */
        .skeleton {
            background: linear-gradient(90deg, #F1F5F9 25%, #E2E8F0 50%, #F1F5F9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 12px;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body>

    <!-- Animated Background -->
    <div class="bg-mesh"></div>

    <!-- NAVBAR -->
    <nav id="Navbar">
        <a href="{{ route('home') }}" class="logo-container">
            <div class="logo-icon">
                <img src="{{ asset('assets/images/icons/courthouse.svg') }}" alt="icon" />
            </div>
            <span class="logo-text">SMK Indonesia Digital</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}#Galeri-Sekolah" class="nav-link">Galeri</a>
            <a href="{{ route('home') }}#Informasi-Terkini" class="nav-link">Informasi</a>
            <a href="{{ route('home') }}#Agenda-Sekolah" class="nav-link">Agenda</a>
            <a href="{{ route('home') }}#Peta-Sekolah" class="nav-link">Peta</a>
            <div class="nav-divider"></div>
            @auth
            <a href="{{ url('/admin') }}" class="nav-cta">Dashboard</a>
            @else
            <a href="{{ url('/admin') }}" class="nav-cta">Login</a>
            @endauth
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <a href="{{ route('home') }}" class="back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
            Kembali ke Beranda
        </a>

        <div class="hero-detail">
            @if($heroImage)
                <img src="{{ asset('storage/' . $heroImage) }}" alt="{{ $post->judul }}" />
            @else
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #FF6B18 0%, #FF9A5C 50%, #FFD4B8 100%); display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                </div>
            @endif
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span class="separator">›</span>
                    <span>{{ $post->kategori->judul ?? 'Berita' }}</span>
                </div>
                <span class="kategori-tag">{{ $post->kategori->judul ?? 'BERITA' }}</span>
                <h1 class="hero-title">{{ $post->judul }}</h1>
                <div class="meta-row">
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        {{ $post->created_at->translatedFormat('d F Y') }}
                    </div>
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        {{ $post->user->name ?? 'Admin' }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTENT GRID -->
    <section class="content-grid">

        <!-- MAIN CONTENT -->
        <div class="content-main">
            <div class="article-body">
                <div id="Content-wrapper">
                    {!! $post->isi !!}
                </div>
            </div>

            <!-- GALERI FOTO -->
            @if($allPhotos->isNotEmpty())
            <div class="gallery-section">
                <div class="gallery-card">
                    <h3 class="gallery-section-title">Galeri Foto ({{ $allPhotos->count() }})</h3>
                    <div class="photo-grid">
                        @foreach($allPhotos as $foto)
                            <div class="photo-grid-item" onclick="openLightbox('{{ asset('storage/' . $foto->file) }}')">
                                <img src="{{ asset('storage/' . $foto->file) }}" alt="{{ $foto->judul ?? $post->judul }}" loading="lazy" />
                                <div class="photo-overlay">
                                    @if($foto->judul)
                                        <span class="photo-caption">{{ $foto->judul }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <!-- Author Card -->
            <div class="sidebar-card">
                <div class="sidebar-title">Ditulis Oleh</div>
                <div class="author-card">
                    <div class="author-avatar">
                        {{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="author-info">
                        <h4>{{ $post->user->name ?? 'Admin' }}</h4>
                        <span>{{ $post->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                </div>
            </div>

            <!-- Kategori Info -->
            <div class="sidebar-card">
                <div class="sidebar-title">Kategori</div>
                <span class="kategori-badge">{{ $post->kategori->judul ?? 'Umum' }}</span>
            </div>

            <!-- Related Posts -->
            @if($relatedPosts->isNotEmpty())
            <div class="sidebar-card">
                <div class="sidebar-title">Postingan Terkait</div>
                @foreach($relatedPosts as $related)
                    @php
                        $relatedThumb = null;
                        if ($related->galeries->isNotEmpty()) {
                            $firstGal = $related->galeries->first();
                            if ($firstGal->fotos->isNotEmpty()) {
                                $relatedThumb = $firstGal->fotos->first()->file;
                            }
                        }
                    @endphp
                    <a href="{{ route('post.show', $related) }}" class="related-post-item">
                        <div class="related-post-thumb">
                            @if($relatedThumb)
                                <img src="{{ asset('storage/' . $relatedThumb) }}" alt="{{ $related->judul }}" loading="lazy" />
                            @else
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #FF6B18, #FF9A5C); display: flex; align-items: center; justify-content: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.8)" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="related-post-info">
                            <h4>{{ $related->judul }}</h4>
                            <span>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $related->created_at->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
            @endif
        </aside>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-logo">
                <div class="footer-icon">
                    <img src="{{ asset('assets/images/icons/courthouse.svg') }}" alt="icon" />
                </div>
                <span class="footer-text">SMK Indonesia Digital</span>
            </div>
            <p class="footer-copy">&copy; {{ date('Y') }} · Uji Kompetensi Keahlian PPLG</p>
        </div>
    </footer>

    <!-- LIGHTBOX -->
    <div class="lightbox-overlay" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close" onclick="closeLightbox()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        <img id="lightbox-img" src="" alt="Preview" />
    </div>

    <script>
        // Lightbox Functions
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Intersection Observer for Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements
        document.querySelectorAll('.sidebar-card, .photo-grid-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s, transform 0.6s';
            observer.observe(el);
        });

        // Navbar scroll effect
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('Navbar');
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                navbar.style.background = 'rgba(15, 23, 42, 0.95)';
                navbar.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.4)';
            } else {
                navbar.style.background = 'var(--glass)';
                navbar.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.3)';
            }

            lastScroll = currentScroll;
        });
    </script>
</body>
</html>
