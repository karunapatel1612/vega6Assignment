<!doctype html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jwt-decode/4.0.0/jwt-decode.min.js"></script>

</head>

<body style="background:#f9f9f9;">
    <div class="container" style="margin-top:40px;">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <h3 class="panel-title pull-left">📊 Blog Dashboard</h3>
                <div class="pull-right">
                    <span id="userInfo" class="text-primary" style="margin-right:15px;"></span>
                    <button id="logoutBtn" class="btn btn-danger btn-sm">Logout</button>
                </div>
            </div>
            <div class="panel-body">
                <a href="/create" class="btn btn-success">➕ Create Post</a>
            </div>
            <div class="row mb-3" style="margin-bottom: 15px;margin-left: 0px;">
                <div class="col-md-5">
                    <input type="text" id="searchTitle" class="form-control" placeholder="Search by title">
                </div>
                <div class="col-md-5">
                    <input type="text" id="searchAuthor" class="form-control" placeholder="Search by author">
                </div>
                <div class="col-md-2">
                    <button id="searchBtn" class="btn btn-primary w-100">Search</button>
                    <button id="resetBtn" class="btn btn-secondary">Reset</button>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered">
                    <thead style="background:#333;color:#fff;">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Image</th>
                            <th style="width:160px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="postsTableBody">
                        <?php $i = 1;
                        foreach ($posts as $p): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><a href="/post/<?= esc($p['slug']) ?>" target="_blank"><?= esc($p['title']) ?></a></td>
                                <td><?= esc($p['author']) ?></td>
                                <td><img src="<?= esc($p['cover_media_url']) ?>" width="40" height="40" style="border-radius:5px;"></td>

                                <td>
                                    <a href="/edit/<?= $p['id'] ?>" class="btn btn-primary btn-sm">✏️ Edit</a>
                                    <button class="btn btn-danger btn-sm" onclick="deletePost(<?= $p['id'] ?>)">🗑️ Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer text-center">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jwt-decode/build/jwt-decode.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#searchBtn').click(function() {
                const title = $('#searchTitle').val().trim();
                const author = $('#searchAuthor').val().trim();
                const token = localStorage.getItem('token');

                $.ajax({
                    url: '/posts/search',
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    },
                    data: {
                        title: title,
                        author: author
                    },
                    success: function(res) {
                        let rows = '';
                        res.posts.forEach((p, i) => {
                            rows += `
                        <tr>
                            <td>${i+1}</td>
                            <td><a href="/post/${p.slug}" target="_blank">${p.title}</a></td>
                            <td>${p.author}</td>
                            <td><img src="${p.cover_media_url}" width="30" height="30"></td>
                            <td>
                                <a href="/edit/${p.id}" class="btn btn-primary btn-sm">Edit</a>
                                <a href="#" class="btn btn-danger btn-sm" onclick="deletePost(${p.id})">Delete</a>
                            </td>
                        </tr>
                    `;
                        });
                        $('#postsTableBody').html(rows);
                    },
                    error: function(xhr) {
                        alert('Failed to fetch filtered posts');
                    }
                });
            });

             $('#resetBtn').click(function() {
                        window.location.href = '/posts';

    });
        });
    </script>


    <script>
        $(document).ready(function() {
            const token = localStorage.getItem('token');
            if (token) {
                try {
                    const decoded = jwt_decode(token);

                    document.getElementById("userInfo").innerHTML =
                        `👤 Logged in as <strong>${decoded.name || 'User'}</strong>`;
                } catch (e) {
                    console.log("Invalid token");
                }
            }
        });

        function deletePost(id) {
            if (!confirm('Are you sure you want to delete this post?')) return;
            const token = localStorage.getItem('token');

            fetch('/posts/' + id, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message || 'Post deleted');
                    location.reload();
                })
                .catch(err => alert('Error deleting post'));
        }

        // 🔹 Logout
        $('#logoutBtn').click(function() {
            localStorage.removeItem('token');
            sessionStorage.removeItem('token');
            $.post('/logout', {}, function() {
                window.location.href = '/login';
            }).fail(function() {
                window.location.href = '/login';
            });
        });

        // 🔹 Auto token refresh
        function startTokenRefresh() {
            setInterval(function() {
                let token = localStorage.getItem('token');
                if (!token) return;

                $.ajax({
                    url: '/refresh',
                    type: 'POST',
                    headers: {
                        "Authorization": "Bearer " + token
                    },
                    success: function(res) {
                        if (res.token) {
                            localStorage.setItem('token', res.token);
                            console.log("Token refreshed!");
                        }
                    },
                    error: function() {
                        console.log("Token refresh failed, forcing logout.");
                        localStorage.removeItem('token');
                        window.location.href = '/login';
                    }
                });
            }, 50 * 60 * 1000);
        }

        if (localStorage.getItem('token')) {
            startTokenRefresh();
        }
    </script>
</body>

</html>