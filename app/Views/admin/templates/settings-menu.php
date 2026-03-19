<?php
$uri = service('uri');
$menu2 = $uri->getSegment(2);
$menu3 = $uri->getSegment(3);
// echo $menu2;
// echo '<br>';
// echo $menu3;
?>
<style>
.single-conversation.active {
	font-weight: 700 !important;
}
</style>
<ul class="top-border" style="position: sticky;top: 20px;max-height: 60vh;overflow-y: auto;">
    <li class="single_conversation"><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>settings#general" data-settings-tabs="#general" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">GLOBALNO</a></li>
    <li class="single_conversation"><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>menu" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'menu' ? 'active' : ''; ?>">MENU</a></li>
    <!-- <li class="single_conversation"><a href="admin/settings#spisak_zastupnika" data-settings-tabs="#spisak_zastupnika" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">SPISAK ZASTUPNIKA</a></li> -->
    <!-- <li class="single_conversation"><a href="admin/settings#popup" data-settings-tabs="#popup" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">POPUP</a></li> -->
    <!-- <li class="single_conversation"><a href="admin/settings#fuel" data-settings-tabs="#fuel" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'fuel' ? 'active' : ''; ?>">FUEL</a></li> -->
    <!-- <li class="single_conversation"><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>slider" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">SLIDER</a></li> -->
    <li class="single_conversation"><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>settings#scripts" data-settings-tabs="#scripts" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">SKRIPTE (GA, GTM...)</a></li>
    <!-- <li class="single_conversation"><a href="admin/notifications" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'notifications' ? 'active' : ''; ?>">NOTIFICATIONS</a></li> -->
    <!-- <li class="single_conversation"><a href="admin/machines" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">MACHINES</a></li> -->
    <!-- <li class="single_conversation"><a href="admin/featuredvideos" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php echo $menu2 == 'dashboard' ? 'active' : ''; ?>">Featured Videos</a></li> -->
    <li class="single_conversation"><a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>settings#announcement" data-settings-tabs="#announcement" class="single-conversation flex aic bottom-border bold text-uppercase f-10 <?php // echo $menu2 == 'dashboard' ? 'active' : ''; ?>">NOTIFIKACIJE</a></li>
</ul>