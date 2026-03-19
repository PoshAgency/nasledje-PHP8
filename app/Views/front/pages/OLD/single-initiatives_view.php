<!DOCTYPE html>
<html lang="en">

<head>
  <?php echo view('front/templates/head.php'); ?>
</head>

<body class="initiative-full-page">
<?php echo view('front/templates/header.php'); ?>
<article class="entry">
    <div class="entry-content">
        <div class="sticky-sub-menu second-bg">
            <ul class="sticky-sub-menu-content">
              <li class="nav-item"><a class="nav-link" href="<?php echo current_url(); ?>#section_1">О ИНИЦИЈАТИВИ</a></li>
<?php
$c=1;
foreach ($sections as $single) {
$c++;
?>
              <li class="nav-item"><a class="nav-link" href="<?php echo current_url(); ?>#section_<?php echo $c; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></li>
<?php } ?>
              <li class="nav-item"><a class="nav-link" href="<?php echo current_url(); ?>#pokreniinicijativuforma">ПОТПИШИ</a></li>

            </ul>
        </div>
        <div class="white-bg pt-6 pt-lg-8 pb-4 pb-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <header class="entry-header text-center">
                            <h2 class="entry-title display-4 font-weight-bold"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h2>
                            <div class="entry-meta-top">
                                <span class="entry-meta-date black-color"><i class="far fa-clock"></i><?php echo srb_date($current['published']); ?></span>
                            </div>
                        </header>
                    </div>
                </div>
            </div>
        </div>
        <div class="white-bg">
            <div class="container">
              <div class="single-post-featured-img" style="background: url(<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>) no-repeat center center /cover;"></div>
            </div>
        </div>
        <div class="container mt-6 main-content-section">
            <div id="section_1" class="row justify-content-lg-center anchor-part">
                <div class="col-lg-8">
                    <p class="lead"><?php echo (isset($current['first_title']) AND $current['first_title'] != '') ? $current['first_title'] : ''; ?></p>
                    <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                </div>
            </div>
