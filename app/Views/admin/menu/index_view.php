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
                <h1 class="h3">Menu</h1>
            </div>
            <hr class="mt-80 mb-4">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table">
<?php
foreach($all_menu as $single){
?>
                        <div class="table-row" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" style="border-bottom: 1px solid #f0f0f0;margin-bottom: 40px;">
                            <div class="class-item flex aic mb-3">
                                <div class="flex flex-column light">
                                    <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>menu/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 medium mb-05"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
                                </div>
                                <div class="flex flex-column ml-auto text-right f-12 pr-2">
                                    <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>menu/edit/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="btn btn-xs red-bg white f-1">EDIT</a>
                                </div>
                            </div>
                        </div>
<?php
}
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=90"></script>
<script>
var current_page = '<?php $uri = service('uri'); echo $uri->getSegment(2); ?>';
</script>
</body>
</html>