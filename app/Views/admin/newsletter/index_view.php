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
                <h1 class="h3">Newsletter</h1>
                <div class="ml-auto">
                    <a href="javascript:;" class="btn black-bg white csv_export" title="Upload Class">EXPORT TO CSV</a>
                </div>
            </div>
            <hr class="mt-80 mb-4">
            <!-- <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php // echo $newsletter_count == 1 ? $newsletter_count . ' Code' : $newsletter_count . ' newsletter'; ?></h3>
                <div class="search-container">
                    <form action="admin/newsletter/search" method="POST" class="search-form <?php // echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php // echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button" disabled><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div> -->
            <!-- <hr class="my-4"> -->
            <!-- <pre>
                <?php // print_r($all_newsletter); ?>
            </pre> -->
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
                        <span class="ml-3 f-14 link link-red red red flex aic delete_multiple" data-table="newsletter" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                </div>
                <a href="/csv_newsletter.csv" class="link link-black black text-underline f-1" download title="DOWNLOAD CSV">DOWNLOAD CSV</a>
                <!-- <div class="dropdown d-inline-block">
                    <span class="midGray f-14">Sort by:</span>
                    <span class="dropdown-button f-14" data-dropdown=""><?php // echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/newsletter/sort_by/newsletter.created_at/desc" class="link link-darkGray darkGray" title="">Date Added</a></li>
                        <li><a href="admin/newsletter/sort_by/newsletter.title/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/newsletter/sort_by/newsletter.title/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                        <li><a href="admin/newsletter/sort_by/countView/desc" class="link link-darkGray darkGray" title="">Popularity</a></li>
                        <li><a href="admin/newsletter/sort_by/classRate/desc" class="link link-darkGray darkGray" title="">Best Rated</a></li>
                    </ul>
                </div> -->
            </div>
            <hr class="my-4">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table">
<?php
foreach($all_newsletter as $single){
?>
                        <div class="table-row" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic mb-3">
                                <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">&nbsp;</label>
                                </div>
                                <div class="flex flex-column">
                                    <a href="admin/newsletter/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-16 medium mb-1"><?php echo (isset($single['email']) AND $single['email'] != '') ? $single['email'] : ''; ?></a>
                                    <!-- <span class="midGray mb-1 f-14">Discount date: <?php // echo (isset($single['date_from']) AND $single['date_from'] != '') ? date('m/d/Y', strtotime($single['date_from'])) : ''; ?> - <?php // echo (isset($single['date_to']) AND $single['date_to'] != '') ? date('m/d/Y', strtotime($single['date_to'])) : ''; ?></span> -->
                                    <div class="row-actions f-1 midGray">
                                        <a href="admin/newsletter/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="newsletter">Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php
}
?>
                    </div>
                </div>
            </div>
            <div class="pagination flex aic jcsb f-14">
                <div class="flex aic">
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_newsletter); ?> <span class="midGray mx-1">of <?php echo $newsletter_count; ?></span>
                    <a href="admin/newsletter/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/newsletter/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_newsletter) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_newsletter)) == $newsletter_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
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
<script src="admin_assets_new/js/app.js?v=48"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
$('.csv_export').on('click', function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: 'admin/newsletter/export_csv',
        dataType: 'json',
        success: function (data) {
            console.log(data);
            app_msg('Success');
        },
        error: function (request, status, error) {
            app_msg('Error');
        }
    });
});
</script>
</body>
</html>