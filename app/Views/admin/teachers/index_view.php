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
                <h1 class="h3">Teachers</h1>
                <a href="admin/teachers/edit" class="btn black-bg white" title="New Teacher">New Teacher</a>
            </div>
            <hr class="mt-80 mb-4">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $teachers_count == 1 ? $teachers_count . ' Teacher' : $teachers_count . ' Teachers'; ?></h3>
                <div class="search-container">
                    <form action="admin/teachers/search" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button" disabled><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="my-4">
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
                        <span class="ml-3 f-14 link link-red red red flex aic delete_multiple" data-table="teachers" data-popup="delete-popup"><img src="admin_assets_new/images/trash.svg" alt="" class="img-fluid mr-05" />Delete (<span class="checked-amount">2</span>)</span>
                    </span>
                </div>
                <div class="dropdown d-inline-block">
                    <span class="midGray f-14">Sort by:</span>
                    <span class="dropdown-button f-14" data-dropdown=""><?php echo $sort_by; ?> <i class="arrow-down ml-05"></i></span>
                    <ul class="dropdown-menu drop-right row-vertical">
                        <li><a href="admin/teachers/sort_by/teachers.created_at/desc" class="link link-darkGray darkGray" title="">Date Joined</a></li>
                        <li><a href="admin/teachers/sort_by/teachers.firstname/asc" class="link link-darkGray darkGray" title="">Ascending</a></li>
                        <li><a href="admin/teachers/sort_by/teachers.firstname/desc" class="link link-darkGray darkGray" title="">Descending</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table">
<?php
foreach($all_teachers as $single){
?>
                        <div class="table-row mb-6" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic">
                                <div class="checkbox contact-forms">
                                    <input type="checkbox" class="" id="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-remove data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" />
                                    <label for="class<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">&nbsp;</label>
                                </div>
                                <a href="admin/teachers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="avatar e5e5e5-bg white medium mr-3">
                                    <?php if(isset($single['image']) AND $single['image'] != ''){ ?>
                                        <img src="<?php echo $single['image']; ?>" alt="" class="img-fluid" />
                                    <?php }else{ ?>
                                        <span class="initials white"><?php echo (isset($single['firstname']) AND $single['firstname'] != '') ? substr($single['firstname'], 0, 1) : ''; ?><?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? substr($single['lastname'], 0, 1) : ''; ?></span>
                                    <?php } ?>
                                </a>
                                <div class="flex flex-column">
                                    <a href="admin/teachers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-16 medium mb-1"><?php echo (isset($single['firstname']) AND $single['firstname'] != '') ? $single['firstname'] : ''; ?> <?php echo (isset($single['lastname']) AND $single['lastname'] != '') ? $single['lastname'] : ''; ?></a>
                                    <span class="midGray mb-1 f-1">
                                        <?php echo (isset($single['classesCount']) AND $single['classesCount'] != '') ? $single['classesCount'] . ' classes' : ''; ?>
                                    </span>
                                    <div class="row-actions f-1">
                                        <a href="admin/teachers/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                        |
                                        <a href="javascript:;" class="link link-midGray midGray ml-1 delete_record" data-popup="delete-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-table="teachers">Delete</a>
                                    </div>
                                    <?php echo (isset($single['upcoming']) AND $single['upcoming'] != '') ? $single['upcoming'] : ''; ?>
                                </div>
                                <div class="flex aic jcr ml-auto pr-2">
                                    <?php if($single['certified'] != 1){ ?>
                                        <span class="btn btn-xs red-bg white f-10 mr-2">EXTERNAL</span>
                                    <?php }else{ ?>
                                        <?php if(isset($single['super_admin']) AND $single['super_admin'] == 1){ ?>
                                            <span class="btn btn-xs red-bg white f-10 mr-2">Super Admin</span>
                                        <?php }else{ ?>
                                            <span class="btn btn-xs btn-border white-bg black f-10 mr-2">Admin</span>
                                        <?php } ?>
                                    <?php } ?>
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
            <div class="pagination flex aic jcsb f-14">
                <div class="flex aic">
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_teachers); ?> <span class="midGray mx-1">of <?php echo $teachers_count; ?></span>
                    <a href="admin/teachers/page/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="admin/teachers/page/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_teachers) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_teachers)) == $teachers_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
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
</script>
</body>
</html>