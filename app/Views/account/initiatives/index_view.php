<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container pt-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Inicijative</h1>
                <div class="ml-auto">
                    <a href="account/inicijative/new" class="btn black-bg white" title="Pokreni inicijativu">Pokreni inicijativu</a>
                </div>
            </div>
            <hr class="mt-4 mb-2">
            <div class="flex aic jcsb">
                <h3 class="num_of_items text-capitalize f-16 medium"><?php echo $initiatives_count == 1 ? $initiatives_count . ' inicijativa' : $initiatives_count . ' inicijative'; ?></h3>
                <div class="search-container">
                    <form action="account/initiatives" method="POST" class="search-form <?php echo isset($search_term) ? 'show' : ''; ?>">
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
                    <div class="table sortable-initiatives">
<?php
$c=0;
foreach($all_initiatives as $single){
$c++;
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic py-2 bottom-border white-bg">
                                <div class="flex flex-column px-2">
                                    <a href="account/pogledaj_inicijativu/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <?php echo (isset($single['template']) AND $single['template'] == 'index') ? '<span class="darkRed">(FRONT)</span>' : ''; ?>
                                    </a>
                                    <span class="midGray mb-0 f-1">by: 
                                        <?php 
                                        if(isset($single['author_title']) AND $single['author_title'] != ''){
                                            echo (isset($single['author_title']) AND $single['author_title'] != '') ? $single['author_title'] : '';
                                        }else if(isset($single['subscriber_name']) AND $single['subscriber_name'] != ''){
                                            echo isset($single['subscriber_name']) ? $single['subscriber_name'] : '';
                                        };
                                        ?>
                                    </span>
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
                    <?php echo (($page * session('per_page')) - session('per_page')) + 1; ?> - <?php echo (($page * session('per_page')) - session('per_page')) + count($all_initiatives); ?> <span class="midGray mx-1">of <?php echo $initiatives_count; ?></span>
                    <a href="account/initiatives/<?php echo $page > 1 ? $page - 1 : 1; ?>" class="table-arrow py-2 px-1 <?php echo $page == 1 ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-left.svg" alt="" class="img-fluid" /></a>
                    <a href="account/initiatives/<?php echo $page + 1; ?>" class="table-arrow py-2 px-1 <?php echo ((count($all_initiatives) < session('per_page')) OR (((($page * session('per_page')) - session('per_page')) + count($all_initiatives)) == $initiatives_count)) ? 'disabled' : ''; ?>"><img src="admin_assets_new/images/arrow-right.svg" alt="" class="img-fluid" /></a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo view('account/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="assets/js/global.js"></script>
</body>
</html>