<?php
$c=0;
foreach($sections as $single) {
$c++;
?>

            <div id="section_<?php echo $c+1; ?>" class="row justify-content-lg-center anchor-part post-text">
                <div class="col-lg-8">
                    <h2><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h2>
                    <?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?>
                </div>
            </div>
<?php
}
?>
        <div id="sekcija-23" class="row author-section justify-content-lg-center anchor-part">
          <div class="col-lg-8">
            <footer class="entry-footer">
              <div class="entry-author-container">
                <div class="row">
                  <div class="col-md-3">
                    <div class="author-image">
                        <img class="rounded-circle avatar mb-3 avatar-200 photo" alt="Amjad Ali" src="<?php echo (isset($author['image']) AND $author['image'] != '') ? $author['image'] : 'img/logo-protok21.png'; ?>" srcset="<?php echo (isset($author['image']) AND $author['image'] != '') ? $author['image'] : 'img/logo-protok21.png'; ?> 2x" height="200" width="200">
                    </div>
                  </div>
                  <div class="col-md-9"><small class="caps">Иницијатор</small>
                    <h5 class="mb-2"><a target="_blank" href="https://protok21.org.rs/" title="Protok21" rel="author"><?php echo (isset($author['title']) AND $author['title'] != '') ? $author['title'] : ''; ?></a></h5>
                    <p><?php echo (isset($author['description']) AND $author['description'] != '') ? $author['description'] : ''; ?></p>
                    <!-- <ul class="list-inline mb-0">
                      <li class="list-inline-item"><a href="http://www.amjadalii.com"><i class="fa fa-link"></i></a></li>
                      <li class="list-inline-item"><a href="http://www.amjadalii.com"><i class="fab fa-instagram"></i></a></li>
                      <li class="list-inline-item"><a href="http://www.amjadalii.com"><i class="fab fa-twitter"></i></a></li>
                      <li class="list-inline-item"><a href="http://www.amjadalii.com"><i class="fab fa-medium-m"></i></a></li>
                    </ul> -->
                  </div>
                </div>
              </div>
            </footer>
          </div>
        </div>
        <div id="pokreniinicijativuforma" class="form-section row justify-content-lg-center anchor-part mt-5">
          <div class="col-lg-8">
            <div class="main-bg px-5 py-5" id="comments">
              <h1 class="mb-3 white-color">Подржи иницијативу</h1>
              <!-- <p class="mb-5 white-color">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum cumque voluptatum eaque delectus totam molestiae deserunt quia quae?</p> -->
              <div class="comment-respond" id="respond">
                <form class="comment-form bg-white px-4 px-lg-5 py-5 py-lg-6" method="POST" id="contacts-form" action="register/pridruzi_se_inicijativi" method="post" novalidate="">
                  <p class="form-group">
                    <label for="firstname">Име....<span class="required">*</span></label>
                    <input class="form-control" id="firstname" name="firstname" type="text" value="" required="required">
                  </p>
                  <p class="form-group">
                    <label for="lastname">Презиме....<span class="required">*</span></label>
                    <input class="form-control" id="lastname" name="lastname" type="text" value="" required="required">
                  </p>
                  <p class="form-group">
                    <label for="address">Адреса....</label>
                    <input class="form-control" id="address" name="address" type="text" value="">
                  </p>
                  <p class="form-group">
                    <label for="email">Емаил....<span class="required">*</span></label>
                    <input class="form-control" id="email" name="email" type="text" value="" required="required">
                  </p>
                  <p class="form-group">
                    <label for="comment">Порука....</label>
                    <textarea class="form-control" id="comment" name="message" cols="45" rows="5"></textarea>
                  </p>
                  <input type="hidden" name="initiatives_posts_id" value="<?php echo $current['id']; ?>">
                  <input type="hidden" name="initiative" value="<?php echo $current['title']; ?>">
                  <p class="form-submit"><button type="submit" class="btn btn-outline-black" href="#">Пошаљи</button></p>
                </form>
              </div>
              <!-- #respond-->
            </div>
            <!-- End Comments Area-->
          </div>
        </div>
      </div>
    </div>
  </article>
  <?php echo view('front/templates/newsletter.php'); ?>
  <?php echo view('front/templates/footer.php'); ?>
  <!-- <?php echo view('front/templates/popups.php'); ?> -->

<script>
/* NEWSLETTER FORM */
$('#contacts-form').on('submit', function(e){
    console.log('contacts-form submit');
    e.preventDefault();
    var form = $(this);
    var url = form.attr('action');
    var button = form.find('button[type=submit]');
    button.addClass('btn--loading');
    $('.span-error').remove();

    $.ajax({
        type: "POST",
        url: url,
        data: form.serialize(),
        dataType: "json",
        success: function(data) {
            console.log(data);
            if(data.success){
                console.log('SUCCESS');
                app_msg('Zahtev uspešno poslat.', 2500);
                button.removeClass('btn--loading');
                form.trigger('reset');
                // window.location = '/thank-you'
            }else{
                console.log('NO SUCCESS');
                if(data.message){
                    app_msg(data.message, 2500);
                }else{
                    if(data.json){
                        $.each(data.json, function(key, val){
                            $('#contacts-form [name=' + key + "]").addClass('error');
                            $('#contacts-form [name=' + key + "]").parent().append('<span class="span-error">' + val + '</span>');
                        });
                    }else{
                        app_msg("Email polje je obavezno", 2500);
                    }
                }
                button.removeClass('btn--loading');
            }
        },
        error: function(result) {
            console.log('ERROR WITH PHP');
            console.log(result.responseJSON);
            app_msg('Desila se greška. Pokušajte ponovo', 2500);
            button.removeClass('btn--loading');
        }
    });
});

</script>
</body>
</html>