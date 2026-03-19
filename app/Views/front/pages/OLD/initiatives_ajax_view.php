<?php foreach($posts as $single){ ?>
                <a href="initiatives/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="innovation-items wow fadeInDown" data-wow-duration="1500ms"style="background: url(<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : 'images/innovation1.jpg'; ?>) no-repeat center center / cover">
                    <span class="innovation-shadow"></span>
                    <span class="innovation-plus">+</span>
                    <div class="innovation-content">
                        <div class="row">
                            <div class="col-8">
                                <div class="row white">
                                    <div class="col-6 text-right" style="background: url(images/vertical-yellow-line.png) no-repeat right center">
                                        <h2 class="f-5 extrabold text-uppercase"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h2>
                                    </div>
                                    <div class="col-6">
                                        <?php echo (isset($single['short_desc']) AND $single['short_desc'] != '') ? $single['short_desc'] : ''; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
<?php } ?>
