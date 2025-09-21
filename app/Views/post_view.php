<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($post['title']) ?> | Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="card shadow-sm border-0">

          <?php if ($post['cover_media_url']): ?>
            <?php if ($post['media_type'] === 'image'): ?>
              <div class="text-center p-3">
                <img src="<?= esc($post['cover_media_url']) ?>" 
                     class="img-fluid rounded" 
                     style="max-width: 40%; height: auto; object-fit: cover;" 
                     alt="cover">
              </div>
            <?php else: ?>
              <div class="ratio ratio-16x9">
                <video controls class="rounded">
                  <source src="<?= esc($post['cover_media_url']) ?>" type="video/mp4">
                  Your browser does not support the video tag.
                </video>
              </div>
            <?php endif; ?>
          <?php endif; ?>

          <div class="card-body">
            <h1 class="card-title"><?= esc($post['title']) ?></h1>
            <p class="text-muted mb-3">
              • <?= date('M d, Y', strtotime($post['created_at'])) ?>
            </p>

            <div class="card-text">
              <?= nl2br(esc($post['body'])) ?>
            </div>

            <?php if ($post['cover_media_url']): ?>
              <p class="text-muted mt-3"><small>Media via Pixabay</small></p>
            <?php endif; ?>

            <a href="/posts" class="btn btn-outline-primary mt-4">← Back to Posts</a>
          </div>
        </div>

      </div>
    </div>
  </div>

</body>

</html>
