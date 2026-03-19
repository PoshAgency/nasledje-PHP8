<?php
$c=0;
foreach($posts as $single){
$c++;
?>
            <div class="col-6">
                <a class="swiper-slide img-round-shadow mb-3 wow fadeInDown" data-wow-delay="0.<?php echo $c; ?>s" href="media/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                    <div class="row">
                        <div class="col-6 pl-0"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="" class="img-fluid slide-img" /></div>
                        <div class="col-6 flex flex-column pl-0">
                            <div class="slider-content">
                                <div class="slider-single-content">
                                    <h5 class="mb-0 f-1 blue"><?php echo (isset($single['published']) AND $single['published'] != '') ? date("F d, Y", strtotime($single['published'])) : ''; ?></h5>
                                    <h3 class="mb-3"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                                    <p><?php echo word_limiter(strip_tags($single['short_desc']), 20); ?></p>
                                </div>
                            </div>
                            <div class="slider-bottom">
                                <p class="slider-category"><?php echo (isset($single['category']) AND $single['category'] != '') ? $single['category'] : ''; ?></p>
                                <span class="slider-type-icon"><img src="images/<?php echo (isset($single['video']) AND $single['video'] == 1) ? 'play' : 'right-button-arrow'; ?>.png" alt="" class="img-fluid" /></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
<?php } ?>
