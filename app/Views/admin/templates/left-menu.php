<?php
$uri = service('uri');
$menu_inner = $uri->getSegment(3);
$menu = $uri->getSegment(2);
?>
<style>
.side-link.has-arrow {
	position: relative;
	display: block;
}
.side-link.has-arrow::before {
	content: "";
	position: absolute;
	top: 5px;
	right: 0;
	border: 5px solid rgba(0,0,0,0);
	border-top: 5px solid #fff;
}
.side-link.has-arrow::before {
	content: "";
	position: absolute;
	top: 5px;
	right: 0;
	border: 5px solid rgba(0,0,0,0);
	border-top: 5px solid #fff;
}
.separator {
	border-bottom: 1px solid rgba(255, 255, 255, 0.4);
}
@media (max-width: 767px){
.menu-button.mobile-inline {
	filter: invert();
	position: absolute;
	top: 34px;
	left: 15px;
}
.admin-menu {
	width: calc(100% - 20px);
}
.admin-menu .side-links {
	padding: 30px 35px;
	position: fixed;
	top: 120px;
	background: #f8f8f8;
	left: 0;
	width: 100%;
	transition: all 0.5s cubic-bezier(.13,.56,.38,.89) 0s;
	opacity: 0;
	pointer-events: none;
}
.admin-menu .side-links .side-link {
	color: #000;
}
body.menu-opened .admin-menu .side-links {
	top: 80px;
	pointer-events: all;
	opacity: 1;
}
.main-content {
	margin-left: 0;
	padding: 0 20px;
}
.mt-mob-5 {
	margin-top: 50px !important;
}
.mb-mob-0 {
	margin-bottom: 0px !important;
}
}
</style>
<aside class="admin-menu flex flex-column">
    <div class="admin-logo">
        <img src="<?php echo $settings['logo']; ?>" alt="" class="img-fluid" style="width: 64px;margin: auto;filter: invert(1)" />
    </div>
    <ul class="side-links">
        <li><a href="admin/pages" class="side-link <?php echo $menu == 'pages' ? 'active' : ''; ?>" title="Strane">Strane</a></li>
        <li class="separator"></li>
        <li>
            <a href="javascript:;" class="side-link has-arrow <?php echo $menu == 'digitalizovano_nasledje' ? 'active' : ''; ?>" title="initiatives" onclick="$(this).next().slideToggle();$(this).toggleClass('active')">
                Digitalizovano nasledje
            </a>
            <ul class="pl-0" <?php echo ($menu == 'digitalizovano_nasledje' OR $menu == 'digitalizovano_nasledje_postovi') ? '' : 'style="display: none"'; ?>>
                <li class="my-2"><a href="admin/digitalizovano_nasledje" class="side-link <?php echo $menu == 'digitalizovano_nasledje' ? 'active' : ''; ?>">Kategorije</a></li>
                <li class="my-2"><a href="admin/digitalizovano_nasledje_postovi" class="side-link <?php echo $menu == 'digitalizovano_nasledje_postovi' ? 'active' : ''; ?>">Postovi</a></li>
            </ul>
        </li>
        <li class="separator"></li>
        <li><a href="admin/<?php echo $menu == 'en' ? "en/" : ''; ?>settings" class="side-link <?php echo $menu == 'settings' ? 'active' : ''; ?>" title="Podešavanja">Podešavanja</a></li>
        <?php // } ?>
        <li class="mt-100 mt-mob-5 mb-mob-0"><a href="admin/login/logout" class="side-link midWhite" title="LOGOUT">LOGOUT</a></li>
    </ul>
    <a href="javascript:;" class="menu-button mobile-inline" title="Nasleđe menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="16" viewBox="0 0 22 16" class="menu-icon">
            <g id="hamburger" transform="translate(-273 -42)">
                <rect width="22" height="2" rx="1" transform="translate(273 49)" fill="#000"/>
                <rect width="17" height="2" rx="1" transform="translate(273 56)" fill="#000"/>
                <rect width="17" height="2" rx="1" transform="translate(273 42)" fill="#000"/>
            </g>
        </svg>
    </a>
</aside>
