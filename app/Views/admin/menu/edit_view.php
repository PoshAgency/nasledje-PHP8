<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>
<style>
textarea + .input-label {
	top: -20px;
}
#main_form h3.mb-3 {
	font-size: 16px !important;
}
textarea.line-input {
	font-size: 14px;
}
.nestable-buttons {
	min-width: 102px;
}
</style>
<link href="admin_assets_new/css/nestable.css" rel="stylesheet">
<style>
.dd3-content, .dd3-handle {
	background: rgba(0,0,0,0);
}
.item-status {
	width: 100%;
	height: 100%;
	display: block;
	top: 0;
	position: absolute !important;
	border-radius: 0;
	right: 0;
	z-index: 0;
	opacity: 0.2;
    pointer-events: none !important;
}
.bg-warning {
	background: orange;
}
.bg-success {
	background: green;
}
.bg-danger {
	background: red;
}
.select_pages {
	position: absolute;
	top: 10px;
	right: 25px;
	cursor: pointer;
	z-index: 1;
}
.select_pages:hover {
    opacity: 0.4;
}
.dd3-content, .dd3-handle {
	background: rgba(0,0,0,0);
}
.pages_list a {
    padding: 10px;
    border-bottom: 1px solid #f8f8f8;
    font-size: 14px;
}
.pages_list a:hover {
    background: #f8f8f8;
}
.pages_list {
    max-height: 330px;
    overflow: auto;
}
.separator {
	border-bottom: 1px solid #ffffff21;
}
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-0">
        <div class="container pt-5">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
            </div>
            <hr class="mt-5 mb-4">
            <div class="row mb-80" style="flex-wrap: nowrap">
                <div class="col pl-5" style="width: 100% !important">
                    <div class="row main-form w100">
                        <div class="col-6">
                            <h4 class="card-title">MENU</h4>
                            <div class="dd" id="nestable3">
                                <?php
                                $data['tree_table'] = $menu;
                                echo view('admin/menu/menu_items_view', $data);
                                ?>
                            </div>
                            <p class="m-b-lg">
                                <input type="hidden" id="current_order">
                                <!-- <button type="button" class="btn btn-xs black-bg white mt-1 save_order">Save menu order</button> -->
                            </p>
                        </div>
                        <div class="col-6 pl-5">
                            <div class="card">
                                <div class="card-body section-order">
                                    <h4 class="mb-0 card-title">New menu item</h4>
                                    <p class="mb-4 text-muted"><small>You can also type in custom Title and URL</small></p>
                                    <form id="form_save" method="post" action="admin/data/save" autocomplete="off">
                                        <div class="form-group row mb-2 drop">
                                            <label for="title" class="col-12 f-14 text-left control-label col-form-label">Title *</label>
                                            <div class="col-12">
                                                <span class="select_pages" data-popup="select-page-popup"><img src="admin_assets_new/images/circle-arrow-opened.svg" alt="" class="img-fluid" /></span>
                                                <input name="title" type="text" class="line-input slug_source select_page_button" id="title" placeholder="Title" required value="">
                                                <input name="slug" type="text" class="line-input mt-0" id="slugg" placeholder="url" value="">
                                                <small class="f-10 midGray mb-2">Info: if contains https, http or www - url will be opened in new tab.</small>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <label for="description" class="col-12 f-14 text-left control-label col-form-label">Description *</label>
                                            <div class="col-12">
                                                <textarea class="line-input" name="description" id="description" placeholder="Enter"></textarea>
                                            </div>
                                        </div>
                                        <div class="checkbox mb-2">
                                            <input type="checkbox" id="is_title1" onchange="$(this).is(':checked') ? $('#is_title').val(1) : $('#is_title').val(0)">
                                            <label for="is_title1" class="f-14">Is title?</label>
                                            <input type="hidden" name="is_title" id="is_title" value="0">
                                        </div>
                                        <div class="checkbox mb-5">
                                            <input type="checkbox" id="megamenu1" onchange="$(this).is(':checked') ? $('#megamenu').val(1) : $('#megamenu').val(0)">
                                            <label for="megamenu1" class="f-14">Mega menu?</label>
                                            <input type="hidden" name="megamenu" id="megamenu" value="0">
                                        </div>
                                        <div class="form-group row">
                                            <label for="status" class="col-12 f-14 text-left control-label col-form-label">Status</label>
                                            <div class="col-12">
                                                <select name="status" id="status" required class="line-select f-14">
                                                    <option value="">Select</option>
                                                    <option value="0">Active</option>
                                                    <option value="1">Draft</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 flex aic jcr">
                                                <input type="hidden" name="id" id="id" value="0">
                                                <input type="hidden" name="menu" id="menu" value="<?php echo isset($current['id']) ? $current['id'] : 0; ?>">
                                                <button type="submit" class="btn black-bg white mt-2 px-5">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=90"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="admin_assets_new/js/jquery.nestable_categories.js"></script>
