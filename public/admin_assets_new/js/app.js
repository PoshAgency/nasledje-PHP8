var image_place = "";
function selectFileWithCKFinder(elementId) {
    CKFinder.popup({
        chooseFiles: true,
        width: $(window).width() * 0.8,
        height: $(window).height() * 0.8,
        onInit: function(finder){
            finder.on('files:choose', function(evt){
                var file = evt.data.files.first();
                var output = document.getElementById( elementId );
                console.log(file._extenstion);
                console.log(file.getUrl());
                console.log(elementId);                
                console.log(output);                
                console.log(image_place);                
                $(output).val('.' + file.getUrl());
                // output.value = '.' + file.getUrl();
                console.log('image placed');
                var extension = file._extenstion;
                var icon = '';
                switch (extension) {
                    case 'pdf':
                        icon = '/admin_assets_new/images/pdf.png';
                        break;
                    case 'doc':
                        icon = '/admin_assets_new/images/doc.png';
                        break;
                    case 'docx':
                        icon = '/admin_assets_new/images/doc.png';
                        break;
                    case 'zip':
                        icon = '/admin_assets_new/images/file.png';
                        break;
                    default:
                        icon = file.getUrl();
                        break;
                }                                

                image_place.attr('src', icon);
                image_place.closest('.upload_main_image').find('.image_options a').show();
                setTimeout(function(){
                    image_place.removeClass('no-img').addClass('has_image').css({"opacity":1});
                }, 300);
            });

            finder.on( 'file:choose:resizedImage', function( evt ) {
                var output = document.getElementById( elementId );
                output.value = '.' + evt.data.resizedUrl;
                console.log('image resized placed');
                image_place.attr('src', '.' + evt.data.resizedUrl);
                setTimeout(function(){
                    image_place.removeClass('no-img').addClass('has_image').css({"opacity":1});
                }, 300);
            });
        }
    });
}
function selectFileWithCKFinderFiles() {
    var finder = CKFinder.popup({
        chooseFiles: true,
        resize_enabled: false,   
        remove_modules: 'Settings',
        allowedExtensions: 'pdf,doc,docx',
        width: $(window).width() * 0.8,
        height: $(window).height() * 0.8,
        onInit: function(finder){
            finder.on('files:choose', function(evt){
                var files = evt.data.files;
                console.log('files ', files);
                $('.no-docs').hide();
                $.each(files.models, function(index, file){
                    console.log('file ' + index + ': ', file);
                    var icon = '';
                    switch (file.attributes.extension) {
                        case 'pdf':
                            icon = '/admin_assets_new/images/pdf.png';
                            break;
                        case 'doc':
                            icon = '/admin_assets_new/images/doc.png';
                            break;
                        case 'docx':
                            icon = '/admin_assets_new/images/doc.png';
                            break;
                        default:
                            icon = '/admin_assets_new/images/file.png';
                            break;
                    }
                    $('.documents_list').append('<div class="document_item"><input type="hidden" name="documents[]" value="' + file.getUrl() + '"><span class="filename"><a href="' + file.getUrl() + '" target="_blank" rel="noreferrer"><img src="' + icon + '" alt="" class="img-fluid" />' + file.attributes.name + '</span></a><span class="remove_document" onclick="$(this).parent().remove()">×</span></div>');
                });
            });
        }
    });
    finder.on( 'toolbar:reset:Main:file', function( evt ) {
        var toRemove = evt.data.toolbar.filter( function( button ) {
            return button.get( 'name' ) === 'Settings';
        } );

        evt.data.toolbar.remove( toRemove );
    }, null, null, 1000 );
}
var start=0, end=0;
$('.mark_title').on('select click', function(e) {
    start = e.target.selectionStart;
    end = e.target.selectionEnd;
});
// $('.mark_title').click(function(e) {
//     start = e.target.selectionStart;
//     end = e.target.selectionStart;
// });

$('.mark_it').click(function() {
    var tt = $(this).parent().parent().next().find('.mark_title');
    var val = tt.val();
    console.log(val);
    console.log(start);
    console.log(end);
    if(start != undefined && end - start > 0){
        var newVal = val.substr(0, start) + '<span class=\'marked-txt\'>' + val.substr(start, (end-start)) + '</span>' + val.substr(end);
        tt.val(newVal);
        start=0;
        end=0;
    }else{
        // app('select text');
    }
});

$('.new_line').click(function() {
    var tt = $(this).parent().parent().next().find('.mark_title');
    var val = tt.val();
    console.log(val);
    console.log(start);
    if(start != undefined){
        var newVal = val.substr(0, start) + '<br>' + val.substr(end);
        tt.val(newVal);
        start=0;
        end=0;
    }else{
        // app('select text');
    }
});

if($('.add_image').length){
    $('body').on('click', '.add_image, .add_header_image', function(){
        image_place = $(this).find('.image_preview');
        console.log('add_image clicked');
        selectFileWithCKFinder( image_place.next().attr('id') );
    });
};
if($('.add_files').length){
    $('body').on('click', '.add_files', function(){
        console.log('add_files clicked');
        selectFileWithCKFinderFiles();
    });
};
function check_for_cke() {
	console.log('check_for_cke');
	if ($('.cke_insert').length) {
		$.each($('.cke_insert'), function (index, value) {
			var place_for_cke = $(value).attr('id');
			console.log(place_for_cke);
			var editor = CKEDITOR.replace( place_for_cke, {
                customConfig: 'config_news.js',
                filebrowserBrowseUrl: 'admin_assets_new/js/vendor/ckfinder/ckfinder.html',
                filebrowserUploadUrl: 'admin_assets_new/js/vendor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                height: $(this).hasClass('main_text') ? 500 : 200
			});
            CKFinder.setupCKEditor( editor );
			$('#' + place_for_cke).removeClass('cke_insert');
        });
	}
}
function image_placement(xx){
    var parent = xx.closest('.image_placement');

    if(xx.val() == 'right'){
        parent.removeClass('reverse-row');
    }else{
        parent.addClass('reverse-row');
    }
}
$('.collapse_sections').on('click', function(){
    $('.image_placement').each(function(){
        $(this).slideUp();
    });
});
$('body').on('change', '#template', function () {
	console.log('change #template');
    console.log($(this).val());

    switch ($(this).val()) {
        case 'itinerary':
            $('.page_gallery').hide();
            $('.page_content').hide();
            break;

        default:
            break;
    }
});

