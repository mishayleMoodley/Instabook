<?php
include('includes/header.php');
include_once('includes/classes/user.php');
include_once('includes/classes/Posts.php');
$message_obj = new Message($con, $userLoggedIn);

if (isset($_GET['profile_username'])) {
    $username = $_GET['profile_username'];
    $userDetailsQuery = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
    $user_array = mysqli_fetch_array($userDetailsQuery);

    $num_friends = (substr_count($user_array['friend_array'], ",")) - 1;
}

if (isset($_POST['remove_friend'])) {
    $user = new User($con, $userLoggedIn);
    $user->removeFriend($username);
}

if (isset($_POST['add_friend'])) {
    $user = new User($con, $userLoggedIn);
    $user->sendRequest($username);
}

if (isset($_POST['respond_request'])) {
    header("Location: requests.php");
}

if (isset($_POST['post_message'])) {
    if (isset($_POST['message_body'])) {
        $body = mysqli_real_escape_string($con, $_POST['message_body']);
        $date = date("Y-m-d H:i:s");
        $message_obj->sendMessage($username, $body, $date);
    }

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            // Remove active classes from all tabs and panes
            document.querySelectorAll('#profileTabs li').forEach(li => li.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            
            // Activate the messages tab
            const messagesTab = document.querySelector('#profileTabs a[href=\"#messages_div\"]');
            if (messagesTab) {
                messagesTab.parentElement.classList.add('active');
                const target = document.querySelector('#messages_div');
                if (target) target.classList.add('active');
            }
        });
    </script>";
}
?>

<link rel="stylesheet" href="assets/css/modal.css">

