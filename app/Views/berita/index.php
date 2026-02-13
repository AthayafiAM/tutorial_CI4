<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Teknologi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .main-wrapper {
            display: flex;
            flex: 1;
        }
        
        .content-wrapper {
            flex: 1;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        h1 {
            color: #2c3e50;
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #7f8c8d;
            font-size: 1.1em;
        }
        
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
        
        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #ecf0f1;
        }
        
        .card-content {
            padding: 20px;
        }
        
        .card-date {
            color: #95a5a6;
            font-size: 0.85em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .card-date::before {
            content: "📅";
            margin-right: 6px;
        }
        
        .card-title {
            color: #2c3e50;
            font-size: 1.2em;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        
        .card-description {
            color: #7f8c8d;
            font-size: 0.9em;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .card-link {
            display: inline-block;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9em;
            transition: color 0.3s ease;
        }
        
        .card-link:hover {
            color: #2980b9;
        }
        
        .card-link::after {
            content: " →";
        }
        
        @media (max-width: 1024px) {
            .main-wrapper {
                flex-direction: column;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 1.8em;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .card-image {
                height: 180px;
            }
        }
    </style>
</head>
<body>
    <?= view('layouts/navbar') ?>

    <div class="main-wrapper">
        <?= view('layouts/sidebar') ?>
        
        <div class="content-wrapper">
            <div class="container">
                <header>
                    <h1>Berita Teknologi</h1>
                    <p class="subtitle">Informasi terkini seputar dunia teknologi dan inovasi</p>
                </header>
                
                <div class="cards-grid">
            <?php foreach ($berita as $item): ?>
            <div class="card" onclick="window.location.href='<?= base_url('berita/details/' . $item['id']) ?>'">
                <img src="<?= $item['image'] ?>" alt="<?= $item['title'] ?>" class="card-image">
                <div class="card-content">
                    <div class="card-date"><?= $item['date'] ?></div>
                    <h2 class="card-title"><?= $item['title'] ?></h2>
                    <p class="card-description"><?= $item['description'] ?></p>
                    <a href="<?= base_url('berita/details/' . $item['id']) ?>" class="card-link">Baca selengkapnya</a>
                </div>
            </div>
            <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?= view('layouts/footer') ?>
</body>
</html>