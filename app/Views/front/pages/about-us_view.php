<!DOCTYPE html>
<html lang="zxx">

<head>

<?php echo view('front/templates/head.php'); ?>

</head>

<body>

    <!-- wrapper -->
    <div class="mil-wrapper" id="top">

        <!-- scrollbar progress -->
        <div class="mil-progress-track">
            <div class="mil-progress"></div>
        </div>
        <!-- scrollbar progress end -->

        <?php echo view('front/templates/header.php'); ?>

        <!-- content -->
        <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <div class="mil-inner-banner">
                    <div class="mil-banner-content mil-up">
                        <div class="container">
                            <ul class="mil-breadcrumbs mil-mb-60">
                                <li><a href="<?php echo base_url(); ?>">Početna</a></li>
                                <li><a href="o-platformi">O platformi</a></li>
                            </ul>
                            <h1 class="mil-mb-60">O <span class="mil-thin">platformi</span></h1>
                        </div>
                    </div>
                </div>
                <!-- banner end -->

                <!-- project -->
                <section class="mil-p-60-0">
                    <div class="mil-image-frame mil-fw mil-up">
                        <img src="images/o-projektu-header.jpg" alt="image">
                    </div>
                    <div class="container mil-p-0-120" id="project">
                        <div class="mil-p-120-0">
                            <div class="row justify-content-between mil-p-120-120">
                                <div class="col-lg-5">
                                    <h3 class="mil-up mil-mb-60">Ко смо, шта смо, и - колико вредимо?</h3>
                                </div>
                                <div class="col-lg-6">
                                    <p class="mil-up mil-mb-30">Одговори леже у свему што је овде икада било пре нас, и што нас данас чини баш оваквима какви јесмо.</p>
                                    <p class="mil-up mil-mb-30">Ако не знамо шта нам претходи, у шта смо уткани, можемо ли себе вредновати, поштовати, па и мењати и унапређивати?</p>
                                    <p class="mil-up">Платформа на којој се налазите има намеру да постане дигитална оаза материјалног и нематеријалног наслеђа. Старо знање за ново време.</p>
                                    <p class="mil-up">Дигитализована грађа из установа културе и институција, нови начини њеног излагања, и сваки други нови приступ темама нашег наслеђа у будућности – мисија су платформе наслеђе.рс.</p>
                                    <p class="mil-up">Сво сачувано наслеђе налази се у институцијама које су партнери у овом подухвату. Музеј у Смедереву, Историјски архив у Смедереву, Народна библиотека Смедерево, као и Регионални завод за заштиту споменика посвећени су очувању овог наслеђа, а део тога несебично деле са грађанима и грађанкама путем наше плаформе.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- project end -->

                <?php echo view('front/templates/footer.php'); ?>

            </div>
        </div>
        <!-- content -->
    </div>
    <!-- wrapper end -->

    <!-- jQuery js -->
    <script src="js/plugins/jquery.min.js"></script>
    <!-- swup js -->
    <script src="js/plugins/swup.min.js"></script>
    <!-- swiper js -->
    <script src="js/plugins/swiper.min.js"></script>
    <!-- fancybox js -->
    <script src="js/plugins/fancybox.min.js"></script>
    <!-- gsap js -->
    <script src="js/plugins/gsap.min.js"></script>
    <!-- scroll smoother -->
    <script src="js/plugins/smooth-scroll.js"></script>
    <!-- scroll trigger js -->
    <script src="js/plugins/ScrollTrigger.min.js"></script>
    <!-- scroll to js -->
    <script src="js/plugins/ScrollTo.min.js"></script>
    <!-- ashley js -->
    <script src="js/main.js"></script>

</body>

</html>
