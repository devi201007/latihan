<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eksplorasi Kota Indonesia | Premium UI</title>
    
    <!-- Import Font Profesional -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg: #0a0a0c;
            --surface: #16161a;
            --accent: #3d5afe;
            --accent-glow: rgba(61, 90, 254, 0.3);
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
            --sidebar-width: 280px;
            --transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* HEADER - Premium Style */
        header {
            height: 300px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.4), var(--bg)), 
                        url('https://images.unsplash.com/photo-1555899434-94d1368aa7af?auto=format&fit=crop&q=80&w=1600') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.5rem, 8vw, 5rem);
            text-transform: uppercase;
            letter-spacing: -2px;
            background: linear-gradient(to bottom, #fff 40%, #64748b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            z-index: 2;
        }

        /* MAIN LAYOUT - Bento Style */
        .wrapper {
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            gap: 2rem;
            max-width: 1400px;
            margin: -60px auto 40px;
            padding: 0 2rem;
            z-index: 10;
            width: 100%;
        }

        /* SIDEBAR */
        aside {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            padding: 2rem;
            height: fit-content;
            position: sticky;
            top: 2rem;
            backdrop-filter: blur(10px);
        }

        .nav-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--accent);
            letter-spacing: 2px;
            margin-bottom: 1.5rem;
            display: block;
        }

        nav ul { list-style: none; }
        nav li { margin-bottom: 0.5rem; }

        nav a {
            text-decoration: none;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
        }

        nav a i { font-size: 1.1rem; }

        nav a:hover, nav a.active {
            background: rgba(255,255,255,0.03);
            color: #fff;
            transform: translateX(5px);
        }

        nav a.active {
            background: var(--accent);
            box-shadow: 0 10px 20px var(--accent-glow);
        }

        /* MAIN CONTENT */
        main {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 32px;
            padding: 4rem;
            position: relative;
        }

        .content-badge {
            background: rgba(61, 90, 254, 0.1);
            color: var(--accent);
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        main h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3.5rem;
            margin-bottom: 2rem;
            line-height: 1;
        }

        .text-block {
            columns: 1;
            column-gap: 2rem;
        }

        main p {
            color: var(--text-secondary);
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        main p strong { color: #fff; }

        /* DECORATIVE CARD */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .feature-item {
            background: rgba(255,255,255,0.02);
            padding: 1.5rem;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .feature-item i {
            color: var(--accent);
            font-size: 1.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .feature-item h4 { margin-bottom: 0.5rem; }
        .feature-item p { font-size: 0.9rem; margin: 0; }

        /* FOOTER */
        footer {
            margin-top: auto;
            padding: 3rem;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .wrapper { grid-template-columns: 1fr; margin-top: 20px; }
            aside { position: relative; top: 0; }
            main { padding: 2rem; }
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        main { animation: fadeIn 0.8s ease-out; }
    </style>
</head>
<body>

    <header>
        <h1>Indonesia</h1>
    </header>

    <div class="wrapper">
        <aside>
            <span class="nav-label">Katalog Kota</span>
            <nav>
                <ul>
                    <li><a href="#" class="active"><i class="fa-solid fa-compass"></i> Jakarta</a></li>
                    <li><a href="#"><i class="fa-solid fa-map-pin"></i> Depok</a></li>
                    <li><a href="#"><i class="fa-solid fa-anchor"></i> Surabaya</a></li>
                    <li><a href="#"><i class="fa-solid fa-cloud"></i> Bandung</a></li>
                    <li><a href="#"><i class="fa-solid fa-star"></i> Medan</a></li>
                </ul>
            </nav>
        </aside>

        <main>
            <span class="content-badge">Destinasi Utama</span>
            <h1><i><u>
                Jakarta 
            </u></i></h1>

        <from method="post" action="">
            Nama: <input type="text" name="Nama" required><br>
            Nomer HP: <input type="number" name="no_hp" required><br>
            TTL: <input type="date" name="ttl" required><br>

            Nilai Tugas 1: <input type="number" name="nilai_tugas_1" required><br>
            Nilai Tugas 2: <input type="number" name="nilai_tugas_2" required><br>

            <input type="submit" name="kirim" value="kirim">
    </from>

            <?php if (isset($_POST['kirim'])): ?>
                Nama:<?php echo isset($_POST['nama']) ? $_POST['nama'] : ''; ?><br>
                
                No HP: <?php echo isset($_POST['no_hp']) ? $_POST['no_hp'] : ''; ?><br>
                TTL: <?php echo isset($_POST['ttl']) ? $_POST['ttl'] : ''; ?><br>

                Nilai Tugas 1: <?php echo isset($_POST['nilai_tugas_1']) ? (float) $_POST['nilai_tugas_1'] : 0; ?><br>
                Nilai Tugas 2: <?php echo isset($_POST['nilai_tugas_2']) ? (float) $_POST['nilai_tugas_2'] : 0; ?><br>

                Total Nilai (Tugas 1 + Tugas 2): <?php echo
                (isset($_POST['nilai_tugas_1']) ?
                (float)$_POST['nilai_tugas_1'] : 0) + 
                (isset($_POST['nilai_tugas_2']) ? (float) $_POST['nilai_tugas_2 :'] : 0); ?>

<?php endif; ?>
                <footer>
        <p>&copy; 2025 INSIGHT INDONESIA. Dirancang untuk keunggulan visual.</p>
    </footer>

</body>
</html>