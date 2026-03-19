<?php
$uri = service('uri');
$menu_inner = $uri->setSilent()->getSegment(2);
$menu_segment = $uri->setSilent()->getSegment(1);
?>

<footer class="mil-dark-bg" style="background: #000;">
    <div class="mi-invert-fix">
        <div class="container mil-p-120-60">
            <div class="row justify-content-between">
                <div class="col-md-6 col-lg-4 mil-mb-60">

                    <div class="mil-muted mil-logo  mil-mb-30">
                        Digitalizovano Nasleđe
                        <img src="images/logo-white.png" alt="" class="img-fluid" />
                    </div>

                    <!-- <p class="mil-light-soft  mil-mb-30">Subscribe our newsletter:</p> -->

                    <!-- <form class="mil-subscribe-form ">
                        <input type="text" placeholder="Enter our email">
                        <button type="submit" class="mil-button mil-icon-button-sm mil-arrow-place"></button>
                    </form> -->
                    <img src="images/eu-za-tebe.png" alt="" class="img-fluid mb-4">
                    <img src="images/logos-footer.png" alt="" class="img-fluid">
                </div>
                <div class="col-md-5 col-lg-6">
                    <div class="row justify-content-end">
                        <div class="col-md-6 col-lg-7">

                            <nav class="mil-footer-menu mil-mb-60">
                                <ul>
<?php
foreach ($menu as $single) {
?>
                                    <li class="">
                                        <a href="<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
                                    </li>
<?php 
}
?>                                    
                                </ul>
                            </nav>

                        </div>
                    </div>
                </div>
            </div>
            <div class="template-info text-center" style="color: #fff;">
                <a href="https://www.nasledje.rs/" title=""><img src="images/logo-white.png" alt="Template"></a>
                <h4>Наслеђе</h4>
                <p>Ова страница начињена је и одржава се уз финансијску помоћ Европске уније. За њену садржину искључиво је одговоран уговарач пројеката, удружење Про.Ток21  и партнери - Група 484, Фондација Јелена Шантић и Национална коалиција за децентрализацију,  и иста садржина нужно не изражава ставове Европске уније. © 2025. Винско наслеђе Смедерева</p>
            </div>
        </div>
    </div>
</footer>