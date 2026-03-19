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
        <div class="container py-5 border-bottom">
            <div class="flex aic jcsb">
                <h1 class="h3">Digitalizovano nasledje članci</h1>
                <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje_postovi/edit" class="btn black-bg white" title="Upload Class">New Digitalizovano nasledje</a>
            </div>
            <hr class="mt-4 mb-2">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $digitalizovano_nasledje_postovi_count == 1 ? $digitalizovano_nasledje_postovi_count . ' post' : $digitalizovano_nasledje_postovi_count . ' postova'; ?></h3>
                <div class="search-container">
                    <form action="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje_postovi/search" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button"><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="mt-2 mb-2">
            <div class="flex aic jcsb">
                <div class="flex aic pl-2">
                    <div class="checkbox contact-forms">
                        <input type="checkbox" class="check_all_table" id="select_all">
                        <label for="select_all" class="f-12">Select All</label>
                    </div>
                    <span class="deselect_checked" style="display: none">
                        <span class="ml-3 f-12 link link-black black">Deselect (<span class="checked-amount">2</span>)</span>
                    </span>
                    <span class="delete_checked" style="display: none">
                        <span class="ml-3 f-12 link link-red red red flex aic delete_multiple" data-table="digitalizovano_nasledje_postovi" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                    <!-- <form class="edit_checked" style="display: none" method="post" action="admin/classes/edit_bulk">
                        <input type="hidden" name="ids" class="bulk_ids">
                        <button type="submit" class="ml-3 f-14 link link-red red flex aic white-bg edit_bulk">Edit bulk (<span class="checked-amount">2</span>)</button>
                    </form> -->
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray f-12">Sort by:</span>
                    <span class="dropdown-button f-12 px-1 py-05" style="background: none;" data-dropdown=""><?php echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/sort_by/digitalizovano_nasledje_postovi.created_at/desc" class="link link-darkGray darkGray" title="">Date Added</a></li>
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/sort_by/digitalizovano_nasledje_postovi.title/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/sort_by/digitalizovano_nasledje_postovi.title/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-2 mb-0">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-digitalizovano_nasledje_postovi">
<?php
$c=0;
foreach($all_digitalizovano_nasledje_postovi as $single){
$c++;
$classes = (isset($single['selected_classes']) AND $single['selected_classes'] != '') ? json_decode($single['selected_classes']) : FALSE;
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic py-2 bottom-border white-bg">
                                <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" style="margin-left: 20px !important;padding-left: 35px;">&nbsp;</label>
                                </div>
                                <a href="admin/digitalizovano_nasledje_postovi/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="light mr-3"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : '/admin_assets_new/images/thumbnail-playlist-admin-x2.jpg'; ?>" alt="" class="img-fluid" style="max-width: 60px;max-height: 60px;width: 60px;object-fit: cover;height: 60px;" /></a>
                                <div class="flex flex-column">
                                    <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?><br>
                                        <?php echo (isset($single['template']) AND $single['template'] == 'index') ? '<span class="darkRed">(FRONT)</span>' : ''; ?>
                                    </a>
                                    <span class="midGray mb-0 f-1">Category: <?php
                                        echo (isset($single['category_title']) AND $single['category_title'] != '') ? $single['category_title'] : '';
                                        // if(isset($single['author_title']) AND $single['author_title'] != ''){
                                        //     echo (isset($single['author_title']) AND $single['author_title'] != '') ? $single['author_title'] : '';
                                        // }else if(isset($single['subscriber_name']) AND $single['subscriber_name'] != ''){
                                        //     echo isset($single['subscriber_name']) ? $single['subscriber_name'] : '';
                                        // }; 
                                        ?></span>
                                    <div class="row-actions f-1 mt-1">
                                        <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje_postovi/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-05">Edit</a>
                                        |
                                        <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje_postovi/duplicate/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-midGray midGray mx-05">Duplicate</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-05 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="digitalizovano_nasledje_postovi">Delete</a>
                                    </div>
                                </div>
                                <div class="flex aic jcr ml-auto pr-2 table-options">
                                    <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid ml-2 handle"></span>
                                </div>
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
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_digitalizovano_nasledje_postovi); ?> <span class="midGray mx-1">of <?php echo $digitalizovano_nasledje_postovi_count; ?></span>
                    <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?><?php echo (isset($landing) AND $landing == 1) ? 'landing' : 'digitalizovano_nasledje_postovi'; ?>/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_digitalizovano_nasledje_postovi) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_digitalizovano_nasledje_postovi)) == $digitalizovano_nasledje_postovi_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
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
<script src="admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
if($('.sortable-digitalizovano_nasledje_postovi').length){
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
                url: "admin/digitalizovano_nasledje_postovi/sort_table",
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

</script>
</body>
</html>