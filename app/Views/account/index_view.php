<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>

</head>
<body class="transparent logged">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content pb-100">
        <div class="container py-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Dobrodošli, <?php echo $logged_user['firstname']; ?>!</h1>
            </div>
        </div>
        <div class="container pb-6">
            <div class="row ail nowrap">
                <div class="col-8">
                    <form action="account/save_profile" method="post" enctype="multipart/form-data" class="default_submit" id="account_form">
                        <h3 class="mb-5 f-14 bold text-uppercase line-height-small">Profilna slika</h3>
                        <div class="image_container flex aic">
                            <div class="upload-image big-avatar mr-2 <?php echo (isset($logged_user) AND $logged_user['image'] != '') ? 'no-border' : ''; ?>" style="width: 140px; height: 140px;max-width: 140px; max-height: 140px;border-radius: 100px;">
                                <input type="file" name="user[image]" id="image">
                                <img src="<?php echo empty($current['image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['image']; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>;max-height: 140px;">
                            </div>
                            <div class="image_container flex flex-column midGray f-14">
                                <div class="flex flex-column mb-2 image_options mb-mob-0 <?php echo empty($current['image']) ? 'hide' : ''; ?>">
                                    <a href="javascript:;" class="link link-black black text-underline mb-1 f-12 replace_image">Zameni</a>
                                    <a href="javascript:;" class="link link-midGray midGray text-underline f-12 remove_image">Ukloni</a>
                                </div>
                                <!-- <span class="desktop black mb-1 line-height-small">If is empty, initials will be automatically generated from the name.</span> -->
                                <span class="desktop f-12 line-height-small">Max. veličina fajla 2mb. <br>Podržani formati: PNG/JPG. Poželjna veličina: 1080px x 1080px.</span>
                            </div>
                        </div>
                        <div class="image_options mobile"></div>
                        <!-- <span class="black mobile mb-1">If is empty, initials will be automatically generated from the name.</span> -->
                        <span class="mobile">Max. veličina fajla 2mb. <br>Podržani formati: PNG/JPG. Poželjna veličina: 800px x 800px.</span>
                        <hr class="my-4">
                        <h3 class="mb-5 f-14 bold text-uppercase line-height-small">Osnovni podaci</h3>
                        <div class="row mb-4">
                            <div class="col-9">
                                <div class="input-container">
                                    <input type="text" name="user[firstname]" class="line-input" id="firstname" placeholder="First name" value="<?php echo (isset($current['firstname']) AND $current['firstname'] != '') ? $current['firstname'] : ''; ?>">
                                    <span class="input-label" style="font-size: 12px">Ime</span>
                                    <span id="Firstname_error" class="input-error"></span>
                                </div>
                            </div>
                            <div class="col-9">
                                <div class="input-container mb-0">
                                    <input type="text" name="user[lastname]" class="line-input" id="lastname" placeholder="Last name" value="<?php echo (isset($current['lastname']) AND $current['lastname'] != '') ? $current['lastname'] : ''; ?>">
                                    <span class="input-label" style="font-size: 12px">Prezime</span>
                                    <span id="Lastname_error" class="input-error"></span>
                                </div>
                            </div>
                        </div>
                        <!-- <h3 class="mb-3 f-14 bold text-uppercase line-height-small">Telefon</h3> -->
                        <div class="row mb-4">
                            <div class="col-9">
                                <div class="input-container mb-0">
                                    <input type="text" name="user[phone]" class="line-input" id="phone" placeholder="Telefon" value="<?php echo (isset($current['phone']) AND $current['phone'] != '') ? $current['phone'] : ''; ?>">
                                    <span class="input-label" style="font-size: 12px">Telefon</span>
                                    <span id="Phone_error" class="input-error"></span>
                                </div>
                            </div>
                        </div>
                        <!-- <h3 class="mb-3 f-14 bold text-uppercase line-height-small">Email Adresa</h3> -->
                        <div class="row mb-4">
                            <div class="col-9">
                                <div class="input-container mb-0">
                                    <input type="text" name="user[email]" class="line-input" id="email" placeholder="Email Adresa" value="<?php echo (isset($current['email']) AND $current['email'] != '') ? $current['email'] : ''; ?>">
                                    <span class="input-label" style="font-size: 12px">Email Adresa</span>
                                    <span id="Email_error" class="input-error"></span>
                                </div>
                            </div>
                        </div>
                        <h3 class="mb-3 f-14 bold text-uppercase line-height-small">Lozinka</h3>
                        <div class="row mb-5">
                            <div class="col-9">
                                <div class="input-container">
                                    <span class="reveal_password" style="top: 6px;right: 20px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="10.227" viewBox="0 0 15 10.227">
                                            <path id="eye" d="M8.5,4.5A8.064,8.064,0,0,0,1,9.614a8.057,8.057,0,0,0,15,0A8.064,8.064,0,0,0,8.5,4.5Zm0,8.523a3.409,3.409,0,1,1,3.409-3.409A3.41,3.41,0,0,1,8.5,13.023Zm0-5.455a2.045,2.045,0,1,0,2.045,2.045A2.043,2.043,0,0,0,8.5,7.568Z" transform="translate(-1 -4.5)" fill="#e5e5e5"/>
                                        </svg>
                                    </span>
                                    <input type="password" name="user[password]" class="line-input" id="password" placeholder="Nova lozinka (Promeni trenutnu lozinku)" autocomplete="new-password">
                                    <span class="input-label">Nova lozinka</span>
                                    <span id="Password_error" class="input-error"></span>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="user[image_removed]" id="image_removed" />
                        <input type="hidden" name="user[id]" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                        <button type="submit" class="btn darkGray-bg white mt-4">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<script src="js/app.js?v=48"></script>
</body>
</html>