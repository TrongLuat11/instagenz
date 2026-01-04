<?php
global $user;
global $posts; 
if (!isset($posts)) { $posts = filterPosts(); }
?>
<link rel="stylesheet" href="assets/css/wallstyle.css">

<div class="container col-9 rounded-0 d-flex justify-content-between">
    <div class="col-4 mt-4 p-3">
        <?php require_once 'pages/sidebar.php'; ?>
    </div>

    <div class="col-7 mt-4">
        <?php if (count($posts) < 1) { ?>
            <div class="card shadow-sm text-center p-5">
                <h5 class="mt-3">Bảng tin đang trống!</h5>
                <p class="text-muted">Hãy Follow mọi người để thấy bài viết.</p>
            </div>
        <?php } ?>
        
        <?php foreach ($posts as $post) {
            $likes = getLikes($post['id']);
            $comments = getComments($post['id']);
            
            // Check trạng thái Like
            $is_liked = false;
            if(function_exists('checkLikeStatus')){
                $is_liked = checkLikeStatus($post['id']);
            }
        ?>
            <div class="card mt-4 shadow-sm" data-post-id="<?= $post['id'] ?>">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <a href="?u=<?= $post['username'] ?>" class="text-decoration-none text-dark">
                            <img src="assets/images/profile/<?= $post['profile_pic'] ?>" height="40" width="40" class="rounded-circle border" style="object-fit:cover;">
                        </a>
                        &nbsp;&nbsp;
                        <div>
                            <a href="?u=<?= $post['username'] ?>" class="text-decoration-none text-dark">
                                <h6 class="mb-0"><?= $post['first_name'] ?> <?= $post['last_name'] ?></h6>
                            </a>
                            <small class="text-muted" style="font-size: 12px;">@<?= $post['username'] ?> • <?= show_time_ago($post['created_at']) ?></small>
                        </div>
                    </div>
                    <div class="dropdown">
                        <span href="#" role="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></span>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Báo cáo</a></li>
                        </ul>
                    </div>
                </div>

                <?php if ($post['post_img']): ?>
                    <img src="assets/images/posts/<?= $post['post_img'] ?>" class="card-img-top" style="object-fit:cover">
                <?php endif; ?>

                <div class="card-body">
                    <?php if ($post['post_text']): ?><p class="card-text"><?= $post['post_text'] ?></p><?php endif; ?>

                    <div class="d-flex align-items-center mt-3 border-top pt-2">
                        <span class="me-3">
                            <i class="bi bi-heart-fill text-danger unlike_btn <?= $is_liked ? '' : 'd-none' ?>" 
                               style="cursor:pointer; font-size:1.5rem;" data-post-id="<?= $post['id'] ?>"></i>
                            
                            <i class="bi bi-heart like_btn <?= $is_liked ? 'd-none' : '' ?>" 
                               style="cursor:pointer; font-size:1.5rem;" data-post-id="<?= $post['id'] ?>"></i>
                            
                            <span class="ms-2 fw-bold show_likes" data-post-id="<?= $post['id'] ?>">
                                <?= count($likes) ?>
                            </span>
                        </span>
                        
                        <span class="ms-3 text-muted" style="cursor:pointer" data-bs-toggle="collapse" data-bs-target="#comments-<?= $post['id'] ?>">
                            <i class="bi bi-chat-left" style="font-size:1.5rem;"></i> 
                            <span class="ms-1 comment-count" data-post-id="<?= $post['id'] ?>"><?= count($comments) ?></span>
                        </span>
                    </div>

                    <div class="collapse mt-2" id="comments-<?= $post['id'] ?>">
                        <div class="comment-list" id="comment-list-<?= $post['id'] ?>" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($comments as $comment): $cuser = getUser($comment['user_id']); ?>
                                <div class="d-flex align-items-center p-2">
                                    <img src="assets/images/profile/<?= $cuser['profile_pic'] ?>" class="rounded-circle border" height="30" width="30">
                                    <div class="ms-2 bg-light p-2 rounded">
                                        <h6 class="m-0 fw-bold small"><?= $cuser['first_name'] ?></h6>
                                        <p class="m-0 text-muted small"><?= $comment['comment'] ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex mt-2">
                            <input type="text" class="form-control rounded-0 border-0 comment-input" placeholder="Thêm bình luận..." data-post-id="<?= $post['id'] ?>">
                            <button class="btn btn-outline-primary rounded-0 border-0 add-comment-btn" data-post-id="<?= $post['id'] ?>">Đăng</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // === 1. XỬ LÝ LIKE ===
    // (Ajax mới của bạn dùng ?like)
    $(document).off('click', '.like_btn').on('click', '.like_btn', function() {
        var post_id = $(this).data('post-id');
        var btn = $(this);
        var icon_fill = btn.siblings('.unlike_btn');
        var count_span = btn.siblings('.show_likes');

        // Giao diện: Ẩn tim trắng, hiện tim đỏ, +1 số lượng
        btn.addClass('d-none');
        icon_fill.removeClass('d-none');
        var current_count = parseInt(count_span.text());
        count_span.text(current_count + 1);

        $.ajax({
            url: 'assets/php/ajax.php?like=1', // Đã đổi thành ?like theo code mới
            method: 'POST',
            data: { post_id: post_id },
            dataType: 'json',
            success: function(response) {
                if(!response.status){
                    alert(response.msg);
                    // Rollback nếu lỗi
                    btn.removeClass('d-none');
                    icon_fill.addClass('d-none');
                    count_span.text(current_count);
                }
            }
        });
    });

    // === 2. XỬ LÝ UNLIKE ===
    // (Ajax mới của bạn dùng ?unlike hoặc ?like cũng được vì nó toggle, nhưng dùng ?unlike cho rõ ràng)
    $(document).off('click', '.unlike_btn').on('click', '.unlike_btn', function() {
        var post_id = $(this).data('post-id');
        var btn = $(this);
        var icon_empty = btn.siblings('.like_btn');
        var count_span = btn.siblings('.show_likes');

        // Giao diện: Ẩn tim đỏ, hiện tim trắng, -1 số lượng
        btn.addClass('d-none');
        icon_empty.removeClass('d-none');
        var current_count = parseInt(count_span.text());
        if(current_count > 0) count_span.text(current_count - 1);

        $.ajax({
            url: 'assets/php/ajax.php?unlike=1', // Đã đổi thành ?unlike
            method: 'POST',
            data: { post_id: post_id },
            dataType: 'json',
            success: function(response) {
                if(!response.status){
                    alert('Lỗi kết nối');
                }
            }
        });
    });

    // === 3. XỬ LÝ COMMENT ===
    // (Ajax mới của bạn dùng ?addcomment và trả về HTML)
    $(document).off('click', '.add-comment-btn').on('click', '.add-comment-btn', function() {
        var post_id = $(this).data('post-id');
        var input = $(this).siblings('.comment-input');
        var content = input.val();
        var list = $('#comment-list-' + post_id);
        var count_span = $('.comment-count[data-post-id="'+post_id+'"]');

        if(content.trim() == '') return;

        $.ajax({
            url: 'assets/php/ajax.php?addcomment=1', // Đã đổi thành ?addcomment
            method: 'POST',
            dataType: 'json',
            data: { post_id: post_id, comment: content },
            success: function(resp){
                if(resp.status){
                    input.val('');
                    // Ajax mới trả về resp.comment là HTML, nên append trực tiếp
                    list.append(resp.comment); 
                    list.scrollTop(list[0].scrollHeight);
                    
                    // Tăng số lượng
                    var current_c = parseInt(count_span.text());
                    count_span.text(current_c + 1);
                } else {
                    alert('Lỗi bình luận');
                }
            }
        });
    });

    // Phím Enter để comment
    $(document).on('keypress', '.comment-input', function(e) {
        if(e.which == 13) {
            $(this).siblings('.add-comment-btn').click();
        }
    });

    // === 4. REALTIME UPDATES (Giữ nguyên logic cũ) ===
    // Nếu trong file ajax.php của bạn KHÔNG CÓ đoạn get_post_updates thì hàm này sẽ không chạy
    // Nếu vẫn giữ đoạn đó thì nó sẽ tự động đồng bộ số like/comment chuẩn xác sau mỗi 3s
    if (!window.syncInterval) {
        window.syncInterval = setInterval(syncUpdates, 3000);
    }

    function syncUpdates(){
        var pids = [];
        $('.card[data-post-id]').each(function(){ pids.push($(this).data('post-id')); });
        if(pids.length == 0) return;

        $.ajax({
            url: 'assets/php/ajax.php?get_post_updates',
            method: 'POST',
            data: { post_ids: pids },
            dataType: 'json',
            success: function(resp){
                if(resp.status){
                    $.each(resp.data, function(id, val){
                        $('.show_likes[data-post-id="'+id+'"]').text(val.likes);
                        $('.comment-count[data-post-id="'+id+'"]').text(val.comments);
                    });
                }
            }
        });
    }
});
</script>