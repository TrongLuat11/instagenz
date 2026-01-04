<?php
// Kiểm tra và lấy thông tin user từ Session
if (isset($_SESSION['userdata'])) {
    $user = $_SESSION['userdata'];
} else {
    $user = array('profile_pic' => 'default_profile.jpg');
}

$unread_count = countUnreadNotifications($_SESSION['userdata']['id']);
$notifications = getNotifications($_SESSION['userdata']['id']);
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white border">
    <div class="container col-9 d-flex justify-content-between">
        <div class="d-flex justify-content-between col-8">
            <a class="navbar-brand" href="?">
                <img src="assets/images/instagenz.png" alt="" height="50">
            </a>

            <form class="d-flex position-relative" method="GET" action="index.php">
                <input class="form-control me-2" type="search" name="search" id="search_user"
                    placeholder="Looking for someone.." aria-label="Search" autocomplete="off">
                <button class="btn btn-outline-dark" type="submit"><i class="bi bi-search"></i></button>

                <div class="bg-white text-end border rounded shadow-sm position-absolute" id="search_result"
                    style="top: 100%; left: 0; width: 100%; z-index: 999; display: none; max-height: 300px; overflow-y: auto;">
                </div>
            </form>
        </div>


        <ul class="navbar-nav mb-2 mb-lg-0">

            <li class="nav-item">
                <a class="nav-link text-dark" href="?"><i class="bi bi-house-door-fill"></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#addpost" href="#"><i class="bi bi-plus-square-fill"></i></a>
            </li>
            
            <div class="dropdown">
                <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="notif-bell">
                    <i class="bi bi-bell-fill"></i>
                    <span id="notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                          style="font-size: 0.6rem; display: <?= ($unread_count > 0) ? 'inline-block' : 'none' ?>">
                        <?= $unread_count ?>
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end p-0" style="width: 350px; max-height: 400px; overflow-y: auto;">
                    <li class="p-2 border-bottom fw-bold">Thông báo</li>
                    <?php if (count($notifications) > 0): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <?php
                            $bg_class = ($notif['read_status'] == 0) ? 'bg-light' : 'bg-white';
                            $link = ($notif['post_id'] > 0) ? "?post_view=" . $notif['post_id'] : "?u=" . $notif['username'];
                            ?>
                            <li>
                                <a class="dropdown-item d-flex align-items-center p-2 <?= $bg_class ?>" href="<?= $link ?>">
                                    <img src="assets/images/profile/<?= $notif['profile_pic'] ?>" class="rounded-circle border" style="width:40px; height:40px; object-fit:cover">
                                    <div class="ms-2 text-wrap">
                                        <span class="fw-bold"><?= $notif['first_name'] . ' ' . $notif['last_name'] ?></span>
                                        <?= $notif['message'] ?>
                                        <br>
                                        <small class="text-muted"><?= show_time_ago($notif['created_at']) ?></small>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="p-3 text-center text-muted">Không có thông báo nào.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <li class="nav-item position-relative">
                <a class="nav-link text-dark" href="?message">
                    <i class="bi bi-chat-right-dots-fill"></i>
                    <span id="msg-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none; font-size: 0.6rem;">
                        0
                    </span>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="assets/images/profile/<?= $user['profile_pic'] ?>" alt="" height="30" class="rounded-circle border">
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li>
                        <a class="dropdown-item" href="?u=<?= $_SESSION['userdata']['username'] ?>">
                            <i class="bi bi-person-circle"></i> My Profile
                        </a>
                    </li>
                    <li><a class="dropdown-item" href="?editprofile"><i class="bi bi-pencil"></i> Edit Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Account Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="actions.php?logout"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
                </ul>
            </li>

        </ul>
    </div>
</nav>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script>
    // 1. Check tin nhắn (Giữ nguyên code cũ)
    function checkUnreadMessages() {
        $.ajax({
            url: 'assets/php/ajax.php?check_unread',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status && response.count > 0) {
                    $('#msg-badge').text(response.count).show();
                } else {
                    $('#msg-badge').hide();
                }
            }
        });
    }

    // 2. [MỚI] Check thông báo Chuông (Follow, Like, Comment)
    function checkNotifications() {
        $.ajax({
            url: 'assets/php/ajax.php?check_general_notifications', // Gọi hàm mới tạo ở Bước 1
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status && response.count > 0) {
                    $('#notif-badge').text(response.count).show();
                } else {
                    $('#notif-badge').hide();
                }
            }
        });
    }

    $(document).ready(function() {
        checkUnreadMessages();
        checkNotifications();

        // Lặp lại mỗi 2 giây
        setInterval(function(){
            checkUnreadMessages();
            checkNotifications();
        }, 2000);

        // Khi bấm vào chuông -> Xóa số đỏ
        $('#notif-bell').click(function(){
            $('#notif-badge').hide();
            $.ajax({ url: 'assets/php/ajax.php?read_notification' });
        });
    });
</script>