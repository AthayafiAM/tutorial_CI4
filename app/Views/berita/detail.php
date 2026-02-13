<?= view('layouts/navbar') ?>

<div class="main-wrapper">
    <?= view('layouts/sidebar') ?>

    <div class="content-wrapper">
        <div class="container">

            <h1><?= esc($berita['title']) ?></h1>
            <p style="color:gray;margin-bottom:20px;">
                📅 <?= esc($berita['date']) ?>
            </p>

            <img src="<?= esc($berita['image']) ?>" 
                 style="max-width:100%;border-radius:10px;margin-bottom:20px;">

            <p style="font-size:18px;line-height:1.7;">
                <?= esc($berita['description']) ?>
            </p>

            <br><br>
            <a href="<?= base_url('/berita') ?>">← Kembali ke daftar berita</a>

        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
