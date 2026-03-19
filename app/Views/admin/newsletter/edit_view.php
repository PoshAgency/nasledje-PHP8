<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-5">
        <div class="container pt-100">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Discount Code <?php echo isset($current['id']) ? 'Details' : '' ?></h1>
                <a href="admin/codes" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
            </div>
            <hr class="mt-80 mb-4">
        </div>
        <form action="admin/codes/save" method="post" class="default_submit container border-bottom" id="main_form">
            <div class="row mb-5">
                <div class="col-8">
                    <h3 class="mb-3">Code</h3>
                    <div class="input-container" id="title_container">
                        <input type="text" name="code" <?php echo $current['order_id'] != '' ? 'readonly' : ''; ?>class="line-input f-3 bold black" placeholder="Enter" value="<?php echo isset($current['code']) ? $current['code'] : '' ?>" style="text-transform: none !important;font-size: 30px !important;" />
                        <?php if($current['date_used'] != ''){ ?>
                            <p class="mt-1"><small>This code is used on <?php echo (isset($current['date_used']) AND $current['date_used'] != '') ? date('m/d/Y', strtotime($current['date_used'])) : ''; ?> by <?php echo $current['firstname'] . " " . $current['lastname']; ?></small></p>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-4">
                    <h3 class="mb-3">&nbsp;</h3>
                    <div class="input-container" id="title_container">
                        <a href="javascript:;" class="btn red-bg white" onclick="make_code(12)">Generate random code</a>
                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-6">
                    <h3 class="mb-3">Discount</h3>
                    <div class="input-container">
                        <select class="line-input" name="discount">
                            <option value="">Select discount</option>
                            <option value="10" <?php echo $current['discount'] == 10 ? 'SELECTED' : ''; ?>>10%</option>
                            <option value="15" <?php echo $current['discount'] == 15 ? 'SELECTED' : ''; ?>>15%</option>
                            <option value="20" <?php echo $current['discount'] == 20 ? 'SELECTED' : ''; ?>>20%</option>
                            <option value="25" <?php echo $current['discount'] == 25 ? 'SELECTED' : ''; ?>>25%</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-6">
                    <h3 class="mb-3">Discount dates</h3>
                    <div class="row">
                        <div class="col-6">
                            <div class="input-container" id="date_container">
                                <input type="text" class="round-input datepicker" placeholder="From"  name="date_from" value="<?php echo (isset($current['date_from']) AND $current['date_from'] != '') ? date('m/d/Y', strtotime($current['date_from'])) : ''; ?>" />
                                <span class="calendar-icon"></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-container" id="date_container">
                                <input type="text" class="round-input datepicker" placeholder="To"  name="date_to" value="<?php echo (isset($current['date_to']) AND $current['date_to'] != '') ? date('m/d/Y', strtotime($current['date_to'])) : ''; ?>" />
                                <span class="calendar-icon"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row">
                <div class="col-6 for_submit">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <button type="submit" class="btn btn-wide btn-tall red-bg white">Publish Code</button>
                </div>
            </div>
        </form>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/flatpickr.js"></script>
<script src="admin_assets_new/js/app.js?v=48"></script>
<script>
function make_code(length) {
    var result           = '';
    var characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    var charactersLength = characters.length;
    for ( var i = 0; i < length; i++ ) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
    }
   $('[name=code]').val(result);
}
</script>
</body>
</html>