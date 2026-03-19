<?php
$uri = service('uri');
$menu = $uri->getSegment(2);
?>
<ul class="side-links">
    <?php if(session('teacher') !== NULL AND session('teacher') > 0){ ?>
    <li><a href="/account/dashboard" class="side-link <?php echo $menu == 'dashboard' ? 'active' : ''; ?>" title="Dashboard">Dashboard</a></li>
    <li class="mb-6"><a href="/account/classes" class="side-link <?php echo $menu == 'classes' ? 'active'  : ''; ?>" title="My Classes">My Classes</a></li>
    <!-- <li class="mb-6"><a href="/account/earnings" class="side-link <?php echo $menu == 'earnings' ? 'active'  : ''; ?>" title="My Earnings">My Earnings</a></li> -->
    <?php } ?>
    <li><a href="/account" class="side-link <?php echo empty($menu) ? 'active' : ''; ?>" title="My Account">My Account</a></li>
    <li><a href="/account/payments" class="side-link <?php echo $menu == 'payments' ? 'active' : ''; ?>" title="Payment">Payments</a></li>
    <!-- <li><a href="/account/connect" class="side-link <?php echo $menu == 'connect' ? 'active' : ''; ?>" title="Connect">Connect</a></li> -->
    <li><a href="/account/notifications" class="side-link <?php echo $menu == 'notifications' ? 'active' : ''; ?>" title="Notifications">Notifications</a></li>
    <li><a href="/account/support" class="side-link <?php echo $menu == 'support' ? 'active' : ''; ?>" title="Support">Support</a></li>
    <li><a href="/login/logout" class="side-link mt-5" title="Logout">Logout</a></li>
</ul>