<div class="profile_left">
    <img src="<?php echo $user_array['profile_pic']; ?>"></a>
    <?php if ($userLoggedIn == $username): ?>
        <form id="uploadForm" action="upload_profile_pic.php" method="POST" enctype="multipart/form-data">
            <div class="upload-container">
                <label for="profileImageInput" class="upload-label">Change Profile Picture</label>
                <input type="file" id="profileImageInput" name="profileImage" accept="image/*" required>
                <div class="image-preview" id="imagePreview">
                    <img id="previewImg" src="#" alt="Preview" style="display:none;">
                </div>
                <button type="submit" class="upload-btn">Upload</button>
            </div>
        </form>
    <?php endif; ?>





    <div class="profile_info">
        <p><?php echo "Posts: " . $user_array['num_posts']; ?></p>
        <p><?php echo "Likes: " . $user_array['num_likes']; ?></p>
        <p><?php echo "Friends: " . $num_friends; ?></p>
    </div>

    <form method="POST">
        <?php
        $profile_user_obj = new User($con, $username);
        if ($profile_user_obj->isClosed()) {
            header("Location: user_closed.php");
        }

        $logged_in_user_obj = new User($con, $userLoggedIn);

        if ($userLoggedIn != $username) {
            if ($logged_in_user_obj->isFriend($username)) {
                echo '<input type="submit" name="remove_friend" class="danger" value="Remove Friend"><br>';
            } else if ($logged_in_user_obj->didRecieveRequest($username)) {
                echo '<input type="submit" name="respond_request" class="warning" value="Respond to Request"><br>';
            } else if ($logged_in_user_obj->didSendRequest($username)) {
                echo '<input type="submit" name="" class="default" value="Request Sent"><br>';
            } else {
                echo '<input type="submit" name="add_friend" class="success" value="Add Friend"><br>';
            }
        }
        ?>

    </form>
    <button type="button" id="openModalBtn" class="deep_blue">Post Something</button>

    <?php
    if ($userLoggedIn == $username) {
        echo '<div class="profile_info_bottom">
                <h5>Recent Messages</h5>
                <div class="loaded_conversations">
                    ' . $message_obj->getConvos() . '
                </div>
              </div>';
    }
    ?>
    <script>
        $(document).ready(function() {
            $('#profileImageInput').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewImg').attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</div>

<div class="profile_main_column column">

    <ul class="nav nav-tabs" role="tablist" id="profileTabs">
        <li role="presentation" class="active">
            <a href="#newsfeed_div" data-tab="newsfeed_div">Newsfeed</a>
        </li>
        <li role="presentation">
            <a href="#messages_div" data-tab="messages_div">Messages</a>
        </li>
    </ul>

    <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="newsfeed_div">
            <div class="posts_area"></div>
            <img id="loading" src="assets/images/icons/loading.gif">
        </div>

        <div role="tabpanel" class="tab-pane" id="messages_div">
            <?php

            echo "<h4>You and <a href='" . $username . "'>" . $profile_user_obj->getFirstLastName() . "</a></h4><hr><br>";
            echo "<div class='loaded_messages' id='scroll_messages'>";
            echo $message_obj->getMessages($username);
            echo "</div>";
            ?>

            <div class="message_post">
                <form action="" method="POST">
                    <textarea name='message_body' id='message_textarea' placeholder='Write Your Message ...'></textarea>
                    <input type='submit' name='post_message' class='info' id='message_submit' value='Send'>
                </form>
            </div>

            <script>
                const div = document.getElementById("scroll_messages");
                if (div) div.scrollTop = div.scrollHeight;
            </script>
        </div>
    </div>

    <script>
        document.querySelectorAll('#profileTabs a').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();

                document.querySelectorAll('#profileTabs li').forEach(li => li.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));

                this.parentElement.classList.add('active');
                const target = document.querySelector(this.dataset.tab.startsWith('#') ? this.dataset.tab : '#' + this.dataset.tab);
                if (target) target.classList.add('active');
            });
        });
    </script>

    <!-- TAB STYLES -->
    <style>
        .nav-tabs {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0 0 10px 0;
            border-bottom: 2px solid #ba30fa;
            background-color: #f5f5f5;
        }

        .nav-tabs li {
            margin: 0;
        }

        .nav-tabs li a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.25ms;
        }

        .nav-tabs li.active a {
            background-color: #ba30fa;
            color: white;
        }

        .nav-tabs li a:hover {
            background-color: #dcb2fa;
            color: #fff;
        }

        .tab-content {
            border: 1px solid #ccc;
            background-color: #fff;
            padding: 10px;
            border-radius: 5px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }
    </style>

    <script>
        var userLoggedIn = '<?php echo $userLoggedIn; ?>';
        var profileUsername = '<?php echo $username; ?>';

        $(document).ready(function() {

            $('#loading').show();

            //original ajax request for loading first posts
            $.ajax({
                url: "includes/handlers/ajax_load_profile_posts.php",
                type: "POST",
                data: "page=1&userLoggedIn=" + userLoggedIn + "&profile_username=" + profileUsername,
                cache: false,

                success: function(data) {
                    $('#loading').hide();
                    $('.posts_area').html(data);
                }
            });

            $(window).scroll(function() {
                var height = $('.posts_area').height(); //div containing the posts
                var scroll_top = $(this).scrollTop();
                var page = $('.posts_area').find('.nextPage').val();
                var noMorePosts = $('.posts_area').find('.noMorePosts').val();

                if (($(window).scrollTop() + $(window).height() >= $(document).height() - 100) && noMorePosts == 'false') {
                    $('#loading').show();

                    var ajaxReq = $.ajax({
                        url: "includes/handlers/ajax_load_profile_posts.php",
                        type: "POST",
                        data: "page=" + page + "&userLoggedIn=" + userLoggedIn + "&profile_username=" + profileUsername,
                        cache: false,

                        success: function(response) {
                            $('.posts_area').find('.nextPage').remove(); //removes current .nextPage
                            $('.posts_area').find('.noMorePosts').remove();

                            $('#loading').hide();
                            $('.posts_area').append(response);
                        }
                    });


                } //end if

                return false;


            }); //end (window).scroll(function()


        });
    </script>


</div>

<!-- javaScript modal -->
<div id="postModal" class="modal-overlay">
    <div class="modal-dialog">
        <div class="modal-header">
            <h4 class="modal-title">Post something!</h4>
            <button type="button" class="modal-close">&times;</button>
        </div>

        <div class="modal-body">
            <p>This will appear on the user’s profile page and their newsfeed for everyone to see.</p>
            <form class="profile_post" action="" method="post" id="modalForm">
                <div class="form-group">
                    <textarea class="form-control" name="post_body" placeholder="Write something..." style="width: -moz-available;"></textarea>
                    <input type="hidden" name="user_from" value="<?php echo $userLoggedIn; ?>">
                    <input type="hidden" name="user_to" value="<?php echo $username; ?>">
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-cancel">Close</button>
            <button type="submit" form="modalForm" class="modal-submit" name="post_button" id="submit_profile_post">Post</button>
        </div>
    </div>
</div>

</body>

</html>