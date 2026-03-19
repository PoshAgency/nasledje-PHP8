<?php
$c=0;
foreach($all_posts as $single){
$c++;
?>
                    <div class="col-6 insights-item">
                        <a href="/insights/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="insights-item-content">
                            <h5><?php echo $single['category_title']; ?></h5>
                            <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                            <div class="date">
                                <span><?php echo (isset($single['updated_at']) AND $single['updated_at'] != '') ? date('d.m.Y', strtotime($single['updated_at'])) : ''; ?></span>
                            </div>
                            <p><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : word_limiter($single['content'], 50); ?></p>
                            <div class="hover-content">
                                <span class="next-btn button--fenrir">
                                    <svg aria-hidden="true" class="progress" width="70" height="70" viewBox="0 0 70 70">
                                        <path class="progress__circle" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z"></path>
                                        <path class="progress__path" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z" pathLength="1"></path>
                                    </svg>
                                    <img src="images/arrow-right-second-color.svg" alt="Next" class="img-fluid">
                                </span>
                            </div>
                        </a>
                    </div>

<?php } ?>
