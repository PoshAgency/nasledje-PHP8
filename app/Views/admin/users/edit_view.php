<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
<base href="<?php echo base_url();?>">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="admin_assets/assets/images/favicon.png">
    <title>Material pro admin Template - The Ultimate Multipurpose admin template</title>
	<link rel="canonical" href="https://www.wrappixel.com/templates/xtremeadmin/" />
    <!-- This Page CSS -->
    <link href="admin_assets/assets/libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
	<link rel="stylesheet" href="admin_assets/css/toast.css">
    <!-- Custom CSS -->
    <link href="admin_assets/dist/css/style.min.css" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
<?php
echo view('admin/templates/header.php');
?>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
<?php
echo view('admin/templates/menu_left.php');
?>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 col-12 align-self-center">
                    <h3 class="text-themecolor mb-0"><?php echo isset($title) ? $title : '' ?></h3>
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                        <li class="breadcrumb-item active"><?php echo isset($title) ? $title : '' ?></li>
                    </ol>
                </div>
                <div class="col-md-7 col-12 align-self-center d-none d-md-block">
                    <div class="d-flex mt-2 justify-content-end">
                        <div class="d-flex mr-3 ml-2">
                            <div class="chart-text mr-2">
                                <h6 class="mb-0"><small>THIS MONTH</small></h6>
                                <h4 class="mt-0 text-info">$58,356</h4>
                            </div>
                            <div class="spark-chart">
                                <div id="monthchart"></div>
                            </div>
                        </div>
                        <div class="d-flex ml-2">
                            <div class="chart-text mr-2">
                                <h6 class="mb-0"><small>LAST MONTH</small></h6>
                                <h4 class="mt-0 text-primary">$48,356</h4>
                            </div>
                            <div class="spark-chart">
                                <div id="lastmonthchart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <div class="row">
                    <!-- Column -->
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <form class="default_submit" action="admin/users/save" method="post" enctype="multipart/form-data">
                                    <div class="form-body">
                                        <h5 class="card-title"><?php echo isset($title) ? $title : '' ?>
											<?php echo isset($current['firstname']) ? $current['firstname'] : '' ?>
											<?php echo isset($current['lastname']) ? $current['lastname'] : '' ?>
										</h5>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">First Name</label>
                                                    <input type="text" name="firstname" class="form-control" placeholder="First Name" value="<?php echo isset($current['firstname']) ? $current['firstname'] : '' ?>">
												</div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Last Name</label>
                                                    <input type="text" name="lastname" class="form-control" placeholder="Last Name" value="<?php echo isset($current['lastname']) ? $current['lastname'] : '' ?>">
												</div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Email</label>
                                                    <input type="email" name="email" class="form-control" placeholder="Email" value="<?php echo isset($current['email']) ? $current['email'] : '' ?>">
												</div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">New Password</label>
                                                    <input type="text" name="password" class="form-control" placeholder="Enter only if you change">
												</div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Type</label>
                                                    <select name="usertype" class="form-control" data-placeholder="Choose a Type of user" tabindex="1">
														<option value="" disabled selected>Type of user</option>
<?php
foreach($usertypes as $key => $value)
{
?>
                                                        <option value="<?php echo $value['id'] ?>"  <?php echo (isset($current['usertype']) AND $current['usertype'] == $value['id']) ? 'SELECTED' : '' ?>><?php echo $value['title'] ?></option>
<?php
}
?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <br/>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" name="status"  id="customRadioInline1" name="customRadioInline1" class="custom-control-input" value="0" <?php echo (isset($current['status']) AND $current['status'] == 0) ? 'CHECKED' : '' ?>>
                                                        <label class="custom-control-label" for="customRadioInline1">Active</label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" name="status" id="customRadioInline2" name="customRadioInline1" class="custom-control-input" value="1" <?php echo (isset($current['status']) AND $current['status'] == 1) ? 'CHECKED' : '' ?>>
                                                        <label class="custom-control-label" for="customRadioInline2">Blocked</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <hr>
									</div>
                                    <div class="form-actions mt-5">
										<input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
<?php
echo view('admin/templates/footer.php');
?>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- customizer Panel -->
    <!-- ============================================================== -->
<?php
echo view('admin/templates/customizer.php');
?>
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="admin_assets/assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="admin_assets/assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="admin_assets/assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <script src="admin_assets/dist/js/app.min.js"></script>
    <script src="admin_assets/dist/js/app.init.js"></script>
    <script src="admin_assets/dist/js/app-style-switcher.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="admin_assets/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="admin_assets/assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="admin_assets/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="admin_assets/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="admin_assets/dist/js/custom.min.js"></script>
    <!-- This Page JS -->
    <script src="admin_assets/assets/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script src="admin_assets/assets/libs/magnific-popup/meg.init.js"></script>
	<script src="admin_assets/js/toast-plugin/jquery.toast.min.js"></script>
	
	<!-- My JS used across site -->
	<script src="admin_assets/js/admin/common.js"></script>
</body>

</html>