<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> $title ?? 'Belle Fleur Parfum' </title>

    <style>
        :root {
            --cream: #F8F1E7;
            --cream-soft: #FFF9F0;
            --beige: #E7D8C3;
            --brown: #6F4E37;
            --brown-dark: #3E2C23;
            --gold: #B68B59;
            --white: #FFFFFF;
            --muted: #8A7A6A;
            --border: #E6D8C8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background: var(--cream);
            color: var(--brown-dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1120px, 92%);
            margin: 0 auto;
        }

        .navbar {
            background: rgba(255, 249, 240, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            color: var(--brown-dark);
            letter-spacing: -0.5px;
        }

        .brand span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
            color: var(--muted);
            font-weight: 500;
        }

        .nav-links a:hover {
            color: var(--brown);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-primary {
            background: var(--brown);
            color: white;
        }

        .btn-primary:hover {
            background: var(--brown-dark);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid var(--brown);
            color: var(--brown);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--brown);
            color: white;
        }

        .hero {
            padding: 80px 0 56px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 48px;
            align-items: center;
        }

        .eyebrow {
            color: var(--gold);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 72px);
            line-height: 1.02;
            margin: 0;
            letter-spacing: -2px;
        }

        .hero p {
            color: var(--muted);
            font-size: 18px;
            line-height: 1.7;
            max-width: 560px;
            margin: 24px 0 32px;
        }

        .hero-card {
            background: linear-gradient(145deg, #FFFFFF, #F3E2CD);
            border: 1px solid var(--border);
            border-radius: 32px;
            min-height: 420px;
            padding: 32px;
            display: flex;
            align-items: flex-end;
            box-shadow: 0 20px 60px rgba(111, 78, 55, 0.12);
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(182, 139, 89, 0.18);
            top: -60px;
            right: -60px;
        }

        .perfume-visual {
            width: 180px;
            height: 260px;
            border-radius: 80px 80px 28px 28px;
            background: linear-gradient(180deg, #FDF8F1, #C9A77B);
            margin: 0 auto;
            position: relative;
            box-shadow: inset 0 0 30px rgba(255,255,255,.5), 0 20px 40px rgba(0,0,0,.12);
        }

        .perfume-visual::before {
            content: "";
            position: absolute;
            width: 70px;
            height: 38px;
            background: var(--brown);
            border-radius: 12px 12px 4px 4px;
            top: -34px;
            left: 50%;
            transform: translateX(-50%);
        }

        .section {
            padding: 56px 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 28px;
            gap: 16px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 34px;
            letter-spacing: -1px;
        }

        .section-header p {
            color: var(--muted);
            margin: 8px 0 0;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .product-card {
            background: var(--cream-soft);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            transition: 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(111, 78, 55, 0.12);
        }

        .product-image {
            height: 230px;
            background: linear-gradient(135deg, #F5E5D2, #FFFFFF);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-bottle {
            width: 86px;
            height: 132px;
            border-radius: 36px 36px 18px 18px;
            background: linear-gradient(180deg, #FFFDF9, #CDAF86);
            position: relative;
        }

        .product-bottle::before {
            content: "";
            width: 34px;
            height: 20px;
            background: var(--brown);
            border-radius: 6px 6px 2px 2px;
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
        }

        .product-content {
            padding: 20px;
        }

        .category-badge {
            display: inline-flex;
            padding: 6px 10px;
            background: #EFE0CC;
            color: var(--brown);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .product-content h3 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .product-content p {
            color: var(--muted);
            line-height: 1.5;
            margin: 0 0 16px;
            font-size: 14px;
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .price {
            font-weight: 800;
            color: var(--brown-dark);
        }

        .footer {
            margin-top: 56px;
            padding: 32px 0;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
        }

        .form-card {
            background: var(--cream-soft);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(111, 78, 55, 0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 700;
            color: var(--brown-dark);
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 16px;
            background: white;
            font: inherit;
            color: var(--brown-dark);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid rgba(182, 139, 89, 0.25);
            border-color: var(--gold);
        }

        @media (max-width: 820px) {
            .hero-grid,
            .product-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                gap: 14px;
                font-size: 14px;
            }

            .hero {
                padding-top: 48px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href=" route('store.home') " class="brand">Belle<span>Fleur</span></a>

            <nav class="nav-links">
                <a href=" route('store.home') ">Home</a>
                <a href=" route('store.catalog') ">Catalog</a>
                <a href=" route('store.checkout') " class="btn btn-primary">Checkout</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            ©  date('Y')  Belle Fleur Parfum. Elegant fragrance for everyday moments.
        </div>
    </footer>
</body>
</html>