//Create slug
$('.make_slug').on('keyup', function (e) {
	//console.log('make_slug');
	var initial_text = $(this).val();
	var target = $(this).data('slug_target');
	var id = $('#id').val();
	// if (id == 0) {
		initial_text = initial_text.toLowerCase();
        var charList = {'ž':'z', 'đ':'dj', 'š':'s', 'ć':'c', 'č':'c',
                        'Ž':'Z', 'Đ':'DJ', 'Š':'S', 'Ć':'C', 'Č':'C',
                        'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Ђ':'DJ', 'Е':'E', 'Ж':'Z', 'З':'Z', 'И':'I', 'Ј':'J', 'К':'K', 'Л':'L', 'Љ':'LJ', 'М':'M', 'Н':'N', 'Њ':'NJ', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'Ћ':'C', 'У':'U', 'Ф':'F', 'Х':'H', 'Ц':'C', 'Ч':'C', 'Џ':'DZ', 'S':'S',
                        'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'ђ':'dj', 'е':'e', 'ж':'z', 'з':'z', 'и':'i', 'ј':'j', 'к':'k', 'л':'l', 'љ':'lj', 'м':'m', 'н':'n', 'њ':'nj', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'ћ':'c', 'у':'u', 'ф':'f', 'х':'h', 'ц':'c', 'ч':'c', 'џ':'dz', 's':'s',
                        'ť':'t', 'ř':'r',  'é':'e', 'ě':'e', 'ý':'y', 'ů':'u', 'í':'i', 'á':'a', 'ú':'u', '':''
                    };
        initial_text = initial_text.replace(/./g, function(c) {return c in charList ? charList[c] : c});
		initial_text = initial_text.replace(/[^a-zA-Z0-9]+/g,'-');
		initial_text = initial_text.replace(/[()]+/g,'');
		$(target).val(initial_text);
        $('.slug_link').attr('href', $('.slug_link').data('for-slug') + initial_text)
	// }
});
$('.make_name_slug').on('keyup', function (e) {
	//console.log('make_slug');
    var fname = $(this).closest('form').find('[name=firstname]').val();
    var lname = $(this).closest('form').find('[name=lastname]').val();
	var initial_text = fname + ' ' + lname;
	var target = $(this).data('slug_target');
	var id = $('#id').val();
	// if (id == 0) {
		initial_text = initial_text.toLowerCase();
        var charList = {'ž':'z', 'đ':'dj', 'š':'s', 'ć':'c', 'č':'c',
                        'Ž':'Z', 'Đ':'DJ', 'Š':'S', 'Ć':'C', 'Č':'C',
                        'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Ђ':'DJ', 'Е':'E', 'Ж':'Z', 'З':'Z', 'И':'I', 'Ј':'J', 'К':'K', 'Л':'L', 'Љ':'LJ', 'М':'M', 'Н':'N', 'Њ':'NJ', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'Ћ':'C', 'У':'U', 'Ф':'F', 'Х':'H', 'Ц':'C', 'Ч':'C', 'Џ':'DZ', 'S':'S',
                        'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'ђ':'dj', 'е':'e', 'ж':'z', 'з':'z', 'и':'i', 'ј':'j', 'к':'k', 'л':'l', 'љ':'lj', 'м':'m', 'н':'n', 'њ':'nj', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'ћ':'c', 'у':'u', 'ф':'f', 'х':'h', 'ц':'c', 'ч':'c', 'џ':'dz', 's':'s',
                        'ť':'t', 'ř':'r',  'é':'e', 'ě':'e', 'ý':'y', 'ů':'u', 'í':'i', 'á':'a', 'ú':'u', '':''
                    };		
        initial_text = initial_text.replace(/./g, function(c) {return c in charList ? charList[c] : c});
		initial_text = initial_text.replace(/[^a-zA-Z0-9]+/g,'-');
		initial_text = initial_text.replace(/[()]+/g,'');
		$(target).val(initial_text);
        $('.slug_link').attr('href', $('.slug_link').data('for-slug') + initial_text)
	// }
});
//Create slug
function make_slug(el) {
	// console.log('make_slug FF');
	var initial_text = $(el).val();
    // console.log(initial_text);
	var target = $(el).data('slug_target');
    // console.log(target);

    initial_text = initial_text.toLowerCase();
    var charList = {'ž':'z', 'đ':'dj', 'š':'s', 'ć':'c', 'č':'c',
                    'Ž':'Z', 'Đ':'DJ', 'Š':'S', 'Ć':'C', 'Č':'C',
                    'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Ђ':'DJ', 'Е':'E', 'Ж':'Z', 'З':'Z', 'И':'I', 'Ј':'J', 'К':'K', 'Л':'L', 'Љ':'LJ', 'М':'M', 'Н':'N', 'Њ':'NJ', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'Ћ':'C', 'У':'U', 'Ф':'F', 'Х':'H', 'Ц':'C', 'Ч':'C', 'Џ':'DZ', 'S':'S',
                    'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'ђ':'dj', 'е':'e', 'ж':'z', 'з':'z', 'и':'i', 'ј':'j', 'к':'k', 'л':'l', 'љ':'lj', 'м':'m', 'н':'n', 'њ':'nj', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'ћ':'c', 'у':'u', 'ф':'f', 'х':'h', 'ц':'c', 'ч':'c', 'џ':'dz', 's':'s',
                    'ť':'t', 'ř':'r',  'é':'e', 'ě':'e', 'ý':'y', 'ů':'u', 'í':'i', 'á':'a', 'ú':'u', '':''
                };    
    initial_text = initial_text.replace(/./g, function(c) {return c in charList ? charList[c] : c});
    initial_text = initial_text.replace(/[^a-zA-Z0-9]+/g,'-');
    initial_text = initial_text.replace(/[()]+/g,'');
    $(target).val(initial_text);
    $('.slug_link').attr('href', $('.slug_link').data('for-slug') + initial_text)
};
function slugify(el) {
	// console.log('make_slug FF');
	var initial_text = $(el).val();
    // console.log(initial_text);
	var target = $(el);
    // console.log(target);

    initial_text = initial_text.toLowerCase();
    var charList = {'ž':'z', 'đ':'dj', 'š':'s', 'ć':'c', 'č':'c',
                    'Ž':'Z', 'Đ':'DJ', 'Š':'S', 'Ć':'C', 'Č':'C',
                    'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Ђ':'DJ', 'Е':'E', 'Ж':'Z', 'З':'Z', 'И':'I', 'Ј':'J', 'К':'K', 'Л':'L', 'Љ':'LJ', 'М':'M', 'Н':'N', 'Њ':'NJ', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'Ћ':'C', 'У':'U', 'Ф':'F', 'Х':'H', 'Ц':'C', 'Ч':'C', 'Џ':'DZ', 'S':'S',
                    'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'ђ':'dj', 'е':'e', 'ж':'z', 'з':'z', 'и':'i', 'ј':'j', 'к':'k', 'л':'l', 'љ':'lj', 'м':'m', 'н':'n', 'њ':'nj', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'ћ':'c', 'у':'u', 'ф':'f', 'х':'h', 'ц':'c', 'ч':'c', 'џ':'dz', 's':'s',
                    'ť':'t', 'ř':'r',  'é':'e', 'ě':'e', 'ý':'y', 'ů':'u', 'í':'i', 'á':'a', 'ú':'u', '':''
                };
    initial_text = initial_text.replace(/./g, function(c) {return c in charList ? charList[c] : c});
    initial_text = initial_text.replace(/[^a-zA-Z0-9]+/g,'-');
    initial_text = initial_text.replace(/[()]+/g,'');
    target.val(initial_text);
};
function return_slugify(el) {
	// console.log('make_slug FF');
	var initial_text = $(el).val();
    // console.log(initial_text);
	var target = $(el);
    // console.log(target);

    initial_text = initial_text.toLowerCase();
    var charList = {'ž':'z', 'đ':'dj', 'š':'s', 'ć':'c', 'č':'c',
                    'Ž':'Z', 'Đ':'DJ', 'Š':'S', 'Ć':'C', 'Č':'C',
                    'А':'A', 'Б':'B', 'В':'V', 'Г':'G', 'Д':'D', 'Ђ':'DJ', 'Е':'E', 'Ж':'Z', 'З':'Z', 'И':'I', 'Ј':'J', 'К':'K', 'Л':'L', 'Љ':'LJ', 'М':'M', 'Н':'N', 'Њ':'NJ', 'О':'O', 'П':'P', 'Р':'R', 'С':'S', 'Т':'T', 'Ћ':'C', 'У':'U', 'Ф':'F', 'Х':'H', 'Ц':'C', 'Ч':'C', 'Џ':'DZ', 'S':'S',
                    'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'ђ':'dj', 'е':'e', 'ж':'z', 'з':'z', 'и':'i', 'ј':'j', 'к':'k', 'л':'l', 'љ':'lj', 'м':'m', 'н':'n', 'њ':'nj', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t', 'ћ':'c', 'у':'u', 'ф':'f', 'х':'h', 'ц':'c', 'ч':'c', 'џ':'dz', 's':'s',
                    'ť':'t', 'ř':'r',  'é':'e', 'ě':'e', 'ý':'y', 'ů':'u', 'í':'i', 'á':'a', 'ú':'u', '':''
                };
    initial_text = initial_text.replace(/./g, function(c) {return c in charList ? charList[c] : c});
    initial_text = initial_text.replace(/[^a-zA-Z0-9]+/g,'-');
    initial_text = initial_text.replace(/[()]+/g,'');

    return initial_text;
};
$('#slug').on('change', function(){
    $('.slug_link').addClass('hidden');
    $('.slug_link').attr('href', $('.slug_link').data('for-slug') + $(this).val());
});
// Store form state at page load
var initial_form_state = $('#main_form').serialize();
var initial_button_text = $('#main_form button[type=submit]').text();
// Store form state after form submit
$('#main_form').submit(function(){
    $(window).unbind('beforeunload');
});
// Check form changes before leaving the page and warn user if needed
$(window).bind('beforeunload', function(e) {
    var form_state = $('#main_form').serialize();
    if(initial_form_state != form_state){
        var message = "message";
        e.returnValue = message; // Cross-browser compatibility (src: MDN)
        return message;
    }
});
function gallery_fields() {
    gallery++;
    var objTo = document.getElementById('gallery_fields')
    var divtest = document.createElement("div");
    divtest.setAttribute("class", "col-3 mb-3 add_image removeclass" + gallery);
    divtest.setAttribute("data-rowid", gallery);
    var rdiv = 'removeclass' + gallery;
    // divtest.innerHTML = '<div class="form-group"><input name="image_title[' + gallery + ']" type="text" class="form-control" placeholder="Image title ' + gallery + '"></div><div class="el-element-overlay"><div class="el-card-item pb-3"><div class="el-card-avatar mb-3 el-overlay-1 w-100 overflow-hidden position-relative text-center"><img src="admin_assets/assets/images/no_photo.jpg" class="image_preview d-block position-relative w-100"  style="height:200px;" /><div class="el-overlay w-100 overflow-hidden"><ul class="list-style-none el-info text-white text-uppercase d-inline-block p-0"><li class="el-item d-inline-block my-0  mx-1"><a class="btn btn-danger btn-outline el-link text-white border-white" href="javascript:void(0);" onclick="remove_gallery_fields(' + gallery + ');"><i class="icon-trash"></i></a></li></ul></div></div></div></div><div class="form-group"><input name="image_file[' + gallery + ']" type="file" class="upload set_thumbnail"></div>';
    divtest.innerHTML = '<div class="gal-img-wrap">'+
                            '<button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(' + gallery + ');">×</button>'+
                            '<img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100" style="height: 200px; object-fit: none; opacity: 1;width: 100%;background: #000;" />'+
                            '<input name="image_url[' + gallery + ']" type="hidden" id="image_preview_' + gallery + '_file" id="image_preview_' + gallery + '" />'+
                            '<div class="form-group">'+
                                '<input name="image_file[' + gallery + ']" type="file" class="upload set_thumbnail" />'+
                                '<input name="image_sort[' + gallery + ']" type="hidden" class="sort_gallery" value="' + gallery + '">'+
                            '</div>'+
                        '</div>'+
                        '<div class="form-group">'+
                            '<input name="image_title[' + gallery + ']" type="text" class="line-input small f-14" placeholder="Image title" />'+
                        '</div>';

    objTo.append(divtest)
}

