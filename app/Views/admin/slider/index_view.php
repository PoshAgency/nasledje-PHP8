<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container py-100 border-bottom">
            <div class="flex aic jcsb">
                <h1 class="h3">Slider</h1>
                <a href="admin/slider/edit" class="btn black-bg white" title="New Slider">New Slider</a>
            </div>
            <hr class="mt-80 mb-4">
            <div class="flex aic jcsb">
                <div class="flex aic">
                    <div class="checkbox contact-forms">
                        <input type="checkbox" class="check_all_table" id="select_all">
                        <label for="select_all" class="f-14">Select All</label>
                    </div>
                    <span class="deselect_checked" style="display: none">
                        <span class="ml-3 f-14 link link-black black">Deselect (<span class="checked-amount">2</span>)</span>
                    </span>
                    <span class="delete_checked" style="display: none">
                        <span class="ml-3 f-14 link link-red red red flex aic delete_multiple" data-table="slider" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray f-14">Sort by:</span>
                    <span class="dropdown-button f-14" data-dropdown=""><?php echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/slider/sort_by/slider.created_at/desc" class="link link-darkGray darkGray" title="">Date Joined</a></li>
                        <li><a href="admin/slider/sort_by/slider.title/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/slider/sort_by/slider.title/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-slider">
<?php
foreach($all_sliders as $single){
?>
                        <div class="table-row mb-6" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic">
                                <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">&nbsp;</label>
                                </div>
                                <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="mr-3">
                                    <?php if(isset($single['cover_image']) AND $single['cover_image'] != ''){ ?>
                                        <img src="<?php echo $single['cover_image']; ?>" alt="" class="img-fluid" style="width: 160px;height: 90px;object-fit: cover;" />
                                    <?php } ?>
                                </a>
                                <div class="flex flex-column">
                                    <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-16 medium mb-1"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?> <?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? $single['lastname'] : ''; ?></a>
                                    <span class="midGray mb-1 f-1">
                                        <?php echo (isset($single['classesCount']) AND $single['classesCount'] != '') ? $single['classesCount'] . ' classes' : ''; ?>
                                    </span>
                                    <div class="row-actions f-1">
                                        <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="slider">Delete</a>
                                    </div>
                                    <?php echo (isset($single['upcoming']) AND $single['upcoming'] != '') ? $single['upcoming'] : ''; ?>
                                </div>
                                <div class="flex aic jcr ml-auto pr-2">
                                    <span class="f-1">Added: <?php echo (isset($single['created_at']) AND $single['created_at'] != '') ? date('m/d/Y', strtotime($single['created_at'])) : ''; ?></span>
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
            <hr class="my-4">
<?php if(count($draft_sliders) > 0){ ?>
            <h4>Draft</h4>
            <hr class="my-4">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table">
<?php
foreach($draft_sliders as $single){
?>
                        <div class="table-row mb-6" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic">
                                <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="mr-3">
                                    <?php if(isset($single['cover_image']) AND $single['cover_image'] != ''){ ?>
                                        <img src="<?php echo $single['cover_image']; ?>" alt="" class="img-fluid" style="width: 160px;height: 90px;object-fit: cover;" />
                                    <?php } ?>
                                </a>
                                <div class="flex flex-column">
                                    <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-16 medium mb-1"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?> <?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? $single['lastname'] : ''; ?></a>
                                    <span class="midGray mb-1 f-1">
                                        <?php echo (isset($single['classesCount']) AND $single['classesCount'] != '') ? $single['classesCount'] . ' classes' : ''; ?>
                                    </span>
                                    <div class="row-actions f-1">
                                        <a href="admin/slider/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="slider">Delete</a>
                                    </div>
                                    <?php echo (isset($single['upcoming']) AND $single['upcoming'] != '') ? $single['upcoming'] : ''; ?>
                                </div>
                                <div class="flex aic jcr ml-auto pr-2">
                                    <span class="f-1">Added: <?php echo (isset($single['created_at']) AND $single['created_at'] != '') ? date('m/d/Y', strtotime($single['created_at'])) : ''; ?></span>
                                </div>
                            </div>
                        </div>
<?php
}
?>
                    </div>
                </div>
            </div>
<?php
}
?>
        </div>
    </div>
</main>
<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=48"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
if($('.sortable-slider').length){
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
                url: "admin/playlists/sort_table",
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