<style>
#url {
	opacity: 0;
	position: absolute;
	width: 100%;
	height: 100%;
	z-index: 1;
}
</style>
<div id="overlay" class="overlay">
    <div class="overlay-blur"></div>
    <div class="popup login-popup">
        <form action="login/validate_login" method="post" class="login-form" id="login-form">
            <div class="p-0">
                <span class="close_page close" onclick="close_all();"><img src="assets/images/close-grey-icon.svg"></span>
                <div class="">
                    <h2 class="pink mb-5">Улогуј се</h2>
                    <div class="row-vertical">
                        <div class="col-12" style="display: none;">
                            <p class="darkRed f-12 login-error mb-2"></p>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="email" class="form-control input-outline" id="email" placeholder="Email adresa">
                                <!--<span class="input-label">Email</span>-->
                                <span id="Email_error" class="input-error"></span>
                            </div>
                        </div>
                        <div class="col-12 account-showpass">
                            <div class="input-container">
                                <span class="reveal_password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="10.227" viewBox="0 0 15 10.227">
                                    <path id="Path_7417" data-name="Path 7417" d="M8.5,4.5A8.064,8.064,0,0,0,1,9.614a8.057,8.057,0,0,0,15,0A8.064,8.064,0,0,0,8.5,4.5Zm0,8.523a3.409,3.409,0,1,1,3.409-3.409A3.41,3.41,0,0,1,8.5,13.023Zm0-5.455a2.045,2.045,0,1,0,2.045,2.045A2.043,2.043,0,0,0,8.5,7.568Z" transform="translate(-1 -4.5)" fill="#ddd"/>
                                </svg>
                                </span>
                                <input type="password" name="password" class="form-control input-outline" id="password" placeholder="Lozinka">
                                <!--<span class="input-label">Password</span>-->
                                <span id="Password_error" class="input-error"></span>
                            </div>
                        </div>
                        <div class="col-12 mt-3 pt-05 mt-mob-2 mb-mob-0 flex aic jcsb mob-flex-col">
                            <input type="hidden" name="return_url" value="<?php echo current_url(); ?>">

                            <button type="submit" class="btn d-block d-md-inline-block">Улогуј се</button>
                            <a href="javascript:;" class="link link-midGray midGray f-14" title="Forgot Password?" data-popup="forgot-popup">Заборављена лозинка?</a>
                        </div>
                        <hr class="my-4">
                        <div class="col-12 text-center">
                            <a href="javascript:;" class="link link-midGray midGray f-14 lh-1 register_button" title="Register" data-popup="register-popup">Немате налога? Региструјте се</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="popup register-popup">
        <form action="register/validate_registration" method="post" class="register-form" id="register-form">
            <div class="p-0">
                <span class="close_page close" onclick="close_all();"><img src="assets/images/close-grey-icon.svg"></span>
                <div class="">
                    <h2 class="pink mb-5">Регистрација</h2>
                    <div class="row-vertical">
                        <div class="col-12" style="display: none;">
                            <p class="darkRed f-12 login-error mb-2"></p>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="firstname" class="form-control input-outline" id="firstname" placeholder="Ваше име *">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="lastname" class="form-control input-outline" id="lastname" placeholder="Ваше презиме *">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="company_name" class="form-control input-outline" id="company_name" placeholder="Назив огранизације (опционо)">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="phone" class="form-control input-outline" id="phone" placeholder="Телефон">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-container mb-15">
                                <input type="text" name="email" class="form-control input-outline" id="email" placeholder="Емаил адреса *">
                            </div>
                        </div>
                        <div class="col-12 account-showpass">
                            <div class="input-container">
                                <span class="reveal_password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="10.227" viewBox="0 0 15 10.227">
                                    <path id="Path_7417" data-name="Path 7417" d="M8.5,4.5A8.064,8.064,0,0,0,1,9.614a8.057,8.057,0,0,0,15,0A8.064,8.064,0,0,0,8.5,4.5Zm0,8.523a3.409,3.409,0,1,1,3.409-3.409A3.41,3.41,0,0,1,8.5,13.023Zm0-5.455a2.045,2.045,0,1,0,2.045,2.045A2.043,2.043,0,0,0,8.5,7.568Z" transform="translate(-1 -4.5)" fill="#ddd"/>
                                </svg>
                                </span>
                                <input type="password" name="password" class="form-control input-outline" id="password" placeholder="Лозинка *">
                            </div>
                        </div>
                        <div class="col-12 mt-3 pt-05 mt-mob-2 mb-mob-0 flex aic jcsb mob-flex-col">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-lg-4">
                                        <button type="submit" class="btn d-block d-md-inline-block">Пошаљи</button>
                                    </div>
                                </div>
                                <div class="col-lg-8 text-right">
                                    <div class="text-dark text-right captcha-container">
                                        <label><input type="text" value="" class="sum1" readonly style="pointer-events: none;width: 25px;border: none;user-select: none;text-align: center;">&nbsp; + &nbsp;<span class="sum2"></span>&nbsp; = &nbsp;<input type="text" value="" name="sum" class="capnum2" style="width: 60px;border: 1px solid #ccc;height: 35px;text-align: center;"></label>
                                        <p class="mb-0"><small class="sum"></small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="popup forgot-popup">
        <form action="login/forgot_pass" method="post" class="forgot-form" id="forgot-form">
            <div class="p-0">
                <span class="close_page close" onclick="close_all();"><img src="assets/images/close-grey-icon.svg"></span>
                <div class="">
                    <h2 class="pink mb-5">Заборављена лозинка?</h2>
                    <!-- <hr class="popup-divider showmob mt-3"> -->
                    <div class="row-vertical">
                        <div class="col-12">
                            <p class="f-12 lh-25">Унесите емаил адресу коју сте користили прпи регистрацији. Послаћемо вам емаил са линком за ресетованје лозинке.</p>
                            <div class="input-container">
                                <input type="text" name="email" class="form-control input-outline" id="forgot_email" placeholder="Емаил">
                                <!--<span class="input-label">Email</span>-->
                                <span id="Email_error" class="input-error"></span>
                            </div>
                        </div>
                        <div class="col-12 mt-1 flex aic jcc">
                            <button type="submit" class="btn btn-outline rounded-0 d-block d-md-inline-block">Ресетуј лозинку</button>
                        </div>
                        <!-- <hr class="mt-4 mb-3 mt-3 mt-mob-0"> -->
                        <div class="col-12 flex aic jcc mt-5">
                            <small class="normal f-14 my-0">Уколико вам је потребна помоћ, <a href="mailto:<?php echo isset($settings['main_email']) ? $settings['main_email'] : ''; ?>" class="link link-black black text-underline" title="contact us">контактирајте нас</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="popup p-0 delete-popup">
        <!--<span class="close_page close">×</span>-->
        <div class="popup-header pt-4 mt-05 pb-2 no-border">
            <p class="f-14 medium text-transf-none text-center lh-25 cancel-subs-txt">Are you sure you want to delete this item?</p>
        </div>
        <div class="popup-body pb-5">
            <div class="py2 text-center">
                <a href="javascript:;" class="btn red-bg white py-0 mr-1 close delete_item h-42" data-delete-id="0" data-delete-table="no" title="Delete">Delete</a>
                <a href="javascript:;" class="btn btn-border white-bg py-0 black close mb-0 h-42" title="Cancel">Cancel</a>
            </div>
        </div>
    </div>
    <?php // if(isset($current['konkurs_asignee_status']) AND $current['konkurs_asignee_status'] == NULL){ ?>
    <div class="popup application-popup">
        <form action="register/konkursi_application" method="POST" enctype="multipart/form-data" class="application-form" id="application-form">
            <div class="popup-header px-3 py-2 mb-2">
                <h2 class="text-uppercase f-20 mb-0">Конкурс - Аплицирање</h2>                    
                <span class="close_page close" onclick="close_all();"><img src="assets/images/close-grey-icon.svg"></span>
            </div>
            <div class="popup-body px-3 pb-0">
                <div class="row">
                    <div class="col-12" style="display: none;">
                        <p class="darkRed f-12 login-error mb-2"></p>
                    </div>
                    <div class="col-6">
                        <div class="profile-info-div">
                            <div class="p-2 f-14 bottom-border" style="border-color: #f0f0f0 !important;">
                                <!-- <div class="text-secondary">Naziv konkursa:</div> -->
                                <div class="medium"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></div>
                            </div>
                            <div class="instructor-basic-info">
                                <div class="text-secondary">Рок за пријаву <br><small class="midGray"><?php echo (isset($current['second_round']) AND $current['second_round'] != '') ? 'Prvi' : 'Drugi'; ?> круг</small></div>
                                <div class=""><?php echo (isset($current['second_round']) AND $current['second_round'] != '') ? srb_date($current['second_round']) : ((isset($current['second_round']) AND $current['second_round'] != '') ? srb_date($current['first_round']) : ''); ?> do 23:59 часова</div>
                            </div>
                            <div class="instructor-basic-info">
                                <div class="text-secondary">За више информација</div>
                                <div class="">
                                    <a class="link link-black black" href="tel:<?php echo $settings['main_phone']; ?>"><?php echo $settings['main_phone']; ?></a><br>
                                    <a class="link link-black black" href="mailto:<?php echo $settings['main_email']; ?>"><?php echo $settings['main_email']; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="profile-info-div">
                            <div class="p-2 bottom-border" style="border-color: #f0f0f0 !important;">
                                <div class="medium"><?php echo (isset($logged_user['firstname']) AND $logged_user['firstname'] != '') ? $logged_user['firstname'] : ''; ?> <?php echo (isset($logged_user['lastname']) AND $logged_user['lastname'] != '') ? $logged_user['lastname'] : ''; ?></div>
                            </div>
                            <div class="instructor-basic-info">
                                <div class="text-secondary">Емаил</div>
                                <div class=""><a class="link link-black black" href="mailto:<?php echo (isset($logged_user['email']) AND $logged_user['email'] != '') ? $logged_user['email'] : ''; ?>"><?php echo (isset($logged_user['email']) AND $logged_user['email'] != '') ? $logged_user['email'] : '/'; ?></a></div>
                            </div>
                            <div class="instructor-basic-info">
                                <div class="text-secondary">Телефон</div>
                                <div class="">
                                    <a class="link link-black black" href="tel:<?php echo (isset($logged_user['phone']) AND $logged_user['phone'] != '') ? $logged_user['phone'] : ''; ?>"><?php echo (isset($logged_user['phone']) AND $logged_user['phone'] != '') ? $logged_user['phone'] : '/'; ?></a><br>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3 pt-05 mt-mob-2 mb-mob-0 flex aic jcsb mob-flex-col"></div>
                    <div class="col-6">
                        <h3 class="mb-2 f-14 bold text-uppercase line-height-small">Приложите документацију</h3>
                        <div class="application_doc_wrap">
                            <div class="image_container flex aic">
                                <div class="upload-image big-avatar mr-2" style="width: 90px; height: 90px;max-width: 90px; max-height: 90px;border-radius: 100px;background: #f0f0f0;min-width: 90px;min-height: 90px;">
                                    <input type="file" name="application_doc" id="application_doc" accept="application/zip, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/pdf">
                                    <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 1;transform: scale(0.7);">
                                </div>
                                <div class="image_container flex flex-column midGray f-14">
                                    <div class="flex flex-column mb-2 image_options mb-mob-0 hide">
                                        <a href="javascript:;" class="link link-black black text-underline mb-1 f-12 replace_image">Замени</a>
                                        <a href="javascript:;" class="link link-midGray midGray text-underline f-12 remove_image">Уклони</a>
                                    </div>
                                    <span class="desktop f-12 line-height-small">Максимална величина фајла 100МБ. <br>Подржани формати: ZIP, DOC, DOCX, PDF.</span>
                                </div>
                            </div>
                        </div>
                        <div class="documents_list" id="application_doc_name"></div>
                    </div>
                    <div class="col-6">
                        <h3 class="mb-2 f-14 bold text-uppercase line-height-small">Додатна документација (опционо)</h3>
                        <div class="additional_doc_wrap">
                            <div class="image_container flex aic">
                                <div class="upload-image big-avatar mr-2" style="width: 90px; height: 90px;max-width: 90px; max-height: 90px;border-radius: 100px;background: #f0f0f0;min-width: 90px;min-height: 90px;">
                                    <input type="file" name="additional_doc" id="additional_doc" accept="application/zip">
                                    <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 1;transform: scale(0.7);">
                                </div>
                                <div class="image_container flex flex-column midGray f-14">
                                    <div class="flex flex-column mb-2 image_options mb-mob-0 hide">
                                        <a href="javascript:;" class="link link-black black text-underline mb-1 f-12 replace_image">Замени</a>
                                        <a href="javascript:;" class="link link-midGray midGray text-underline f-12 remove_image">Уклони</a>
                                    </div>
                                    <span class="desktop f-12 line-height-small">Максимална величина фајла 100МБ. <br>Мора бити ZIP формат</span>
                                </div>
                            </div>
                        </div>
                        <div class="documents_list" id="additional_doc_name"></div>
                    </div>
                    <div class="col-12">
                        <h3 class="mb-2 f-14 bold text-uppercase line-height-small">Напомена</h3>
                        <div class="input-container mb-15">
                            <textarea name="note" class="line-input" id="note" placeholder="Додатне информације или напомена" style="min-height: 140px;"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="popup-footer top-border py-2" style="border-color: #f0f0f0 !important;">
                <input type="hidden" name="konkurs_title" value="<?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?>">
                <input type="hidden" name="user_email" value="<?php echo (isset($logged_user['email']) AND $logged_user['email'] != '') ? $logged_user['email'] : ''; ?>">
                <input type="hidden" name="user_name" value="<?php echo (isset($logged_user['firstname']) AND $logged_user['firstname'] != '') ? $logged_user['firstname'] : ''; ?> <?php echo (isset($logged_user['lastname']) AND $logged_user['lastname'] != '') ? $logged_user['lastname'] : ''; ?>">
                <input type="hidden" name="konkurs_id" value="<?php echo (isset($current['id']) AND $current['id'] != '') ? $current['id'] : ''; ?>">
                <input type="hidden" name="user_id" value="<?php echo (isset($logged_user['id']) AND $logged_user['id'] != '') ? $logged_user['id'] : ''; ?>">
                <div class="col-12 text-center">
                    <button type="submit" class="btn black-bg white">Пошаљи пријаву</button>
                </div>
            </div>
        </form>
    </div>
    <?php // } ?>
    <?php // if(isset($current['konkurs_asignee_status']) AND $current['konkurs_asignee_status'] == 2){ ?>
    <div class="popup send-report-popup p-0">
        <form action="account/send_report" method="POST" enctype="multipart/form-data" class="send_report_form" id="send_report_form">
            <div class="popup-header px-3 py-2 mb-2">
                <h2 class="text-uppercase f-16 mb-0">Извештај</h2>                    
                <span class="close_page close" onclick="close_all();"><img src="assets/images/close-grey-icon.svg"></span>
            </div>
            <div class="popup-body px-3 pb-0">
                <div class="row">
                    <div class="col-12" style="display: none;">
                        <p class="darkRed f-12 login-error mb-2"></p>
                    </div>
                    <div class="col-12">
                        <div class="profile-info-div">
                            <div class="p-0 pb-2 bottom-border" style="border-color: #f0f0f0 !important;">
                                <!-- <div class="text-secondary">Naziv konkursa:</div> -->
                                <div class="f-20 mb-2 bold konkurs_title_popup"></div>
                                <div class="f-16 bold izvestaj_title_popup"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3 pt-05 mt-mob-2 mb-mob-0 flex aic jcsb mob-flex-col"></div>
                    <div class="col-12">
                        <h3 class="mb-2 f-12 bold text-uppercase line-height-small">Приложите извештај</h3>
                        <div class="izvestaj_url_wrap">
                            <div class="image_container flex aic">
                                <div class="upload-image big-avatar mr-2" style="width: 90px; height: 90px;max-width: 90px; max-height: 90px;border-radius: 100px;background: #f0f0f0;min-width: 90px;min-height: 90px;">
                                    <input type="file" name="url" id="url" accept="application/zip, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document, application/pdf">
                                    <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 1;transform: scale(0.7);">
                                </div>
                                <div class="image_container flex flex-column midGray f-14">
                                    <div class="flex flex-column mb-2 image_options mb-mob-0 hide">
                                        <a href="javascript:;" class="link link-black black text-underline mb-1 f-12 replace_image">Замени</a>
                                        <a href="javascript:;" class="link link-midGray midGray text-underline f-12 remove_image">Уклони</a>
                                    </div>
                                    <span class="desktop f-12 line-height-small">Максимална величина фајла 100МБ. <br>Подржани формати: ZIP, DOC, DOCX, PDF.</span>
                                </div>
                            </div>
                        </div>
                        <div class="documents_list" id="izvestaj_url_name"></div>
                    </div>
                    <div class="col-12">
                        <h3 class="my-2 f-12 bold text-uppercase line-height-small">Напомена</h3>
                        <div class="input-container mb-15">
                            <textarea name="note" class="line-input" id="note" placeholder="Додатне информације или напомена" style="min-height: 140px;"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="popup-footer top-border py-2" style="border-color: #f0f0f0 !important;">
                <input type="hidden" name="izvestaj_id" value="">
                <input type="hidden" name="konkurs_id" value="">
                <input type="hidden" name="user_id" value="">
                <div class="col-12 text-center">
                    <button type="submit" class="btn black-bg white">Пошаљи пријаву</button>
                </div>
            </div>
        </form>
    </div>
    <?php //} ?>
</div>

<div class="msg-popup">
    <p class="m-0">Message sent.</p>
</div>