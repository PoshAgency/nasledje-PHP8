<!DOCTYPE html>
<html lang="en">
<head>

<?php 
echo view('admin/templates/head.php'); 
?>
<style>
.reports:hover {
    opacity: 0.5;
}
.reports {
    cursor: pointer;
	width: 24px;
	height: 24px;
}
.reports-popup {
	position: fixed;
	top: 50%;
	left: calc(50% + 145px);
	transform: translate(-50%, -40%);
	width: 1000px;
	background: #fff;
	z-index: 11111;
	padding: 20px;
	box-shadow: 0 0 50px 0 rgba(0,0,0,0.2);
	opacity: 0;
	pointer-events: none;
	visibility: hidden;
    transsition: all 0.3s ease;
    border-radius: 10px;
}
.reports-popup.show {
	opacity: 1;
	pointer-events: auto;
	visibility: visible;
	transform: translate(-50%, -40%);
}
.close_report {
	position: absolute;
	top: 0;
	right: 0;
	line-height: 1;
	padding: 5px 10px;
	font-size: 30px;
	cursor: pointer;
}
.gap-2 {
	gap: 20px;
}
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container py-5 border-bottom">
            <div class="flex aic jcsb">
                <h1 class="h3">Konkursi</h1>
                <a href="admin/konkursi/edit" class="btn black-bg white" title="Upload Class">New Konkurs</a>
            </div>
            <hr class="mt-4 mb-2">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $konkursi_count == 1 ? $konkursi_count . ' Konkurs' : $konkursi_count . ' Konkursi'; ?></h3>
                <div class="search-container">
                    <form action="admin/konkursi/search" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button"><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="mt-2 mb-2">
            <div class="flex aic jcsb">
                <div class="flex aic">
                    <div class="checkbox contact-forms">
                        <input type="checkbox" class="check_all_table" id="select_all">
                        <label for="select_all" class="f-12">Select All</label>
                    </div>
                    <span class="deselect_checked" style="display: none">
                        <span class="ml-3 f-12 link link-black black">Deselect (<span class="checked-amount">2</span>)</span>
                    </span>
                    <span class="delete_checked" style="display: none">
                        <span class="ml-3 f-12 link link-red red red flex aic delete_multiple" data-table="Konkursi" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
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
                        <li><a href="admin/konkursi/sort_by/konkursi.first_round/asc" class="link link-darkGray darkGray" title="">First round deadline ↑</a></li>
                        <li><a href="admin/konkursi/sort_by/konkursi.first_round/desc" class="link link-darkGray darkGray" title="">First round deadline ↓</a></li>
                        <!-- <li><a href="admin/konkursi/sort_by/konkursi.second_round/desc" class="link link-darkGray darkGray" title="">End Date</a></li> -->
                        <li><a href="admin/konkursi/sort_by/konkursi.title/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/konkursi/sort_by/konkursi.title/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-2 mb-0">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-konkursi">