<script>
$('[name="popup_image"]').on('change click', function(){
   $(this).closest('form').find('[type="submit"]').attr('disabled', false);
   $(this).closest('form').find('[type="submit"]').prop('disabled', false);
});
function custom_select_dropdown(xx){
    console.log('radi drop');
    xx.closest('.dropdown').find('.dropdown-value').html(xx.text())
    xx.closest('.dropdown').find('.announcement_color_val').val(xx.data('val'));
}
/*
 NESTABLE
*/
var updateOutput = function (e) {
    console.log('updateOutput');
    console.log(e);
    var list = e.length ? e : $(e.target),
    output = list.data('output');
    if (window.JSON) {
        output.val(window.JSON.stringify(list.nestable('serialize')));
        setTimeout(function(){
            save_order();
            console.log('auto saved order');
        }, 50);
    } else {
        output.val('JSON browser support required!');
    }
};
$('#nestable3').nestable({group: 3}).on('change', updateOutput);

// output initial serialised data
updateOutput($('#nestable3').data('output', $('#current_order')));
console.log(updateOutput($('#nestable3').data('output', $('#current_order'))));

$('#nestable-menu').on('click', function (e) {
    var target = $(e.target),
    action = target.data('action');
    if (action === 'expand-all') {
        $('.dd').nestable('expandAll');
    }
    if (action === 'collapse-all') {
        $('.dd').nestable('collapseAll');
    }
});

/*
 SUBMIT FORM
*/
$('#form_save').on('submit', function (e) {
    e.preventDefault();
    console.log('form_save');
    var new_title = $('#title').val();
    var new_language = $('#language').val();
    $('#form_save button[type=submit]').addClass('btn--loading');
    $.ajax({
        type: "POST",
        url: "admin/menu/save",
        data: $(this).serialize(),
        dataType: "json",
        success: function(data){
            console.log(data);
            if(data.success){
                console.log('SUCCESS');
                // $("button[data-id='" + data.edit_id + "']").parent().find('img').attr('src', new_language == 1 ? 'style_admin/cz.png' : 'style_admin/en.png');
                $("button[data-id='" + data.inserted_id + "']").closest('.dd3-item').find('.only_title').text(new_title);
                $(".dd-item[data-id='" + data.inserted_id + "'] span.item-status").removeClass('bg-danger').removeClass('bg-warning').removeClass('bg-info').removeClass('bg-success');
                switch (data.post.status) {
                    case "0":
                        new_style = "";
                        titlee = "Active";
                        break;
                    case "1":
                        new_style = "bg-warning";
                        titlee = "Draft";
                        break;
                    // case "2":
                    //     new_style = "bg-success";
                    //     titlee = "Active";
                    //     break;
                    default:
                        new_style = "";
                        titlee = "Active";
                }
                $(".dd-item[data-id='" + data.inserted_id + "'] span.item-status").addClass(new_style);
                $(".dd-item[data-id='" + data.inserted_id + "'] span.item-status").attr('title', titlee);

                $('#id').val(0);
                $('#title').val('');
                $('#language').val('');
                $('#slugg').val('');
                $('#description').val('');
                $('#is_title').val(0);
                $('#is_title1').prop('checked', false);
                $('#megamenu').val(0);
                $('#megamenu1').prop('checked', false);
                // $('#status').val(2);
                $('#image').val('');
                $('#header_image').val('');
                $('.add_image').attr('src', 'style_admin/assets/images/no_photo.jpg');
                $('.add_header_image').attr('src', 'style_admin/assets/images/no_photo.jpg');
                setTimeout(function(){
                    $('#form_save button[type=submit]').removeClass('btn--loading');
                },500);
                app_msg('Data saved');
                // var new_lang = new_language == 1 ? "style_admin/cz.png" : "style_admin/en.png";
                $(".dd3-item[data-id='" + data.inserted_id + "']").length == 0 ? $('#nestable3 .dd-list:first').append('<li class="dd-item dd3-item" data-id="' + data.inserted_id + '"><div class="dd-handle dd3-handle">&nbsp;</div><div class="dd3-content"><div class="dd3-flex"><span class="only_title">' + new_title + '</span><div class="nestable-buttons"><span class="item-status"></span><button class="btn btn-xs white-bg black no-border edit_button" data-id="' + data.inserted_id + '">Edit</button><button class="btn btn-xs red-bg no-border remove_button" data-id="' + data.inserted_id + '">×</button></div></div></div></li>') : '';
            } else {
                console.log('NO SUCCESS');
                app_msg('Data not saved');
            }
        },
        error: function(result){
            console.log('ERROR WITH PHP');
            app_msg('Error PHP');
        }
    });
});

