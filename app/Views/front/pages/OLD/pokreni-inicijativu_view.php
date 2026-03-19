<?php
create_session_nums();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php echo view('front/templates/head.php'); ?>
<style>
.sum {
	color: red;
}
.span-error {
	font-size: 12px;
	color: red;
}
</style>
</head>

<body class="template-page">
  <?php echo view('front/templates/header.php'); ?>
<article class="entry">
    <div class="entry-content">
        <!-- Hero-->
        <!-- <div class="seventy-five-percent">
            <div class="container py-lg-5 pt-md-7 pb-md-5 pt-5 pb-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h1 class="my-4 text-white">Постани лидер промене!</h1>
                        <p class="pb-4">Никада није било лакше иницирати и спровести своју идеју. Немој чекати да се неко други покрене. Сада је време да преузмеш иницијативу и будеш лидер промене. Заједно, можемо створити град који се поноси својим иновацијама и напретком. Иницирај и спроведи своју идеју данас, јер твоје место заслужује најбоље.</p>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="mt-lg-7 mb-lg-5 mt-md-6 mb-md-5 my-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <!-- <p class="text-light-red font-weight-bold mb-3">Based in Serbia, working internationally</p> -->
                        <h1 class="mb-3"><?php echo (isset($current['hero_title']) AND $current['hero_title'] != '') ? $current['hero_title'] : ''; ?></h1>
                        <p class="pb-4"><?php echo (isset($current['description']) AND $current['description'] != '') ? $current['description'] : ''; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-lg-8 mb-lg-9 my-md-7 my-5">
            <div class="row gx-5">
                <div class="col-lg-12 mb-5"><h2 class="pink">Како покренути иницијативу у 4 корака:</h2></div>
                <div class="col-lg-6 mb-lg-0 mb-md-5 mb-5"><img src="<?php echo (isset($current['mob_cover_image']) AND $current['mob_cover_image'] != '') ? $current['mob_cover_image'] : ''; ?>" alt="featured-box"></div>
                <div class="col-lg-6 my-auto">
                    <?php 
                    $c=0; 
                    foreach($sections as $single){
                        $c++;
                    ?>
                    <div class="pr-lg-5">
                        <h5 class="mb-4">0<?php echo $c; ?>.</h5>
                        <h3 class="mb-4"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                        <div class="mb-6"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="bg-solitaire px-5 py-5">
            <!-- <p class="mb-5">Pellentesque sagittis nibh venenatis sapieni congue consectetur. Integer nulla nunc, efficitur sit amet sagittis sed, suscipit et magna. Nulla porttitor neque non dapibus nec elit tristique sagittis.</p> -->
            <div class="row">
                <div class="col-md-6 offset-3">
                    <h1 class="mb-3">Покрени иницијативу </h1>
                    <div class="bg-white px-4 px-lg-5 py-5 py-lg-6">
                        <form id="initiative_form" action="register/pokreni_inicijativu" method="post" novalidate="">
                            <div class="mb-3 mb-lg-4">
                                <input class="form-control input-outline" id="initiativename" type="text" name="initiativename" placeholder="Назив иницијативе ">
                            </div>
                            <div class="mb-3 mb-lg-4">
                                <textarea class="form-control input-outline" id="initiativedesc" rows="6" cols="50" name="initiativedesc" placeholder="Опис иницијативе"></textarea>
                            </div>
                            <div class="mb-3 mb-lg-4">
                                <input class="form-control input-outline" id="initiativegoal" type="text" name="initiativegoal" placeholder="Циљ иницијативе">
                            </div>
                            <div class="mb-3 mb-lg-4">
                                <input class="form-control input-outline" id="contactname" type="text" name="contactname" placeholder="Име и презиме контакт лица">
                            </div>
                            <div class="mb-3 mb-lg-4">
                                <input class="form-control input-outline" id="emailaddress" type="email" name="emailaddress" placeholder="Емаил адреса">
                            </div>
                            <div class="mb-3 mb-lg-4">
                                <input class="form-control input-outline" id="phone" type="text" name="phone" placeholder="Број телефона">
                            </div>
                            <div class="form-group">
                                <div class="row gx-5">
                                    <div class="col-lg-4">
                                        <div class="mb-lg-4">
                                            <button type="submit" class="btn btn-outline rounded-0 d-block d-md-inline-block">Пошаљи</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="text-dark text-right captcha-container">
                                            <label><input type="text" value="<?php echo session('broj1'); ?>" class="capnum1" readonly style="width: 25px;border: none;user-select: none;text-align: center;">&nbsp; + &nbsp;<?php echo session('broj2'); ?>&nbsp; = &nbsp;<input type="text" value="" name="sum" class="capnum2" style="width: 60px;border: 1px solid #ccc;height: 35px;text-align: center;"></label>
                                            <p class="mb-0"><small class="sum"></small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>

<?php echo view('front/templates/footer.php'); ?>

<script>
/* ACCOUNT FORM SAVE */
$('#initiative_form').on('submit', function(e){
	console.log('account_form submit');
	e.preventDefault();
	var form = $(this);
	var url = form.attr('action');
	var button = form.find('button[type=submit]');
    button.addClass('btn--loading');
	var formData = new FormData(this);

    // console.log(form.serialize());

    $.ajax({
        type: "POST",
        url: url,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data) {
            console.log(data);
            if(data.success){
                console.log('SUCCESS');
                app_msg('Ваш захтев за покретање иницијативе је прослеђен. Хвала на издвојеном времену.', 2500);
                form.trigger('reset');
                button.removeClass('btn--loading');
            }else{
                console.log('NO SUCCESS');
                // button.removeClass('btn--loading');
                app_msg("Проверите сва поља", 2500);
                // if(data.message){
                //     app_msg(data.message, 2500);
                // }else if($('#initiative_form input[name=email]') == ''){
                //     app_msg("Email polje je obavezno", 2500);
                // }
                if(data.json){
                    $.each(data.json, function(key, val){
                        if(key == 'sum'){
                            $('.sum').text(val);
                            return;
                        }else{
                            // $('.sum').text('');
                            $('#initiative_form [name=' + key + "]").addClass('error');
                            $('#initiative_form [name=' + key + "]").parent().find('.span-error').remove();
                            $('#initiative_form [name=' + key + "]").parent().append('<span class="span-error">' + val + '</span>');
                        }
                    });
                }
                button.removeClass('btn--loading');

            }
        },
        error: function(result) {
            console.log('ERROR WITH PHP');
            console.log(result.responseJSON);
            app_msg('Something went wrong! Please try again', 2500);
            button.removeClass('btn--loading');
        }
    });
});

</script>
</body>
</html>