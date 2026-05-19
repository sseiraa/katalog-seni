<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Work - Digital Art</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/design.css') ?>">
</head>
<body>

<div class="container" style="margin-top: 50px;">
    <div class="card" style="padding: 30px; border-radius: 20px;">
        <h4 class="center-align" style="color: #4e342e; font-weight: 800;">EDIT ARTWORK</h4>

        <form action="<?= base_url('art/update/' . $work['id']) ?>" method="POST">
            
            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= $work['id'] ?>">

            <div class="input-field">
                <input type="text" name="title" id="title" value="<?= $work['judul'] ?>" required>
                <label class="active" for="title">Work Title</label>
            </div>

            <div class="input-field">
                <input type="text" name="artist" id="artist" value="<?= $work['seniman'] ?>" required>
                <label class="active" for="artist">Artist Name</label>
            </div>

            <div class="input-field">
                <textarea name="desc" id="desc" class="materialize-textarea"><?= $work['deskripsi'] ?></textarea>
                <label class="active" for="desc">Description</label>
            </div>

            <div class="input-field">
                <input type="text" name="img_url" id="img_url" value="<?= $work['gambar'] ?>">
                <label class="active" for="img_url">Image URL</label>
            </div>

            <div class="center-align" style="margin-top: 20px;">
                <button type="submit" class="btn-main brown-gold waves-effect waves-light">Update Work</button>
                <a href="<?= base_url('art') ?>" class="btn-main grey waves-effect waves-light">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>