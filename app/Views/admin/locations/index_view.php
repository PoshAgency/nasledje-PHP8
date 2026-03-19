<!DOCTYPE html>
<html lang="en">
<head>

<?php 
$uri = service('uri');
$menu2 = $uri->getSegment(2);

echo view('admin/templates/head.php'); 
?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container py-100 border-bottom">
            <div class="flex aic jcsb">
                <h1 class="h3">Locations</h1>
                <div class="flex">
                    <a href="javascript:;" class="btn btn-border white-bg black mr-2" data-popup="csv-upload-popup" title="Bulk Upload">Bulk Upload</a>
                    <!-- <a href="admin/<?php // echo $menu2 == 'en' ? "en/" : ''; ?>locations/edit" class="btn black-bg white" title="Upload Class">New Location</a> -->
                </div>
            </div>
            <hr class="mt-80 mb-4">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $locations_count == 1 ? $locations_count . ' location' : $locations_count . ' locations'; ?></h3>
                <div class="search-container">
                    <form action="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>locations/search" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button"><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="my-4">
            <!-- <div class="flex aic jcsb">
                <div class="flex aic">
                    <div class="checkbox contact-forms">
                        <input type="checkbox" class="check_all_table" id="select_all">
                        <label for="select_all" class="f-14">Select All</label>
                    </div>
                    <span class="deselect_checked" style="display: none">
                        <span class="ml-3 f-14 link link-black black">Deselect (<span class="checked-amount">2</span>)</span>
                    </span>
                    <span class="delete_checked" style="display: none">
                        <span class="ml-3 f-14 link link-red red red flex aic delete_multiple" data-table="Locations" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                    <form class="edit_checked" style="display: none" method="post" action="admin/classes/edit_bulk">
                        <input type="hidden" name="ids" class="bulk_ids">
                        <button type="submit" class="ml-3 f-14 link link-red red flex aic white-bg edit_bulk">Edit bulk (<span class="checked-amount">2</span>)</button>
                    </form>
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray f-14">Sort by:</span>
                    <span class="dropdown-button f-14" data-dropdown=""><?php echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>locations/sort_by/locations.created_at/desc" class="link link-darkGray darkGray" title="">Date Added</a></li>
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>locations/sort_by/locations.title/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>locations/sort_by/locations.title/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div> -->
            <!-- <hr class="my-4"> -->
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-locations">
<?php
$c=0;
foreach($all_locations as $single){
$c++;
// $classes = (isset($single['selected_classes']) AND $single['selected_classes'] != '') ? json_decode($single['selected_classes']) : FALSE;
?>
                        <div class="table-row bottom-border" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic mb-0 py-2">
                                <!-- <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">&nbsp;</label>
                                </div> -->
                                <!-- <a href="admin/locations/edit/<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="light mr-3"><img src="<?php // echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : '/admin_assets_new/images/thumbnail-playlist-admin-x2.jpg'; ?>" alt="" class="img-fluid" style="max-width: 120px;max-height: 120px;width: 120px;object-fit: cover;height: 120px;" /></a> -->
                                <div class="flex flex-column">
                                    <span class="most-title f-16 bold mb-1 flex flex-column"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></span=>
                                    <span class="midGray mb-0 f-1">Address: <?php echo (isset($single['address']) AND $single['address'] != '') ? $single['address'] : $single['address']; ?></span>
                                    <div class="row-actions f-1">
                                        <!-- <a href="admin/<?php // echo $menu2 == 'en' ? "en/" : ''; ?>locations/edit/<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a> -->
                                        <!-- | -->
                                        <!-- <a href="admin/<?php // echo $menu2 == 'en' ? "en/" : ''; ?>locations/duplicate/<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Duplicate</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php // echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="Locations">Delete</a> -->
                                    </div>
                                </div>
                                <!-- <div class="flex aic jcr ml-auto pr-2 table-options">
                                    <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid ml-2 handle"></span>
                                </div> -->
                            </div>
                        </div>
<?php
}
?>
                    </div>
                </div>
            </div>
            <div class="pagination flex aic jcsb f-12">
                <div class="flex aic">
                    <?php echo (($page * session('per_page')) - session('per_page')); ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_locations); ?> <span class="midGray mx-1">of <?php echo $locations_count; ?></span>
                    <a href="admin/locations/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/locations/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_locations) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_locations)) == $locations_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray">Per Page: </span>
                    <span class="dropdown-button" data-dropdown=""><?php echo session('per_page'); ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="javascript:;" class="link link-darkGray darkGray set_per_page" title="">25</a></li>
                        <li><a href="javascript:;" class="link link-darkGray darkGray set_per_page" title="">50</a></li>
                        <li><a href="javascript:;" class="link link-darkGray darkGray set_per_page" title="">100</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=90"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
if($('.sortable-locations').length){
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
            console.log(post_data);
            $.ajax({
                type: "POST",
                url: "admin/locations/sort_table",
                data: post_data,
                dataType: "json",
                success: function (data) {
                    console.log(data);
                    if (data.success) {
                        console.log('SUCCESS');
                        app_msg('Saved');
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
$('#csv_upload-form').on('submit', function(e){
    e.preventDefault();
    var form = $(this);
    var url = form.attr('action');
	var button = form.find('button[type=submit]');
	var formData = new FormData(this);
    var error = false;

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
                if (data.success) {
                    console.log('SUCCESS');
                    app_msg('Saved', 'success', 2000);
                    button.removeClass('btn--loading');
                    if(data.list){
                        $('.csv_list').html(data.list);
                        $('#csv_upload-form').hide();
                    }
                } else {
                    console.log('NO SUCCESS');
                    if(data.message){
                        $.each(data.json, function(key, val){
                            form.find('[name=' + key + "]").addClass('error');
                            form.find('[id=' + key + "_container]").each(function(){
                                $(this).addClass('has-error');
                            });
                        });
                        if(dara.errors){
                            app_msg(data.errors, 'danger');
                        }
                        if(form.find(".error").length){
                            $('html, body').animate({ scrollTop: $(".error:eq(0)").offset().top - 150}, 800);
                        }
                        // form.find('[type=submit]').attr('disabled', false);
                        button.removeClass('btn--loading');
                    }else{
                        app_msg('Error white saving data!<br> Please try again', 'danger');
                        button.removeClass('btn--loading');
                    }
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
</script>
</body>
</html>