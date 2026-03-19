<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>
<style>
.table-row img:hover {
	opacity: 1;
}
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container pt-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Resursi</h1>
            </div>
            <hr class="mt-4 mb-2">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $resources_count == 1 ? $resources_count . ' Resurs' : $resources_count . ' Resursi'; ?></h3>
                <div class="search-container">
                    <form action="account/resources" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
                        <input type="text" name="search_term" class="seach-input" value="<?php echo isset($search_term) ? $search_term : ''; ?>">
                        <button type="submit" class="search-button"><img src="admin_assets_new/images/search-icon.svg" alt="" class="img-fluid" /></button>
                    </form>
                </div>
            </div>
            <hr class="mt-2 mb-2">
        </div>
        <div class="container pb-5">
            <div class="row">
                <div class="col-12 mb-2">
                    <div class="table sortable-resources">
<?php
foreach($all_resources as $single){
    if(!empty($single['image'])) {
        $extension = pathinfo($single['image'], PATHINFO_EXTENSION);
        switch ($extension) {
            case 'pdf':
                $icon = '/admin_assets_new/images/pdf.png';
                break;
            case 'doc':
                $icon = '/admin_assets_new/images/doc.png';
                break;
            case 'docx':
                $icon = '/admin_assets_new/images/doc.png';
                break;
            case 'zip':
                $icon = '/admin_assets_new/images/file.png';
                break;
            default:
                $icon = $single['image'];
                break;
        }                                
    }else{
        $icon = '/admin_assets_new/images/upload-icon.svg';
    }
        if(!empty($single['image'])) {
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic py-2 bottom-border white-bg">
                                <div class="flex aic px-2" style="gap: 20px;">
                                    <img src="<?php echo $icon; ?>" alt="" class="img-fluid" style="width: 40px;height: 40px;object-fit: cover;" />
                                    <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>                                        
                                </div>
                                <div class="flex aic jcr ml-auto pr-0 table-options">
                                    <a href="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3 mr-2">
                                        Преузми
                                    </a>
                                </div>
                            </div>
                        </div>
<?php
    }
}
?>
                    </div>
                </div>                
            </div>
            <div class="pagination flex aic jcsb f-12">
                <div class="flex aic">
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_resources); ?> <span class="midGray mx-1">of <?php echo $resources_count; ?></span>
                    <a href="account/resources/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="account/resources/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_resources) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_resources)) == $resources_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo view('account/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=48"></script>
</body>
</html>