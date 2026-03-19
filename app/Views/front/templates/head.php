<base href="<?=base_url();?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta name="author" content="Nasledje">
<meta name="description" content="<?php echo isset($current['seo_description']) ? $current['seo_description'] : $current[0]['seo_description']; ?>">
<meta name="language" content="English">
<meta name="copyright" content="Nasledje">

<title><?php echo isset($current['seo_title']) ? $current['seo_title'] : $current['title']; ?> | Nasledje</title>
<!-- Google -->
<meta name="Googlebot" content="index, follow">
<meta name="revisit-after" content="3">
<meta name="Robots" content="INDEX, FOLLOW">
<!-- facebook -->
<meta property="og:site_name" content="<?php echo isset($current['seo_title']) ? $current['seo_title'] : $current[0]['seo_title']; ?>">
<meta property="og:locale" content="en_US">
<meta property="og:type" content="article">
<meta property="og:description" content="<?php echo isset($current['seo_description']) ? $current['seo_description'] : $current[0]['seo_description']; ?>">
<meta property="og:image" content="<?php echo base_url(); ?><?php echo isset($current['image']) ? $current['image'] : ''; ?>">
<meta property="og:title" content="<?php echo isset($current['seo_title']) ? $current['seo_title'] : $current[0]['seo_title']; ?>">
<meta property="og:url" content="<?php echo current_url(); ?>">
<!-- twitter -->
<meta property="twitter:card" content="">
<meta property="twitter:url" content="<?php echo current_url(); ?>">
<meta property="twitter:title" content="<?php echo isset($current['seo_title']) ? $current['seo_title'] : $current[0]['seo_title']; ?>">
<meta property="twitter:description" content="<?php echo isset($current['seo_description']) ? $current['seo_description'] : $current[0]['seo_description']; ?>">
<meta property="twitter:image" content="<?php echo base_url(); ?><?php echo isset($current['image']) ? $current['image'] : ''; ?>">
<!-- tab color -->
<meta name="theme-color" content="#208bcb">
<meta name="msapplication-navbutton-color" content="#208bcb">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="blue-translucent">

<link href="images/fav.png" rel="shortcut icon" />
<link hreflang="en-GB" rel="alternate" />

<!-- fonts -->
<link rel="stylesheet" href="css/plugins/bootstrap-grid.css">
<link rel="stylesheet" href="css/plugins/font-awesome.min.css">
<link rel="stylesheet" href="css/plugins/swiper.min.css">
<link rel="stylesheet" href="css/plugins/fancybox.min.css">
<link rel="stylesheet" href="css/style.css">

<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->

<?php echo $settings['header_js']; ?>
<?php echo (isset($current['page_header_js']) AND $current['page_header_js'] != '') ? $current['page_header_js'] : ''; ?>