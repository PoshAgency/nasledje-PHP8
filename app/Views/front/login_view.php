<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="login">

<main id="site-root" class="flex aic jcc lightGray-bg h100vh">
    <form action="login/validate_login" method="post" class="login-box" id="submit_login1" style="width: 400px;padding: 60px 40px 30px 40px;">
        <div class="admin-logo mb-5" style="max-width: 150px;margin: auto;">
            <?php echo file_get_contents($settings['logo']); ?>
        </div>
        <?php
            if(session()->has("message")){
                echo "<p style='color: red !important;text-align: center;margin-bottom: 20px;'>" . session("message") . "</p>";
            }
        ?>
        <div class="input-container mb-5">
            <input type="text" class="line-input" placeholder="Username" id="Username" name="username" />
            <span class="input-label">Username</span>
            <span id="email_error" class="input-error"></span>
        </div>
        <div class="input-container mb-5">
            <span class="reveal_password">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="10.227" viewBox="0 0 15 10.227">
                    <path id="eye" d="M8.5,4.5A8.064,8.064,0,0,0,1,9.614a8.057,8.057,0,0,0,15,0A8.064,8.064,0,0,0,8.5,4.5Zm0,8.523a3.409,3.409,0,1,1,3.409-3.409A3.41,3.41,0,0,1,8.5,13.023Zm0-5.455a2.045,2.045,0,1,0,2.045,2.045A2.043,2.043,0,0,0,8.5,7.568Z" transform="translate(-1 -4.5)" fill="#e5e5e5"/>
                </svg>
            </span>
            <input type="password" class="line-input" placeholder="Password" id="Password" name="password" />
            <span class="input-label">Password</span>
            <span id="password_error" class="input-error"></span>
        </div>
        <div class="input-container">
            <button type="submit" class="btn black-bg white">Log In</button>
        </div>
    </form>
</main>
<?php // echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=55"></script>
</body>
</html>