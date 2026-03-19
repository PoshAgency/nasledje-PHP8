<!DOCTYPE html>
<html lang="zxx">

<head>

<?php echo view('front/templates/head.php'); ?>

<style>
/* Tags Filter Styles */
.mil-category-list .tag-filter-btn {
    cursor: pointer;
    transition: all 0.3s ease;
}

.mil-category-list .tag-filter-btn:hover {
    opacity: 0.8;
}

/* Loading Animation */
.mil-preloader {
    display: inline-block;
    position: relative;
    width: 80px;
    height: 80px;
}

.mil-load {
    display: inline-block;
    width: 64px;
    height: 64px;
    margin: 8px;
    border-radius: 50%;
    border: 6px solid #000;
    border-color: #000 transparent #000 transparent;
    animation: mil-spin 1.2s linear infinite;
}

@keyframes mil-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Fade in animation for filtered items */
.category-item {
    animation: fadeInUp 0.6s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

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
                <div class="mil-inner-banner mil-p-0-60">
                    <div class="mil-banner-content mil-up">
                        <!-- <div class="mil-animation-frame">
                            <div class="mil-animation mil-position-4 mil-dark mil-scale" data-value-1="6" data-value-2="1.4"></div>
                        </div> -->
                        <div class="container">
                            <ul class="mil-breadcrumbs mil-mb-60">
                                <li><a href="<?php echo base_url(); ?>">Početna</a></li>
                                <li><a href="digitalizovano_nasledje">Digitalizovano nasledje</a></li>
                            </ul>
                            <h1 class="mil-mb-60">Digitalizovano <span class="mil-thin">nasledje</span></h1>
                        </div>
                    </div>
                </div>
                <!-- banner end -->

                <!-- blog -->
                <section>
                    <div class="container mil-p-120-120">
                        <div class="row align-items-center mil-mb-30">
                            <div class="col-lg-4 mil-mb-30">
                                <h3 class="mil-up">Filter:</h3>
                            </div>
                            <div class="col-lg-8 mil-mb-30">
                                <div class="mil-adaptive-right mil-up">
                                    <ul class="mil-category-list" id="tags-filter-list">
                                        <?php
                                        if(isset($tags) && !empty($tags)) {
                                            foreach($tags as $tag) {
                                        ?>
                                            <li><a class="tag-filter-btn" data-no-swup href="javascript:;" data-tag-slug="<?php echo $tag['slug']; ?>"><?php echo htmlspecialchars($tag['title']); ?></a></li>
                                        <?php
                                            }
                                        }
                                        ?>
                                        <li><a href="javascript:;" data-no-swup class="tag-filter-btn mil-active" data-tag-slug="all">SVE</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="categories-container">
<?php
foreach($all_categories as $single) {
?>
                            <div class="col-lg-12 category-item">
                                <a href="digitalizovano_nasledje/kategorija/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="mil-blog-card mil-blog-card-hori mil-more mil-mb-60">
                                    <div class="mil-cover-frame mil-up">
                                        <img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="cover">
                                    </div>
                                    <div class="mil-post-descr">
                                        <!-- <div class="mil-labels mil-up mil-mb-30"> -->
                                            <!-- <div class="mil-label mil-upper mil-accent">Smederevo</div> -->
                                            <!-- <div class="mil-label mil-upper"><?php echo srb_date($single['published']); ?></div> -->
                                        <!-- </div> -->
                                        <h4 class="mil-up mil-mb-30"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h4>
                                        <p class="mil-post-text mil-up mil-mb-30"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></p>
                                        <div class="mil-link mil-dark mil-arrow-place mil-up">
                                            <span>Detaljnije</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
<?php
}
?>
                            <!-- <div class="col-lg-12">
                                <div class="mil-pagination">
                                    <a href="blog-inner.html" class="mil-pagination-btn mil-active">1</a>
                                    <a href="blog-inner.html" class="mil-pagination-btn">2</a>
                                    <a href="blog-inner.html" class="mil-pagination-btn">3</a>
                                    <a href="blog-inner.html" class="mil-pagination-btn">4</a>
                                    <a href="blog-inner.html" class="mil-pagination-btn">5</a>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </section>
                <!-- blog end -->

                <?php echo view('front/templates/footer.php'); ?>

                <!-- hidden elements -->
                <div class="mil-hidden-elements">
                    <div class="mil-dodecahedron">
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="mil-pentagon">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="mil-arrow">
                        <path d="M 14 5.3417969 C 13.744125 5.3417969 13.487969 5.4412187 13.292969 5.6367188 L 13.207031 5.7226562 C 12.816031 6.1136563 12.816031 6.7467188 13.207031 7.1367188 L 17.070312 11 L 4 11 C 3.448 11 3 11.448 3 12 C 3 12.552 3.448 13 4 13 L 17.070312 13 L 13.207031 16.863281 C 12.816031 17.254281 12.816031 17.887344 13.207031 18.277344 L 13.292969 18.363281 C 13.683969 18.754281 14.317031 18.754281 14.707031 18.363281 L 20.363281 12.707031 C 20.754281 12.316031 20.754281 11.682969 20.363281 11.292969 L 14.707031 5.6367188 C 14.511531 5.4412187 14.255875 5.3417969 14 5.3417969 z" />
                    </svg>

                    <svg width="250" viewBox="0 0 300 1404" fill="none" xmlns="http://www.w3.org/2000/svg" class="mil-lines">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1 892L1 941H299V892C299 809.71 232.29 743 150 743C67.7096 743 1 809.71 1 892ZM0 942H300V892C300 809.157 232.843 742 150 742C67.1573 742 0 809.157 0 892L0 942Z" class="mil-move" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M299 146V97L1 97V146C1 228.29 67.7096 295 150 295C232.29 295 299 228.29 299 146ZM300 96L0 96V146C0 228.843 67.1573 296 150 296C232.843 296 300 228.843 300 146V96Z" class="mil-move" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M299 1H1V1403H299V1ZM0 0V1404H300V0H0Z" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M150 -4.37115e-08L150 1404L149 1404L149 0L150 -4.37115e-08Z" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M150 1324C232.29 1324 299 1257.29 299 1175C299 1092.71 232.29 1026 150 1026C67.7096 1026 1 1092.71 1 1175C1 1257.29 67.7096 1324 150 1324ZM150 1325C232.843 1325 300 1257.84 300 1175C300 1092.16 232.843 1025 150 1025C67.1573 1025 0 1092.16 0 1175C0 1257.84 67.1573 1325 150 1325Z" class="mil-move" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M300 1175H0V1174H300V1175Z" class="mil-move" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M150 678C232.29 678 299 611.29 299 529C299 446.71 232.29 380 150 380C67.7096 380 1 446.71 1 529C1 611.29 67.7096 678 150 678ZM150 679C232.843 679 300 611.843 300 529C300 446.157 232.843 379 150 379C67.1573 379 0 446.157 0 529C0 611.843 67.1573 679 150 679Z" class="mil-move" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M299 380H1V678H299V380ZM0 379V679H300V379H0Z" class="mil-move" />
                    </svg>
                </div>
                <!-- hidden elements end -->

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

    <!-- Tags Filter AJAX -->
    <script>
    $(document).ready(function() {
        // Handle tag filter clicks
        $('.tag-filter-btn').on('click', function(e) {
            e.preventDefault();

            var $this = $(this);
            var tagSlug = $this.data('tag-slug');

            // Update active state
            $('.tag-filter-btn').removeClass('mil-active');
            $this.addClass('mil-active');

            // Show loading state
            $('#categories-container').html('<div class="col-lg-12"><div class="mil-center mil-p-60-60"><p class="mil-mt-30">Učitavanje...</p></div></div>');

            // Make AJAX request
            $.ajax({
                url: '<?php echo base_url(); ?>/digitalizovano_nasledje/filter_by_tag',
                type: 'POST',
                dataType: 'json',
                data: {
                    tag_slug: tagSlug,
                    start: 0,
                    limit: 100
                },
                success: function(response) {
                    if (response.success) {
                        // Update the categories container
                        $('#categories-container').html(response.html);

                        // Smooth scroll to results
                        // $('html, body').animate({
                        //     scrollTop: $('#categories-container').offset().top - 100
                        // }, 500);

                        // Reinitialize animations if needed
                        if (typeof gsap !== 'undefined') {
                            gsap.fromTo('.category-item',
                                { opacity: 0, y: 30 },
                                { opacity: 1, y: 0, duration: 0.6, stagger: 0.1 }
                            );
                        }
                    } else {
                        $('#categories-container').html('<div class="col-lg-12"><div class="mil-center mil-p-60-60"><h4>Greška pri učitavanju</h4><p>Molimo pokušajte ponovo.</p></div></div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#categories-container').html('<div class="col-lg-12"><div class="mil-center mil-p-60-60"><h4>Greška pri učitavanju</h4><p>Molimo pokušajte ponovo.</p></div></div>');
                }
            });
        });
    });
    </script>

</body>

</html>