<?php
$c=0;
foreach($all_konkursi as $single){
$c++;
$classes = (isset($single['selected_classes']) AND $single['selected_classes'] != '') ? json_decode($single['selected_classes']) : FALSE;
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic py-2 bottom-border white-bg">
                                <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" style="margin-left: 20px !important;padding-left: 35px;">&nbsp;</label>
                                </div>
                                <!-- <a href="admin/konkursi/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="light mr-3"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : '/admin_assets_new/images/thumbnail-playlist-admin-x2.jpg'; ?>" alt="" class="img-fluid" style="max-width: 120px;max-height: 120px;width: 120px;object-fit: cover;height: 120px;" /></a> -->
                                <div class="flex flex-column">
                                    <a href="admin/konkursi/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <br>
                                    </a>
                                    <span class="midGray mb-1 f-1">
                                        Konkurs traje do 
                                        <?php if(isset($single['second_round']) AND $single['second_round'] != ''){ ?>
                                            <?php echo date('d.m.Y', strtotime($single['second_round'])); ?>
                                        <?php }else{ ?>
                                            <?php echo date('d.m.Y', strtotime($single['first_round'])); ?>
                                        <?php } ?>
                                    </span>
                                    <!-- <span class="midGray mb-1 f-1">by: <?php echo (isset($single['users_name']) AND $single['users_name'] != '') ? $single['users_name'] : 'Nasleđe'; ?></span> -->
                                    <div class="row-actions f-1">
                                        <a href="admin/konkursi/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="admin/konkursi/duplicate/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-midGray midGray ml-1">Duplicate</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="Konkursi">Delete</a>
                                    </div>
                                </div>
                                <div class="flex aic jcr ml-auto pr-2 table-options">
                                    <?php if(isset($single['is_closed']) AND $single['is_closed'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3 mr-2">
                                        Završen
                                    </span>
                                    <?php } ?>                                    
                                    <a href="javascript:;" class="reports" onclick="$('#report_<?php echo $single['id']; ?>').addClass('show');">
                                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 106.86 122.88" style="enable-background:new 0 0 106.86 122.88" xml:space="preserve">
                                            <style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style><g><path class="st0" d="M39.62,64.58c-1.46,0-2.64-1.41-2.64-3.14c0-1.74,1.18-3.14,2.64-3.14h34.89c1.46,0,2.64,1.41,2.64,3.14 c0,1.74-1.18,3.14-2.64,3.14H39.62L39.62,64.58z M46.77,116.58c1.74,0,3.15,1.41,3.15,3.15c0,1.74-1.41,3.15-3.15,3.15H7.33 c-2.02,0-3.85-0.82-5.18-2.15C0.82,119.4,0,117.57,0,115.55V7.33c0-2.02,0.82-3.85,2.15-5.18C3.48,0.82,5.31,0,7.33,0h90.02 c2.02,0,3.85,0.83,5.18,2.15c1.33,1.33,2.15,3.16,2.15,5.18v50.14c0,1.74-1.41,3.15-3.15,3.15c-1.74,0-3.15-1.41-3.15-3.15V7.33 c0-0.28-0.12-0.54-0.31-0.72c-0.19-0.19-0.44-0.31-0.72-0.31H7.33c-0.28,0-0.54,0.12-0.73,0.3C6.42,6.8,6.3,7.05,6.3,7.33v108.21 c0,0.28,0.12,0.54,0.3,0.72c0.19,0.19,0.45,0.31,0.73,0.31H46.77L46.77,116.58z M98.7,74.34c-0.51-0.49-1.1-0.72-1.78-0.71 c-0.68,0.01-1.26,0.27-1.74,0.78l-3.91,4.07l10.97,10.59l3.95-4.11c0.47-0.48,0.67-1.1,0.66-1.78c-0.01-0.67-0.25-1.28-0.73-1.74 L98.7,74.34L98.7,74.34z M78.21,114.01c-1.45,0.46-2.89,0.94-4.33,1.41c-1.45,0.48-2.89,0.97-4.33,1.45 c-3.41,1.12-5.32,1.74-5.72,1.85c-0.39,0.12-0.16-1.48,0.7-4.81l2.71-10.45l0,0l20.55-21.38l10.96,10.55L78.21,114.01L78.21,114.01 z M39.62,86.95c-1.46,0-2.65-1.43-2.65-3.19c0-1.76,1.19-3.19,2.65-3.19h17.19c1.46,0,2.65,1.43,2.65,3.19 c0,1.76-1.19,3.19-2.65,3.19H39.62L39.62,86.95z M39.62,42.26c-1.46,0-2.64-1.41-2.64-3.14c0-1.74,1.18-3.14,2.64-3.14h34.89 c1.46,0,2.64,1.41,2.64,3.14c0,1.74-1.18,3.14-2.64,3.14H39.62L39.62,42.26z M24.48,79.46c2.06,0,3.72,1.67,3.72,3.72 c0,2.06-1.67,3.72-3.72,3.72c-2.06,0-3.72-1.67-3.72-3.72C20.76,81.13,22.43,79.46,24.48,79.46L24.48,79.46z M24.48,57.44 c2.06,0,3.72,1.67,3.72,3.72c0,2.06-1.67,3.72-3.72,3.72c-2.06,0-3.72-1.67-3.72-3.72C20.76,59.11,22.43,57.44,24.48,57.44 L24.48,57.44z M24.48,35.42c2.06,0,3.72,1.67,3.72,3.72c0,2.06-1.67,3.72-3.72,3.72c-2.06,0-3.72-1.67-3.72-3.72 C20.76,37.08,22.43,35.42,24.48,35.42L24.48,35.42z"/></g>
                                        </svg>
                                    </a>
                                    <!-- <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid ml-2 handle"></span> -->
                                </div>
                            </div>
                        </div>
                        <div class="reports-popup" id="report_<?php echo $single['id']; ?>">
                            <span class="close_report" onclick="$('#report_<?php echo $single['id']; ?>').removeClass('show');">×</span>
                            <h3 class="darkGray"><?php echo $single['title']; ?> - Примљени извештаји</h3>
                            <?php 
                            if(isset($single['izvestaji']) AND is_array($single['izvestaji']) AND count($single['izvestaji']) > 0){ 
                                foreach($single['izvestaji'] as $izvestaj){
                            ?>
                                <?php 
                                if(isset($izvestaj['submited']) AND is_array($izvestaj['submited']) AND count($izvestaj['submited']) > 0){ 
                                ?>
                                <h5 class="darkGray f-18 bottom-border border-light py-2"><?php echo $izvestaj['title']; ?></h5>
                                <?php
                                    foreach($izvestaj['submited'] as $grantisti){
                                ?>
                                <div class="grantisti-izvestaj bottom-border border-light py-1 mb-1">
                                    <div class="izvestaj flex aic gap-2 f-14">
                                        <p>Корисник: <?php echo $grantisti['user_name']; ?></p>
                                        <p>Датум подношења: <?php echo srb_date($grantisti['created_at']); ?></p>
                                        <a href="<?php echo $grantisti['url']; ?>" class="white black-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3">Погледај извештај</a>
                                    </div>
                                </div>
                                <?php
                                    }
                                }
                                ?>
                            <?php
                                }
                            }
                            ?>
                        </div>
<?php
}
?>
                    </div>
                </div>
            </div>
            <div class="pagination flex aic jcsb f-12">
                <div class="flex aic">
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_konkursi); ?> <span class="midGray mx-1">of <?php echo $konkursi_count; ?></span>
                    <a href="admin/konkursi/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/konkursi/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_konkursi) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_konkursi)) == $konkursi_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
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
<script src="/admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
if($('.sortable-konkursi').length){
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
                url: "admin/konkursi/sort_table",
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