function remove_gallery_fields(rid) {
    $('.removeclass' + rid).remove();
}

function readURL(input) {
    var parent = $(input).closest('.add_image').parent();
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            console.log(e.target.result);
            parent.find('.image_preview').attr('src', e.target.result).addClass('has_image').removeClass('no-img').css({'opacity':"1"});
            parent.find('.image_options a').addClass().show();
            // $('#main_form button[type=submit]').attr('disabled', false);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
$('#submit_login').on('submit', function (e) {
	console.log('submit_login submit');
	e.preventDefault();
	var form = $(this);
    var return_url = $('.return_url').val();
	var url = form.attr('action');
	var button = form.find('button[type=submit]');
	var formData = form.serialize();
    button.addClass('btn--loading');
	$.ajax({
		type: "POST",
		url: url,
		data: formData,
		dataType: "json",
		success: function(data) {
			console.log(data);
			if (data.success) {
				console.log('SUCCESS');
                app_msg('Successfull login');
                if(return_url != ''){
				    window.location.href = return_url;
                }else{
				    window.location.href = "admin/pages";
                }
                button.removeClass('btn--loading');
			} else {
				console.log('NO SUCCESS');
                app_msg('Wront username or password', 'danger');
                button.removeClass('btn--loading');
			}
		},
		error: function(result) {
			console.log('ERROR WITH PHP');
			console.log(result);
            app_msg('Server problem', 'danger');
            button.removeClass('btn--loading');
		}
	});
});
function remove_image(xx){
    console.log('removing image');
    console.log(xx);
    // xx.closest('.midGray').prev().addClass('KEKACBREEE');
    xx.closest('.midGray').prev().find('.image_preview').removeClass('has_image').addClass('no-image').attr('src', 'admin_assets_new/images/upload-icon.svg').css({"opacity":"0.3"});
    xx.closest('.midGray').prev().find('image_options').addClass('hide');
    xx.closest('.midGray').prev().find('[type=file]').val('');
    xx.closest('.image_side').find('.sections_item_image').val('');
    // xx.closest('.midGray').prev().find('.image_removed').val(1);
    // $('#main_form button[type=submit]').attr('disabled', false);
};
$('.remove_popup_image').on('click', function(){
    $('.popup_image_container .image_preview').removeClass('has_image').attr('src', 'admin_assets_new/images/upload-icon.svg').css({"opacity":"0.3"});
    $('.popup_image_container .image_options').addClass('hide');
    $('#popup_image').val('');
    // $('#popup_image_removed').val(1);
    // $('#main_form button[type=submit]').attr('disabled', false);
})
$('.remove_image').on('click', function(){
    $('.image_container .image_preview').removeClass('has_image').attr('src', 'admin_assets_new/images/upload-icon.svg').css({"opacity":"0.3"});
    $('.image_container .image_options').addClass('hide');
    $('#image').val('');
    // $('#image_removed').val(1);
    // $('#main_form button[type=submit]').attr('disabled', false);
})
$('.remove_cover_image').on('click', function(){
    $('.cover_image_container .image_preview').removeClass('has_image').attr('src', 'admin_assets_new/images/upload-icon.svg').css({"opacity":"0.3"});
    $('.cover_image_container .image_options').addClass('hide');
    $('#cover_image').val('');
    // $('#cover_image_removed').val(1);
    // $('#main_form button[type=submit]').attr('disabled', false);
})
$('.remove_mob_cover_image').on('click', function(){
    $('.mob_cover_image_container .image_preview').removeClass('has_image').attr('src', 'admin_assets_new/images/upload-icon.svg').css({"opacity":"0.3"});
    $('.mob_cover_image_container .image_options').addClass('hide');
    $('#mob_cover_image').val('');
    $('#mob_cover_image_removed').val(1);
    // $('#main_form button[type=submit]').attr('disabled', false);
})
$('.replace_popup_image').on('click', function(){
    $('#popup_image').trigger('click');
})
$('.replace_image').on('click', function(){
    $('#image').trigger('click');
})
$('.replace_cover_image').on('click', function(){
    $('#cover_image').trigger('click');
})
$('.replace_mob_cover_image').on('click', function(){
    $('#mob_cover_image').trigger('click');
})
$('.get_duration').on('click', function(){
    $('#duration').val(($('video').get(0).duration).toFixed(0));
    $('#duration_val').val(($('video').get(0).duration).toFixed(0));
    $(this).find('img').addClass('spin');
    setTimeout(function(){
        $('.get_duration').hide();
    },600);
})
$('.video_choose').on('click', function(){
    $('#video').trigger('click');
})
$("#popup_image").on('change', function(){
    console.log('#popup_image change');
    $('#popup_image_removed').val(0);
    readURL(this);
    // $('.thumbs-container').slideUp();
});
$("[name*='image_file[']").on('change', function(){
    $(this).parent().parent().find('.remove_gallery_image').show();
    readURL(this);
});
// $("[name*=image]").change(function(){
//     console.log('#' + $(this).attr('id') + ' change');
//     $('#image_removed').val(0);
//     readURL(this);
//     $('.thumbs-container').slideUp();
//     $('.video_thumbs').slideUp();
// });
// $("#cover_image").change(function(){
//     console.log('#cover_image change');
//     $('#cover_image_removed').val(0);
//     readURL(this);
// });
// $("#mob_cover_image").change(function(){
//     console.log('#mob_cover_image change');
//     $('#mob_cover_image_removed').val(0);
//     readURL(this);
// });

$.fn.extend({
    toggleText: function(a, b){
        return this.text(this.text() == b ? a : b);
    }
});
function app_msg(msg, type='success', dur=2500, center=false){
    if(center){
        $('.msg-popup').addClass('center');
    }else{
        $('.msg-popup').removeClass('center');
    }

    $('.msg-popup p').html(msg);
    $('.msg-popup').removeClass('danger info success warning');
    $('.msg-popup').addClass(type);
    $('.overlay').addClass('opened');
    $('.msg-popup').addClass('showw');

    if(dur != 0){
        setTimeout(function(){
            $('.overlay').removeClass('opened');
            $('.msg-popup').removeClass('showw center-popup center');
        },dur);
    }else{
        $('.close_popup').show();
    }
}
$('.close_popup').on('click', function(){
    $('.msg-popup').removeClass('showw');
});
$(document).on('scroll', function(){
    if($('body').hasClass('homepage')){
        if($(window).scrollTop() > 200){
            $('body').removeClass('transparent');
        }else{
            $('body').addClass('transparent');
        }
    }
});
function choose_page(xx){
    var title = xx.data('title');
    var url = xx.data('url');

    $('#title').val(title);
    $('#slugg').val(url);
    close_all();
};

$('[data-settings-tabs]').click(function(){
    var xx = $(this).data('settings-tabs');
    $('[data-settings-tabs]').removeClass('active');
    $(this).addClass('active');

    $('.settings-tabs').hide();
    $(xx).show();

    $('html, body').animate({scrollTop: 0});
});
$('[data-dropdown]').on('click', function (e) {
    e.stopPropagation();
    let xx = $(this);
    if (xx.parent().hasClass('opened')) {
        $('.dropdown').removeClass('opened');
        xx.parent().removeClass('opened');
    } else {
        $('.dropdown').removeClass('opened');
        xx.parent().addClass('opened');
    }
});
$('html, body').click(function () {
    close_all()
});
$('[data-popup]').click(function (e) {
    e.stopPropagation();
    close_all();
    var popup = $(this).data('popup');
    console.log(popup);

    $('body').addClass('show-popup');
    $('#overlay').fadeIn();
    $('.' + popup).addClass('show');
});
$('.popup').click(function (e) {
    e.stopPropagation();
});
$('.rate-value').on('click', function(){
    $('.rate-value').removeClass('active');
    $(this).addClass('active');
});
function close_all() {
    $('body').removeClass('show-popup');
    $('.popup').removeClass('show');
    $('body').removeClass('menu-opened');
    $('.dropdown').removeClass('opened');
    $('.menu-dropdown').removeClass('opened');
    $('.login-dropdown').removeClass('opened');
    $('.reg-dropdown').removeClass('opened');
    $('.reg-button').removeClass('red-bg');
    $('.login-button').removeClass('red');
    $('.menu-button').removeClass('active');
    $('.ajax-classes').slideUp();
    // $('.search_classes').val('');
    $('.custom-selectbox').find('ul').slideUp(200);
    $('.custom-selectbox').removeClass('opened');
    $('#overlay').fadeOut();
};
$('.close_page, .close').click(function () {
    close_all();
});
$('.menu-button').click(function (e) {
    e.stopPropagation();
    if ($(this).hasClass('active')) {
        close_all();
    }else{
        $('body').removeClass('show-popup');
        $('.login-dropdown').removeClass('opened');
        $('.reg-dropdown').removeClass('opened');
        $('.reg-button').removeClass('red-bg');
        $('.login-button').removeClass('red');
        $(this).addClass('active');
        $('.menu-dropdown').addClass('opened');
        $('body').addClass('menu-opened');
    }
});

$(".reveal_password").click(function () {
    $(this).toggleClass('active');
    var input = $(this).next();
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
});
$('.table input[type=checkbox]').on('change', function(){
    if($('.table input[type=checkbox]:checked').length > 0){
        $('.deselect_checked, .delete_checked').fadeIn();
        $('.deselect_checked, .approve_checked').fadeIn();
        $('.deselect_checked, .edit_checked').fadeIn();
    }else{
        $('.deselect_checked, .delete_checked').fadeOut();
        $('.deselect_checked, .approve_checked').fadeOut();
        $('.deselect_checked, .edit_checked').fadeOut();
    }
    $('.checked-amount').text($('.table input[type=checkbox]:checked').length);
});
$('.check_all_table').on('click', function(){
    if($(this).is(':checked')){
        $('.deselect_checked, .delete_checked').fadeIn();
        $('.deselect_checked, .approve_checked').fadeIn();
        $('.deselect_checked, .edit_checked').fadeIn();
        $('.table input[type=checkbox]').each(function(){ $(this).attr('checked', true); });
        $('.table input[type=checkbox]').each(function(){ $(this).prop('checked', true); });
    }else{
        $('.table input[type=checkbox]').each(function(){ $(this).attr('checked', false); });
        $('.table input[type=checkbox]').each(function(){ $(this).prop('checked', false); });
        $('.deselect_checked, .delete_checked').fadeOut();
        $('.deselect_checked, .approve_checked').fadeOut();
        $('.deselect_checked, .edit_checked').fadeOut();
    }
    $('.checked-amount').text($('.table input[type=checkbox]:checked').length);
});
$('.deselect_checked').on('click', function(){
    $('.table input[type=checkbox]').each(function(){ $(this).attr('checked', false); });
    $('.table input[type=checkbox]').each(function(){ $(this).prop('checked', false); });
    $('.check_all_table').attr('checked', false);
    $('.check_all_table').prop('checked', false);
    $('.deselect_checked, .delete_checked, .approve_checked, .edit_checked').fadeOut();
});
$('.see-all-results').click(function () {
    var btn_text = $(this).data('text');
    $(this).closest('ul').find('.hidden').slideToggle();
    $(this).toggleText('Show less', btn_text);
});

$('[data-anchor]').click(function(){
    var xx = $(this).data('anchor');
    $('html, body').animate({scrollTop: $(xx).offset().top - 30});
});

// FAQ
$('.faq-list-one h2').click(function(){
    if($(this).parent().hasClass('active')){
        // $(this).find('span').text('+');
        // $('.faq-list-one h2').find('i').removeClass('icon-rotated');
        $(this).find('i').removeClass('icon-rotated');
        $(this).closest('.faq-list-one').removeClass('active');
        $(this).next().slideUp();
    }else{
        $('.faq-content').slideUp();
        $('.faq-list-one').removeClass('active');
        $('.faq-list-one h2').find('i').removeClass('icon-rotated');
        $(this).find('i').addClass('icon-rotated');
        $(this).closest('.faq-list-one').addClass('active');
        $(this).next().slideDown();
    }
});
if($('.datepicker').length){
    $(".datepicker").flatpickr({
        dateFormat: "m/d/Y",
        // minDate: "today"
    });
}
$('.seach-input').on('keyup', function(){
   if($(this).val().length > 2){
    //    $('.search-button').attr('disabled', false);
    }else{
    //    $('.search-button').attr('disabled', true);
   }
   $('.filter-search').val($(this).val());
});
$('[name="machine[]"]').on('change', function(){
    if($('[name="machine[]"]:checked').length == 0){
        $('[name="machine[]"]').parent().addClass('error');
    }else{
        $('[name="machine[]"]').parent().removeClass('error');
    }
});
/* NEW FROM ADMIN */
$('.default_submit').on('submit', function (e) {
	console.log('default_submit submit NEW NEW');
	e.preventDefault();

    var form = $(this);

    if($('.cke_editor_content').length){
        for(var instanceName in CKEDITOR.instances){
            CKEDITOR.instances[instanceName].updateElement();
        }
    }

    if(form.hasClass('classes_form_publish')){
        var tab = form.closest('[data-tab]').data('tab');
    }
	var url = form.attr('action');
	var button = form.find('button[type=submit]');
	var formData = new FormData(this);
    var prev_ID = $('#id').val();
    var error = false;

    if(form.hasClass('classes_form')){
        console.log('CLASS FORM');
        var class_url = base_url + '/pages/' + $('#slug').val();
    }else{
        button.addClass('btn--loading');
    }

    if(form.hasClass('subscriber_class_upload')){
        console.log('subscriber_class_upload');
        var subscriber_class_upload = true;
    }
    if(form.hasClass('refresh_form')){
        console.log('refresh_form');
        var refresh_form = true;
        var return_url = $('#return_url').val();
    }
    if(form.hasClass('front_travel_form')){
        console.log('front_travel_form');
        var front_travel_form = true;
        console.log('error: ', error);
        $(form.find('[required]')).each(function(){
           if($(this).val() == "") {
               error = true;
                $(this).addClass('error');
                $(this).closest('.input-container').addClass('has-error');
           }
        });
    }
    if(!error){
        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(data) {
                console.log(data);
                console.log(data.message);
                if(data.json){
                    if(data.json.konkursi_izvestaji_errors_insert){
                        $.each(data.json, function(key, val){
                            form.find('[name=' + key + "]").addClass('error');
                            form.find('[id=' + key + "_container]").each(function(){
                                $(this).addClass('has-error');
                            });
                        });
                        app_msg(data.json.konkursi_izvestaji_errors_insert, 'danger');
                    }
                    if(data.json.konkursi_izvestaji_errors_update){
                        app_msg(data.json.konkursi_izvestaji_errors_update, 'danger');
                    }
                }

                if (data.success) {
                    console.log('SUCCESS');
                    if(front_travel_form){
                        app_msg('Submitted', 'success', 2000);
                        setTimeout(function(){
                            window.location = base_url + '/thank-you'
                        },2000);
                        button.removeClass('btn--loading');
                    }else{
                        if(refresh_form){
                            app_msg('Saving...', 'success', 3000);
                            setTimeout(function(){
                                if(return_url.substr(return_url.length - 4) == 'edit'){
                                    window.location = return_url + '/' + data.inserted_id;
                                }else{
                                    window.location = return_url
                                }
                            },600);
                        }else{
                            app_msg('Saved', 'success', 2000);
                        }
                        button.removeClass('btn--loading');
                        // form.find('[type=submit]').attr('disabled', true);
                        $('.slug_link').removeClass('hidden');

                        var form_state = $('#main_form').serialize();
                        initial_form_state = form_state;

                        if(form.hasClass('classes_form_publish')){
                            $('.tab[data-tab="' + tab + '"]').removeClass('bulk_form_error');
                        }

                        if (data.inserted_id) {
                            form.find('#id').val(data.inserted_id);
                            if(prev_ID == 0){
                                document.title = 'SAVED | ' + site_name;
                                window.history.pushState({"html": '',"pageTitle":"SAVED | " + site_name},"", window.location.href + "/" + data.inserted_id);
                            }
                        }
                        button.removeClass('btn--loading');
                    }
                    button.removeClass('btn--loading');
                } else {
                    console.log('NO SUCCESS');
                    if(data.message){
                        if(data.json){
                            $.each(data.json, function(key, val){
                                form.find('[name=' + key + "]").addClass('error');
                                form.find('[id=' + key + "_container]").each(function(){
                                    $(this).addClass('has-error');
                                });
                            });
                        };
                        if(form.hasClass('classes_form_publish')){
                            $('.tab[data-tab="' + tab + '"]').addClass('bulk_form_error');
                        }
                        app_msg(data.message, 'danger');
                        if(form.find(".error").length){
                            $('html, body').animate({ scrollTop: $(".error:eq(0)").offset().top - 150}, 800);
                        }
                        // form.find('[type=submit]').attr('disabled', false);
                        button.removeClass('btn--loading');
                    }else{
                        app_msg('Error white saving data!<br> Please try again', 'danger');
                        button.removeClass('btn--loading');
                    }
                    button.removeClass('btn--loading');
                }
            },
            error: function(result) {
                console.log('ERROR WITH PHP');
                console.log(result);
                app_msg('Server error!<br> Please try again', 'danger');
                button.removeClass('btn--loading');
            }
        });
    }else{
        app_msg('Please fill all required fields');
        $('.upload-image').addClass('has-error');
        $('#image').addClass('error');
        $('html, body').animate({ scrollTop: $(".error:eq(0)").offset().top - 150}, 800);
    }
});
/* NEW PASS SUBSCRIBER ADMIN */
$('#reset-pass-form').on('submit', function(e){
	console.log('reset-pass-form submit');
	e.preventDefault();
	var form = $(this);
	var url = form.attr('action');
	var button = form.find('button[type=submit]');
	var id = form.find('[name="id"]').val();
	var pass = form.find('[name="password"]').val();
	var repeat = form.find('.repeat_password').val();
    button.addClass('btn--loading');

    console.log(form.serialize());

    if(pass == ''){
        app_msg('Password is required', 'danger', 2500, 1);
        button.removeClass('btn--loading');
    }else if(repeat == ''){
        app_msg('Repeat password is required', 'danger', 2500, 1);
        button.removeClass('btn--loading');
    }else if(pass != repeat){
        app_msg('Password should match repeat password', 'danger', 2500, 1)
        button.removeClass('btn--loading');
    }else{
        $.ajax({
            type: "POST",
            url: url,
            data: {
                id: parseInt(id),
                password: pass
            },
            dataType: "json",
            success: function(data) {
                console.log(data);
                if(data.success){
                    console.log('SUCCESS');
                    app_msg('Saved', 'success', 2500, 1);
                    close_all();
                    button.removeClass('btn--loading');
                }else{
                    console.log('NO SUCCESS');
                    app_msg("Please check all required fields", 'danger', 2500, 1);
                    button.removeClass('btn--loading');
                }
            },
            error: function(result) {
                console.log('ERROR WITH PHP');
                console.log(result.responseJSON);
                app_msg('Something went wrong! Please try again', 'danger', 2500, 1);
                button.removeClass('btn--loading');
            }
        });
    }
});
var ids = [];
$('.edit_bulk').on('click', function(){
    ids = [];
    $('.table [data-remove]:checked').each(function(){
        var id = $(this).data('id');
        ids.push(id);
    });
    console.log(ids);
    $('.bulk_ids').val(ids);
});
$('.delete_multiple').on('click', function(){
    var table = $(this).data('table');
    ids = [];

    $('.table [data-remove]:checked').each(function(){
        var id = $(this).data('id');
        ids.push(id);
    });
    console.log(table);
    $('.delete_item').data('delete-table', table).attr('data-delete-table', table);
});
$('.approve_multiple').on('click', function(){
    var table = $(this).data('table');
    ids = [];

    $('.table [data-remove]:checked').each(function(){
        var id = $(this).data('id');
        ids.push(id);
    });
    console.log(table);
    $('.approve_item').data('approve-table', table).attr('data-approve-table', table);
});
$('.delete_record').on('click', function(){
    var id = $(this).data('id');
    var table = $(this).data('table');

    $('.delete_item').data('delete-id', id).attr('data-delete-id', id);
    $('.delete_item').data('delete-table', table).attr('data-delete-table', table);
});
$('.approve_record').on('click', function(){
    var id = $(this).data('id');
    var table = $(this).data('table');
    var status = $(this).data('status');

    $('.approve_item').data('approve-id', id).attr('data-approve-id', id);
    $('.approve_item').data('approve-table', table).attr('data-approve-table', table);
    $('.approve_item').data('approve-status', status).attr('data-approve-status', status);
});
$('.delete_item').on('click', function(){
    var table = $(this).data('delete-table');
    var btn = $(this);
    btn.addClass('btn--loading');

    if(ids.length > 0){
        // multi delete
        var success = null;
        $.each(ids, function(i, id){
            $.ajax({
                type: 'POST',
                url: 'admin/pages/ajax_delete/' + table + '/' + id,
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    if(data.success){
                        console.log('SUCCESS');
                        $('.table-row[data-row-id="row_' + id + '"]').slideUp();
                        setTimeout(function(){
                            $('.table-row[data-row-id="row_' + id + '"]').remove();
                            $('.num_of_items').html($('.table-row').length + " " + table);
                            btn.removeClass('btn--loading');
                            if(ids.length == i){
                                location.reload();
                            }
                        },600);
                        $('.deselect_checked').trigger('click');
                        success = 'true';
                    }else{
                        console.log('NO SUCCESS');
                    }
                },
                error: function (request, status, error) {
                    console.log('ERROR WITH PHP');
                    btn.removeClass('btn--loading');
                }
            });
        });
        if(success != null){
            app_msg('Deleted!');
            setTimeout(function(){
                btn.removeClass('btn--loading');
            },800);
        }
        ids = [];
    }else{
        // single delete
        var id = $(this).data('delete-id');
        $.ajax({
            type: 'POST',
            url: 'admin/pages/ajax_delete/' + table + '/' + id,
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if(data.success){
                    console.log('SUCCESS');
                    $('.table-row[data-row-id="row_' + id + '"]').slideUp();
                    setTimeout(function(){
                        $('.table-row[data-row-id="row_' + id + '"]').remove();
                        $('.num_of_items').html($('.table-row').length + " " + table);
                        btn.removeClass('btn--loading');
                    },600);
                }else{
                    console.log('NO SUCCESS');
                    btn.removeClass('btn--loading');
                }
            },
            error: function (request, status, error) {
                console.log('ERROR WITH PHP');
                btn.removeClass('btn--loading');
            }
        });
    }
});
$('.approve_item').on('click', function(){
    var table = $(this).data('approve-table');
    var status = $(this).data('approve-status');
    var btn = $(this);
    btn.addClass('btn--loading');

    if(ids.length > 0){
        // multi approve
        var success = null;
        $.each(ids, function(i, id){
            console.log(id);
            $.ajax({
                type: 'POST',
                url: 'admin/pages/ajax_approve/' + table + '/' + id,
                dataType: 'json',
                success: function (data) {
                    console.log(data);
                    if(data.success){
                        console.log('SUCCESS');
                        setTimeout(function(){
                            btn.removeClass('btn--loading');
                            if(ids.length == i){
                                location.reload();
                            }
                        },600);
                        $('.deselect_checked').trigger('click');
                        success = 'true';
                    }else{
                        console.log('NO SUCCESS');
                    }
                },
                error: function (request, status, error) {
                    console.log('ERROR WITH PHP');
                    btn.removeClass('btn--loading');
                }
            });
        });
        if(success != null){
            if(status == 2){
                app_msg('Approved!');
            }else if(status == 1){
                app_msg('Declined!');
            }
            setTimeout(function(){
                btn.removeClass('btn--loading');
            },800);
        }
        ids = [];
    }else{
        var id = $(this).data('approve-id');
        $.ajax({
            type: 'POST',
            url: 'admin/pages/ajax_approve/' + table + '/' + id + '/' + status,
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if(data.success){
                    console.log('SUCCESS');
                    app_msg('Approved!');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }else{
                    console.log('NO SUCCESS');
                }
            },
            error: function (request, status, error) {
                console.log('ERROR WITH PHP');
                app_msg('Something went wrong!');
            }
        });
    }
});
function select_machine(){
    var selected_machine = $('#machine_container input:checked');
    $('[data-machine]').hide();
    if(selected_machine.length > 0){
        $('.machine_first').hide();
    }else{
        $('.machine_first').show();
    }
    // console.log(selected_machine.length);
    selected_machine.each(function(){
        $('[data-machine=' + $(this).val() + ']').show();
    });
};
$('#machine_container input').on('change', function(){
    $('[data-machine] input').prop('checked', false).attr('checked', false);
    select_machine();
});
$(document).ready(function(){
    select_machine();
    $('.default_submit input, .default_submit textarea, .default_submit select, .default_submit :checkbox, .default_submit :radio').on('change keypress keyup focus blur', function(){
        var form_state = $('#main_form').serialize();
        if(initial_form_state != form_state){
            // $('#main_form button[type=submit]').attr('disabled', false);
            $('.slug_link').addClass('hidden');
            console.log('FORM CHANGED');
        }else{
            if(($('#image').length && $('#image').val() != "") || ($('#cover_image').length && $('#cover_image').val() != "") || ($('#mob_cover_image').length && $('#mob_cover_image').val() != "")){
                // console.log('IMAGES FOR UPLOAD');
                $('.slug_link').addClass('hidden');
            }else{
                // $('#main_form button[type=submit]').attr('disabled', true);
                console.log('FORM IS THE SAME');
                $('.slug_link').removeClass('hidden');
            }
        }
        $(this).removeClass('error');
        $(this).closest('.input-container').removeClass('has-error');
        $(this).closest('.input-container').removeClass('has-error');
        var tt = $(this);
        var pp = $(this).closest('.col-6');
        if(tt.is(':checkbox')){
            $.each(pp.find('.checkbox'), function(){
                $(this).removeClass('has-error');
            });
        }
        if(tt.is(':radio')){
            $.each(pp.find('.checkbox'), function(){
                $(this).removeClass('has-error');
            });
        }
    });

    $('.set_per_page').on('click', function(){
        var val = $(this).text();
        console.log('per page: ' + val);
        $.ajax({
            type: 'POST',
            url: 'admin/pages/set_per_page/' + val,
            dataType: 'json',
            success: function (data) {
                console.log('Success');
                console.log(data);
            },
            error: function (request, status, error) {
                console.log('Error');
            }
        });
        $('html, body').animate({scrollTop: 0}, 300);
        setTimeout(function(){
            window.location = 'admin/' + current_page;
        }, 800);
    });
    if($('.sortable').length){
        var fixHelper = function(e, ui) {
            ui.children().each(function() {
                $(this).width($(this).width());
            });
            return ui;
        };
        $(".table").sortable({
            helper: fixHelper,
            handle: ".handle",
            stop: function(event, ui) {
                var post_data = {
                    "sorting": []
                };
                $(this).children().each(function(i) {
                    var section_id = $(this).data("rowid");
                    var pom = {
                        id: section_id,
                        sort: i + 1
                    };
                    post_data.sorting.push(pom);
                });
                $.ajax({
                    type: "POST",
                    url: "admin/collections/sort_table",
                    data: post_data,
                    dataType: "json",
                    success: function (data) {
                        console.log(data);
                        if (data.success) {
                            console.log('SUCCESS');
                            app_msg('Saved');
                            $('.featured') .remove();
                            $('.table-row').each(function(i, e){
                                console.log(i);
                                if(i < 2){
                                    $(e).find('.table-options').prepend('<a class="btn btn-sm btn-border white-bg black f-1 featured">Featured</a>');
                                }
                            });
                        } else {
                            console.log('NO SUCCESS');
                        }
                    },
                    error: function (result) {
                        console.log('ERROR WITH PHP');
                    }
                });
            }
        }).disableSelection();
    }
});

