<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Work - Digital Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?= base_url('css/design.css') ?>">
</head>
<body>

<div class="container" style="margin-top: 50px;">
    <div class="card p-4" style="padding: 30px; border-radius: 20px;">
        <h4 class="center-align" style="color: #4e342e; font-weight: 800;">ADD NEW ART</h4>

        <form action="<?= base_url('art/save') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="input-field">
                <input type="text" name="title" id="title" required>
                <label for="title">Work Title</label>
            </div>

            <div class="input-field">
                <input type="text" name="artist" id="artist" required>
                <label for="artist">Artist Name</label>
            </div>

            <div class="input-field">
                <textarea name="desc" id="desc" class="materialize-textarea"></textarea>
                <label for="desc">Description</label>
            </div>

            <div class="input-field">
                <input type="text" name="img_url" id="img_url" placeholder="https://...">
                <label for="img_url">Image URL</label>
            </div>

            <div class="center-align" style="margin-top: 20px;">
                <button type="submit" class="btn-main brown-gold">Save Work</button>
                <a href="<?= base_url('art') ?>" class="btn-main grey">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>