<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    #results img {
      cursor: pointer;
      margin: 5px;
      border-radius: 8px;
      transition: transform 0.2s, border 0.2s;
    }
    #results img:hover {
      transform: scale(1.05);
      border: 2px solid #0d6efd;
    }
  </style>
</head>
<body>
  <div class="container my-5" style="max-width: 800px;">
    <div class="card p-4">
      <h2 class="mb-4 text-center text-primary">Create New Post</h2>
      <div id="msg"></div>

      <form id="createPostForm">
        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input id="title" class="form-control" placeholder="Enter post title">
        </div>

        <div class="mb-3">
          <label for="body" class="form-label">Body</label>
          <textarea id="body" class="form-control" rows="5" placeholder="Write your post here"></textarea>
        </div>

        <div class="mb-3">
          <label for="q" class="form-label">Search Pixabay</label>
          <div class="input-group">
            <input id="q" class="form-control" placeholder="e.g. nature, cars, food">
            <button id="searchPix" type="button" class="btn btn-primary">Search</button>
          </div>
          <div id="results" class="mt-3 d-flex flex-wrap"></div>
        </div>

        <input type="hidden" id="cover_media_url">
        <input type="hidden" id="media_type">

        <div class="d-flex justify-content-end">
          <button id="savePost" type="submit" class="btn btn-success px-4">Save Post</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    $(document).ready(function(){
      const token = localStorage.getItem('token');

      $('#searchPix').click(function(){
        const q = $('#q').val().trim();
        if(!q){ alert('Enter a search term'); return; }

        $.get('/media/search', { q:q, type:'images' }, function(json){
          const hits = json.hits || [];
          let out = hits.map(h =>
            `<img src="${h.previewURL}" data-large="${h.largeImageURL}" width="25%" 
              style="border:2px solid transparent;">`
          ).join('');
          $('#results').html(out);

          $('#results img').click(function(){
            $('#results img').css('border','2px solid transparent');
            $(this).css('border','2px solid green');
            $('#cover_media_url').val($(this).data('large'));
            $('#media_type').val('image');
          });
        });
      });

      $('#createPostForm').submit(function(e){
        e.preventDefault();
        $('#msg').html('');

        const title = $('#title').val().trim();
        const body  = $('#body').val().trim();
        const cover = $('#cover_media_url').val().trim();
        const type  = $('#media_type').val().trim();

        if(!title || !body || !cover || !type){
          $('#msg').html('<div class="alert alert-danger">All fields including media selection are required</div>');
          return;
        }

        const formData = new FormData();
        formData.append('title', title);
        formData.append('body', body);
        formData.append('cover_media_url', cover);
        formData.append('media_type', type);

        $.ajax({
          url: '/posts',
          method: 'POST',
          headers: { 'Authorization': 'Bearer ' + token },
          data: formData,
          processData: false,
          contentType: false,
          success: function(res){
            $('#msg').html('<div class="alert alert-success">Post created successfully!</div>');
            $('#createPostForm')[0].reset();
            $('#results').html('');
            setTimeout(() => { window.location.href = '/posts'; }, 1000);
          },
          error: function(xhr){
            let msg = 'Something went wrong';
            try { msg = JSON.parse(xhr.responseText).error || xhr.responseText; } catch(e){}
            $('#msg').html('<div class="alert alert-danger">'+msg+'</div>');
          }
        });
      });
    });
  </script>
</body>
</html>
