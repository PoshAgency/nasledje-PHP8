<?php
$uri = service('uri');
$menu_inner = $uri->setSilent()->getSegment(2);
$menu_segment = $uri->setSilent()->getSegment(1);
?>
<!-- cursor -->
<div class="mil-ball">
    <span class="mil-icon-1">
        <svg viewBox="0 0 128 128">
            <path d="M106.1,41.9c-1.2-1.2-3.1-1.2-4.2,0c-1.2,1.2-1.2,3.1,0,4.2L116.8,61H11.2l14.9-14.9c1.2-1.2,1.2-3.1,0-4.2	c-1.2-1.2-3.1-1.2-4.2,0l-20,20c-1.2,1.2-1.2,3.1,0,4.2l20,20c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9c1.2-1.2,1.2-3.1,0-4.2	L11.2,67h105.5l-14.9,14.9c-1.2,1.2-1.2,3.1,0,4.2c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9l20-20c1.2-1.2,1.2-3.1,0-4.2L106.1,41.9	z" />
        </svg>
    </span>
    <div class="mil-more-text">More</div>
    <div class="mil-choose-text">Сhoose</div>
</div>
<!-- cursor end -->
 
<!-- menu -->
<div class="mil-menu-frame">
    <!-- frame clone -->
    <div class="mil-frame-top">
        <a href="<?php echo base_url(); ?>" class="mil-logo"><img src="images/logo-white.png" alt="" class="img-fluid" /></a>
        <div class="mil-menu-btn">
            <span></span>
        </div>
    </div>
    <!-- frame clone end -->
    <div class="container">
        <div class="mil-menu-content">
            <div class="row">
                <div class="col-xl-5">

                    <nav class="mil-main-menu" id="swupMenu">
                        <ul>
<?php
foreach ($menu as $single) {
    if(isset($single['submenu'] ) AND count($single['submenu']) > 0){
?>
                            <li class="mil-has-children">
                                <a href="#."><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
                                <ul>
                            <?php
                            foreach($single['submenu'] as $single2){
                            ?>
                                    <li><a href="<?php echo (isset($single2['slug']) AND $single2['slug'] != '') ? $single2['slug'] : ''; ?>"><?php echo (isset($single2['title']) AND $single2['title'] != '') ? $single2['title'] : ''; ?></a></li>
                            <?php 
                            }
                            ?>
                                </ul>
                            </li>
<?php
    }else{
?>
                            <li class="<?php echo ($menu_segment == $single['slug']) ? 'mil-active' : ''; ?>"><a href="<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></li>
<?php 
    }
}
?>                            
                        </ul>
                    </nav>

                </div>
                <!-- <div class="col-xl-7">

                    <div class="mil-menu-right-frame">
                        <div class="mil-animation-in">
                            <div class="mil-animation-frame">
                                <div class="mil-animation mil-position-1 mil-scale" data-value-1="2" data-value-2="2"></div>
                            </div>
                        </div>
                        <div class="mil-menu-right">
                            <div class="row">
                                <div class="col-lg-8 mil-mb-60">

                                    <h6 class="mil-muted mil-mb-30">Projects</h6>

                                    <ul class="mil-menu-list">
                                        <li><a href="project-1.html" class="mil-light-soft">Interior design studio</a></li>
                                        <li><a href="project-2.html" class="mil-light-soft">Home Security Camera</a></li>
                                        <li><a href="project-3.html" class="mil-light-soft">Kemia Honest Skincare</a></li>
                                        <li><a href="project-4.html" class="mil-light-soft">Cascade of Lava</a></li>
                                        <li><a href="project-5.html" class="mil-light-soft">Air Pro by Molekule</a></li>
                                        <li><a href="project-6.html" class="mil-light-soft">Tony's Chocolonely</a></li>
                                    </ul>

                                </div>
                                <div class="col-lg-4 mil-mb-60">

                                    <h6 class="mil-muted mil-mb-30">Useful links</h6>

                                    <ul class="mil-menu-list">
                                        <li><a href="#." class="mil-light-soft">Privacy Policy</a></li>
                                        <li><a href="#." class="mil-light-soft">Terms and conditions</a></li>
                                        <li><a href="#." class="mil-light-soft">Cookie Policy</a></li>
                                        <li><a href="#." class="mil-light-soft">Careers</a></li>
                                    </ul>

                                </div>
                            </div>
                            <div class="mil-divider mil-mb-60"></div>
                            <div class="row justify-content-between">

                                <div class="col-lg-4 mil-mb-60">

                                    <h6 class="mil-muted mil-mb-30">Canada</h6>

                                    <p class="mil-light-soft mil-up">71 South Los Carneros Road, California <span class="mil-no-wrap">+51 174 705 812</span></p>

                                </div>
                                <div class="col-lg-4 mil-mb-60">

                                    <h6 class="mil-muted mil-mb-30">Germany</h6>

                                    <p class="mil-light-soft">Leehove 40, 2678 MC De Lier, Netherlands <span class="mil-no-wrap">+31 174 705 811</span></p>

                                </div>
                            </div>
                        </div>
                    </div>

                </div> -->
            </div>
        </div>
    </div>
</div>
<!-- menu -->

<div class="mil-frame">
    <div class="mil-frame-top">
        <a href="<?php echo base_url(); ?>" class="mil-logo"><img src="images/logo-black.png" alt="" class="img-fluid" /></a>
        <div class="mil-menu-btn">
            <span></span>
        </div>
    </div>
    <div class="mil-frame-bottom">
        <div class="mil-current-page"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></div>
        <div class="mil-back-to-top">
            <a href="#top" class="mil-link mil-dark mil-arrow-place">
                <span>Početak strane</span>
            </a>
        </div>
    </div>
</div>