$('body').on('click', '.edit_button', function() {
	console.log('edit_button');
	get_single($(this).data('id'));
});

$('body').on('click', '.remove_button', function() {
	console.log('remove_button');
    var id = $(this).data('id');
    var parent = $(this).closest('.dd3-item');

    $.ajax({
        type: 'POST',
        url: 'admin/menu/ajax_delete/MenuItems/' + id,
        data: {
            id
        },
        dataType: 'json',
        success: function (data) {
            console.log('Success');
            parent.remove();
        },
        error: function (request, status, error) {
            console.log('PHP Error');
        }
    });
});

$('body').on('click', '.new_category', function() {
	console.log('new_category');
	$('#id').val(0);
	$('#language').val('');
	$('#title').val('');
	$('#slugg').val('');
	$('#description').val('');
    $('#is_title').val(0);
    $('#is_title1').prop('checked', false);
    $('#megamenu').val(0);
    $('#megamenu1').prop('checked', false);
	$('#status').val('');
	$('#image').val('');
	$('#header_image').val('');
	$('.add_image').attr('src', 'style_admin/assets/images/no_photo.jpg');
	$('.add_header_image').attr('src', 'style_admin/assets/images/no_photo.jpg');
});

function get_single(id = 0) {
	console.log('get_single');
	console.log(id);
	if(id != ''){
		$.ajax({
			url: 'admin/menu/get_single/MenuItems/' + id,
			type: 'POST',
			dataType: 'json',
			success: function(result){
				if(result.success){
					console.log('SUCCESS');
					console.log(result);
					$('#id').val(result.data.id);
					$('#language').val(result.data.language);
					$('#title').val(result.data.title);
					$('#slugg').val(result.data.slug);
					$('#description').val(result.data.description);
					$('#is_title1').prop('checked', (result.data.is_title == 1 ? true : false));
					$('#is_title').val(result.data.is_title);
					$('#megamenu1').prop('checked', (result.data.megamenu == 1 ? true : false));
					$('#megamenu').val(result.data.megamenu);
					$('#status').val(result.data.status);
					$('#image').val(result.data.image);
					$('#header_image').val(result.data.header_image);
					$('.add_image').attr('src', result.data.image === null ? 'style_admin/assets/images/no_photo.jpg' : result.data.image);
					$('.add_header_image').attr('src', result.data.image === null ? 'style_admin/assets/images/no_photo.jpg' : result.data.header_image);
				} else {
					console.log('NO SUCCESS');
					app_msg('No data');
				}
			},
			error: function(result){
				console.log('ERROR WITH PHP');
				app_msg('Error WITH PHP');
			}
		});
	}else{
		console.log('Bad id');
	}
};

function save_order() {
	current_order = $('#current_order').val();
	console.log(current_order);

    // SAVE ORDER
	$.ajax({
		type: "POST",
		url: "admin/menu/ajax_save_order",
		data: {
				table : 'menu_items',
				current_order : current_order,
			},
		dataType: "json",
		success: function(data){
			console.log(data);
			if(data.success){
				console.log('SUCCESS');
			} else {
				console.log('NO SUCCESS');
				app_msg('ORDER not saved');
			}
		},
		error: function(result){
			console.log('ERROR WITH PHP');
			app_msg('Error PHP');
		}
	});
};
$(document).ready(function(){
    $.ajax({
        type: 'POST',
        url: 'admin/pages/get_pages',
        dataType: 'json',
        success: function (data) {
            if(data.success){
                $('.pages_list').html('');
                $('.pages_list').html(data.pages);
            }
            console.log('Success');
        },
        error: function (request, status, error) {
            console.log('Error');
        }
    });
});
</script>
</body>
</html>