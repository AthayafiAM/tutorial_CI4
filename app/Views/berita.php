<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Berita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .berita-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .berita-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
            background-color: #fafafa;
        }
        .berita-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .berita-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #e9ecef;
        }
        .berita-card-content {
            padding: 15px;
        }
        .berita-card-title {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #333;
        }
        .berita-card-meta {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }
        .berita-card-excerpt {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .berita-card-link {
            display: inline-block;
            color: white;
            background-color: #007bff;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .berita-card-link:hover {
            background-color: #0056b3;
        }
        .empty-message {
            text-align: center;
            color: #666;
            padding: 40px 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📰 Daftar Berita</h1>

        <?php if (isset($berita) && count($berita) > 0): ?>
            <div class="berita-list">
                <?php foreach ($berita as $item): ?>
                    <div class="berita-card">
                        <?php if (!empty($item['gambar'])): ?>
                            <img src="<?= $item['gambar'] ?>" alt="<?= esc($item['judul']) ?>" class="berita-card-image">
                        <?php else: ?>
                            <div class="berita-card-image" style="display: flex; align-items: center; justify-content: center; color: #999;">Tidak ada gambar</div>
                        <?php endif; ?>
                        <div class="berita-card-content">
                            <h3 class="berita-card-title"><?= esc($item['judul']) ?></h3>
                            <div class="berita-card-meta">
                                <strong><?= esc($item['penulis'] ?? 'Tidak diketahui') ?></strong> • 
                                <?= date('d F Y', strtotime($item['tanggal'] ?? $item['created_at'])) ?>
                            </div>
                            <p class="berita-card-excerpt"><?= esc(substr($item['konten'], 0, 100)) ?>...</p>
                            <a href="/berita/details/<?= $item['id'] ?>" class="berita-card-link">Baca Selengkapnya →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <p>Belum ada berita untuk ditampilkan. 📭</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>