<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Seni Digital - Earthy Vibes</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('css/design.css') ?>">
</head>
<body>

<div class="container">
    <div class="gallery-header center-align" style="margin-bottom: 30px; margin-top: 20px;">
        <h2 style="font-weight: 800; color: #4e342e;">Digital Art Catalog</h2>
        <div class="header-buttons">
            <a href="<?= base_url('art/create') ?>" class="btn-main brown-gold waves-effect waves-light">
                <i class="material-icons left">add_circle</i>Add Work
            </a>
            <a href="<?= base_url('art/deleteAll') ?>" class="btn-main terracotta waves-effect waves-light" onclick="return confirm('Hapus semua karya?')">
                <i class="material-icons left">delete_sweep</i>Remove All
            </a>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($seni) && is_array($seni)): ?>
            <?php foreach($seni as $work): ?>
                <div class="col s12 m6 l4">
                    <div class="card" style="border-radius: 15px; overflow: hidden; height: 100%;">
                        <div class="card-image">
                            
                            <img src="<?= $work['gambar'] ?>" 
                                 alt="<?= $work['judul'] ?>" 
                                 style="height: 250px; object-fit: cover;"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/500x280?text=Gambar+Tidak+Tersedia';">
                            
                            <span class="card-title" style="font-weight: 600; background: rgba(0,0,0,0.5); width: 100%; font-size: 1.2rem;">
                                <?= $work['judul'] ?>
                            </span>
                        </div>
                        <div class="card-content">
                            <div class="chip chip-artist" style="background-color: #d7ccc8; color: #4e342e; font-weight: 600;">
                                Artist: <?= $work['seniman'] ?>
                            </div>
                            <p class="grey-text text-darken-2" style="margin-top: 10px; min-height: 50px;">
                                <?= (strlen($work['deskripsi']) > 80) ? substr($work['deskripsi'], 0, 80) . '...' : $work['deskripsi'] ?>
                            </p>
                        </div>
                        <div class="card-action center-align" style="background: #fafafa; border-top: 1px solid #eee;">
                            <a href="<?= base_url('art/edit/' . $work['id']) ?>" class="btn-pill btn-edit" style="color: #5d4037; font-weight: 600;">
                                <i class="material-icons left">edit</i>EDIT
                            </a>
                            <a href="<?= base_url('art/delete/' . $work['id']) ?>" class="btn-pill btn-delete" style="color: #d32f2f; font-weight: 600;" onclick="return confirm('Yakin hapus karya ini?')">
                                <i class="material-icons left">delete</i>DELETE
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col s12 center-align" style="margin-top: 50px;">
                <i class="material-icons grey-text" style="font-size: 4rem;">image_not_supported</i>
                <p class="grey-text" style="font-size: 1.2rem;">Belum ada karya seni yang ditambahkan di katalog ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>