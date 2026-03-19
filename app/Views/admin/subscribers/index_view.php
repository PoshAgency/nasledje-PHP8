<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container py-6 border-bottom">
            <div class="flex aic jcsb">
                <h1 class="h3">Users</h1>
                <!-- <a href="admin/subscribers/edit" class="btn black-bg white" title="New Live Event">New Live Event</a> -->
                <!-- <div class="flex aic jcr subscribers_option">
                    <div class="checkbox mr-2">
                        <input type="checkbox" class="all_subscribers" id="all_subscribers" checked>
                        <label for="all_subscribers" class="f-12 pl-3">SUBSCRIBED</label>
                    </div>
                    <div class="checkbox m-0">
                        <input type="checkbox" class="non_subscribers" id="non_subscribers" checked>
                        <label for="non_subscribers" class="f-12 pl-3">NON SUBSCRIBED</label>
                    </div>
                </div> -->
            </div>
            <hr class="mt-6 mb-2">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $subscribers_count == 1 ? $subscribers_count . ' User' : $subscribers_count . ' Users'; ?></h3>
                <div class="search-container">
                    <form action="admin/subscribers/search" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button"><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="mt-2 mb-4">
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
                        <span class="ml-3 f-14 link link-red red red flex aic delete_multiple" data-table="subscribers" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray f-14">Sort by:</span>
                    <span class="dropdown-button f-14" style="background: rgba(0, 0, 0, 0);" data-dropdown=""><?php echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/subscribers/sort_by/subscribers.created_at/desc" class="link link-darkGray darkGray" title="">Date Joined</a></li>
                        <li><a href="admin/subscribers/sort_by/subscribers.firstname/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/subscribers/sort_by/subscribers.firstname/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div>
            <hr class="mt-4 mb-0">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table">
<?php
foreach($all_subscribers as $single){
?>
                        <div class="table-row mb-0" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic py-2 bottom-border white-bg">
                                <div class="checkbox contact-forms ml-2">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">&nbsp;</label>
                                </div>
                                <a href="admin/subscribers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="avatar e5e5e5-bg white medium mr-3">
                                    <?php if(isset($single['image']) AND $single['image'] != ''){ ?>
                                        <img src="<?php echo $single['image']; ?>" alt="" class="img-fluid" />
                                    <?php }else{ ?>
                                        <span class="initials white"><?php echo (isset($single['firstname']) AND $single['firstname'] != '') ? substr($single['firstname'], 0, 1) : ''; ?><?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? substr($single['lastname'], 0, 1) : ''; ?></span>
                                    <?php } ?>
                                </a>
                                <div class="flex flex-column">
                                    <a href="admin/subscribers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-16 medium mb-0"><?php echo (isset($single['firstname']) AND $single['firstname'] != '') ? $single['firstname'] : ''; ?> <?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? $single['lastname'] : ''; ?></a>
                                    <span class="f-12 midGray mt-0 mb-1">Registrovan: <?php echo (isset($single['created_at']) AND $single['created_at'] != '') ? date('m/d/Y', strtotime($single['created_at'])) : ''; ?></span>
                                    <div class="row-actions f-1">
                                        <a href="admin/subscribers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray mx-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="subscribers">Delete</a>
                                        <?php if($single['status'] == 1){ ?>
                                        |
                                        <a href="javascript:;" class="link link-textGreen textGreen mx-1 approve_record" data-popup="approve-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="subscribers" data-status="2">Approve</a>                                            
                                        <?php }else if($single['status'] == 0){ ?>
                                        |
                                        <span class="darkRed ml-1">Email nije verifikovan</span>
                                        <?php } ?>
                                    </div>
                                </div>
                                <?php 
                                switch($single['status']){
                                    case 0:
                                        $msg = 'Email nije verifikovan';
                                        $color = 'darkRed-bg';
                                        break;
                                    case 1:
                                        $msg = 'Nalog nije odobren';
                                        $color = 'orange-bg';
                                        break;
                                    case 2:
                                        $msg = 'Nalog je odobren';
                                        $color = 'green-bg';
                                        break;
                                }
                                ?>
                                <span class="white <?php echo $color; ?> mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3 mr-2">
                                    <?php echo $msg; ?>
                                </span>                               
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
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_subscribers); ?> <span class="midGray mx-1">of <?php echo $subscribers_count; ?></span>
                    <a href="admin/subscribers/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/subscribers/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_subscribers) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_subscribers)) == $subscribers_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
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
$('.subscribers_option input[type=checkbox]').on('change', function(){
    var all_subscribers = $('.all_subscribers').prop('checked');
    var non_subscribers = $('.non_subscribers').prop('checked');

    console.log('all_subscribers: ' , all_subscribers);
    console.log('non_subscribers: ' , non_subscribers);

    if(non_subscribers && all_subscribers){
        window.location = '/admin/subscribers';
    }else if(non_subscribers){
        window.location = '/admin/non_subscribers';
    }else{
        window.location = '/admin/all_subscribers';
    }
});
</script>
</body>
</html>