// CUSTOM SELECT FILTERS
$('.popup').click(function () {
    $('.custom-selectbox').find('ul').slideUp(200);
    $('.custom-selectbox').removeClass('opened');
});
$('.custom-selectbox').on('click', function(e){
    e.stopPropagation();
    if($(this).hasClass('opened')){
        $('.custom-selectbox').find('ul').slideUp(200);
        $('.custom-selectbox').removeClass('opened');
    }else{
        $('.custom-selectbox').find('ul').slideUp(200);
        $('.custom-selectbox').removeClass('opened');
        $(this).find('ul').slideDown(200);
        $(this).addClass('opened');
    }
});
function remove_tag(id){
    $.ajax({
        type: 'POST',
        url: 'admin/projects/remove_category',
        data: {
            id
        },
        dataType: 'json',
        success: function (data) {
            console.log(data);
            console.log(id);
            if(data.success){
                console.log('Success BRE');
                $('.blog_categories_list li[data-val=' + id + ']').remove();
                check_selected($('ul').find('li.checked:first-child'));
            }
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            console.log(request, status, error);
        }
    });
}
function remove_category(id){
    $.ajax({
        type: 'POST',
        url: 'admin/blog/remove_category',
        data: {
            id
        },
        dataType: 'json',
        success: function (data) {
            console.log(data);
            console.log(id);
            if(data.success){
                console.log('Success BRE');
                $('.blog_categories_list li[data-val=' + id + ']').remove();
                check_selected($('ul').find('li.checked:first-child'));
            }
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            console.log(request, status, error);
        }
    });
}
function remove_jet_category(id){
    $.ajax({
        type: 'POST',
        url: 'admin/jets/remove_category',
        data: {
            id
        },
        dataType: 'json',
        success: function (data) {
            console.log(data);
            console.log(id);
            if(data.success){
                console.log('Success BRE');
                $('.blog_categories_list li[data-val=' + id + ']').remove();
                check_selected($('ul').find('li.checked:first-child'));
            }
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            console.log(request, status, error);
        }
    });
}
function remove_jet_type(id){
    $.ajax({
        type: 'POST',
        url: 'admin/jets/remove_type',
        data: {
            id
        },
        dataType: 'json',
        success: function (data) {
            console.log(data);
            console.log(id);
            if(data.success){
                console.log('Success BRE');
                $('.jets_types_list li[data-val=' + id + ']').remove();
                check_selected($('ul').find('li.checked:first-child'));
            }
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            console.log(request, status, error);
        }
    });
}
function custom_selectbox(li){
    var xx = li;
    console.log(xx);
    var parent = xx.closest('.custom-selectbox');
    var val = [];
    var titles = [];
    xx.toggleClass('checked');
    xx.closest('ul').find('li.checked').each(function(i, el){
        var this_val = $(el).data("val");
        var this_title = $(el).find('.category_name').text();
        val.push(this_val);
        titles.push(this_title);
    });
    console.log(val);
    console.log(titles);
    parent.find('input').val(JSON.stringify(val));
    parent.addClass('opened');
    if(val.length > 0){
        parent.addClass('not-empty');
        parent.find('.select_count').text('(' + val.length + ')');
    }else{
        parent.removeClass('not-empty');
        parent.find('.select_count').text('');
    }
    check_selected(xx);
};
// $('.custom-selectbox li').on('click', function(e){
//     e.stopPropagation();
//     var xx = $(this);
//     var parent = $(this).closest('.custom-selectbox');
//     var val = [];
//     var titles = [];
//     xx.toggleClass('checked');
//     $(this).closest('ul').find('li.checked').each(function(el){
//         var this_val = $(this).data("val");
//         var this_title = $(this).find('.category_name').text();
//         val.push(this_val);
//         titles.push(this_title);
//     });
//     console.log(val);
//     parent.addClass('opened');
//     if(val.length > 0){
//         parent.addClass('not-empty');
//         parent.find('.select_count').text('(' + val.length + ')');
//     }else{
//         parent.removeClass('not-empty');
//         parent.find('.select_count').text('');
//     }
//     check_selected(xx);
// });
function check_selected(xx){
    console.log(xx);
    var val = [];
    var titles = [];
    var selected = xx.closest('ul').find('li.checked');
    selected.each(function(){
        var this_val = $(this).data("val");
        var this_title = $(this).find('.category_name').text();
        val.push(this_val);
        titles.push(this_title);
    });
    if(selected.length > 2){
        xx.parent().prev().text(val.length + ' selected');
    }else if(selected.length == 0){
        xx.parent().prev().text('Select Category');
    }else if(selected.length < 3){
        xx.parent().prev().text(titles.join(', '));
    }else{
        xx.parent().prev().text('Select Category');
    }
}

function check_filter_seleboxes(){
    $('.custom-selectbox li').each(function(){
        var parent = $(this).closest('.custom-selectbox');
        var val = [];

        $(this).closest('ul').find('li.checked').each(function(el){
            var this_val = $(this).data("val");
            val.push(this_val);
        });
        parent.find('input').val(JSON.stringify(val));
        if(val.length > 0){
            parent.find('.select_count').text('(' + val.length + ')');
            parent.addClass('not-empty');
        }else{
            parent.removeClass('not-empty');
            parent.find('.select_count').text('');
        }
    });
}