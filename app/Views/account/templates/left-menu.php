<?php
$uri = service('uri');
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
.admin-menu .side-links .side-link {
	color: #000;
}
.admin-menu .side-links .side-link:hover {
	color: rgba(0, 0, 0, 0.5) !important;
}
.admin-menu .side-link.active {
    font-weight: 600;
    color: rgba(0, 0, 0, 0.5) !important;
}
.side-link.has-arrow::before {
	border-top: 5px solid #484848;
}
.separator {
	border-bottom: 1px solid rgba(0, 0, 0, 0.22);
}
.admin-menu .admin-logo {
	border-bottom: 1px solid rgba(0, 0, 0, 0.22);
	margin-bottom: 40px;
}
.overlay {
	background: none;
}
@media (max-width: 767px){
    .row.big-gap .col-12 {
        padding-left: 0;
        padding-right: 0;
    }
    .main-content .container.p-5 {
        padding: 15px !important;
        margin-top: 90px;
    }
    [class*="col-"] {
        width: 100%;
        max-width: 100%;
        flex: 0 0 100%;
    }
    .mob-sticky-bottom p {
        padding: 0 !important;
        margin: 0 !important;
    }
    p.textGreen.bottom-border.top-border.py-2.mt-2 {
        border: none !important;
    }
    .flex-mob-column {
        flex-direction: column;
    }
    .row {
        flex-direction: column;
    }
    .main-text h2 {
        margin-bottom: 20px;
    }
    .admin-menu {
        z-index: 111 !important;
        background: linear-gradient(to left, #F7D4FD 0%, #B0D2EA 100%) !important;
    }
    .mob-sticky-bottom {
        position: fixed;
        bottom: 0;
        width: 100%;
        left: 0;
        padding: 20px;
        background: #fff;
        border-top: 1px solid #f0f0f0;
    }
    .instructor-basic-info {
        align-items: flex-start;
        padding: 5px 20px;
        flex-direction: column !important;
        display: flex;
    }
    .admin-menu .admin-logo {
        margin-bottom: 40px;
    }
    .mob-sticky-bottom h3 {
        margin-top: 0 !important;
        margin-bottom: 10px !important;
    }
    .menu-button.mobile-inline {
        filter: invert();
        position: absolute;
        top: 34px;
        left: 15px;
    }
    .admin-menu .admin-logo {
        margin-bottom: 0px;
        border-bottom: none;
    }
    .admin-menu {
        width: calc(100% - 20px);
    }
    .btn {
        min-height: 40px;
        padding: 0 15px;
        font-size: 11px !important;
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
        box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.15);
    }
    .admin-menu .side-links.opened {
        opacity: 1;
        pointer-events: auto;
    }
    .admin-menu .side-links .side-link {
        color: #000;
    }
    body.menu-opened .admin-menu .side-links {
        top: 90px;
        pointer-events: all;
        opacity: 1;
    }
    .main-content {
        margin-left: 0;
        padding: 90px 20px 0;
    }
    .mt-mob-5 {
        margin-top: 50px !important;
    }
    .mb-mob-0 {
        margin-bottom: 0px !important;
    }
}
.disabled-menu .disabled-menu-item {
    opacity: 0.3;
    pointer-events: none;
}
</style>
<aside class="admin-menu flex flex-column" style="background: linear-gradient(to right, #F7D4FD 0%, #B0D2EA 100%)">
    <div class="admin-logo">
        <img src="uploads/settings/1748959745_890873585dc6beac7243.svg" alt="" class="img-fluid" style="width: 170px;margin: auto;" />
    </div>
    <ul class="side-links <?php echo $logged_user['status'] != 2 ? 'disabled-menu' : ''; ?>">
        <li><a href="account" class="side-link <?php echo $menu == 'dashboard' ? 'active' : ''; ?>" title="dashboard">Контролна табла</a></li>
        <li class="disabled-menu-item"><a href="account/konkursi" class="side-link <?php echo $menu == 'konkursi' ? 'active' : ''; ?>" title="konkursi">Отворени конкурси</a></li>
        <li class="disabled-menu-item">
            <a href="javascript:;" class="side-link has-arrow <?php echo ($menu == 'izvestaji_rokovi' OR $menu == 'konkursi_istorija') ? 'active' : ''; ?>" title="projects" onclick="$(this).next().slideToggle();$(this).toggleClass('active')">
                Моји пројекти
            </a>
            <ul class="pl-0" <?php echo ($menu == 'izvestaji_rokovi' OR $menu == 'konkursi_istorija') ? '' : 'style="display: none"'; ?>>
                <li class="my-2"><a href="account/konkursi_istorija" class="side-link <?php echo $menu == 'konkursi_istorija' ? 'active' : ''; ?>">Историја пројеката</a></li>
                <li class="my-2"><a href="account/izvestaji_rokovi" class="side-link <?php echo $menu == 'izvestaji_rokovi' ? 'active' : ''; ?>">Рокови и статус извештаја</a></li>
            </ul>
        </li>
        <li class="disabled-menu-item">
            <a href="javascript:;" class="side-link has-arrow <?php echo $menu == 'izvestaji' ? 'active' : ''; ?>" title="initiatives" onclick="$(this).next().slideToggle();$(this).toggleClass('active')">
                Извештаји
            </a>
            <ul class="pl-0" <?php echo ($menu == 'izvestaji') ? '' : 'style="display: none"'; ?>>
                <li class="my-2"><a href="account/izvestaji" class="side-link <?php echo $menu == 'izvestaji' ? 'active' : ''; ?>">Поднешени извештаји</a></li>
            </ul>
        </li>
        <li class="disabled-menu-item">
            <a href="javascript:;" class="side-link has-arrow <?php echo $menu == 'inicijative' ? 'active' : ''; ?>" title="initiatives" onclick="$(this).next().slideToggle();$(this).toggleClass('active')">
                Иницијативе/петиције
            </a>
            <ul class="pl-0" style="display: none">
                <li class="my-2"><a href="account/inicijative" class="side-link <?php echo $menu == 'inicijative' ? 'active' : ''; ?>">Иницијативе/петиције</a></li>
                <li class="my-2"><a href="account/inicijative_podrska" class="side-link <?php echo $menu == 'inicijative_podrska' ? 'active' : ''; ?>">Преглед подршке</a></li>
                <li class="my-2"><a href="account/export" class="side-link <?php echo $menu == 'export' ? 'active' : ''; ?>">Извоз потписа/података</a></li>
            </ul>
        </li>
        <li class="disabled-menu-item">
            <a href="javascript:;" class="side-link has-arrow <?php echo $menu == 'resources' ? 'active' : ''; ?>" title="resources" onclick="$(this).next().slideToggle();$(this).toggleClass('active')">
                Ресурси
            </a>
            <ul class="pl-0" style="display: none">
                <li class="my-2"><a href="account/resources" class="side-link <?php echo $menu == 'resources' ? 'active' : ''; ?>">Преузимање докумената</a></li>
            </ul>
        </li>

        <li class="separator"></li>

        <li><a href="account/profile" class="side-link <?php echo $menu == 'profile' ? 'active' : ''; ?>" title="Moj profil">Мој налог</a></li>

        <li class="mt-100 mt-mob-5 mb-mob-0"><a href="login/logout" class="side-link black" title="LOGOUT">Излогуј се</a></li>
    </ul>
    <!-- <ul class="side-links mt-auto">
        <li class="flex aic mb-0">
            <a href="admin/pages" class="side-link <?php echo $menu != 'en' ? "white" : 'midWhite'; ?>" title="SRB">SRB</a>
            <span class="flex-inline midWhite mx-1">|</span>
            <a href="admin/en/pages" class="side-link <?php echo $menu == 'en' ? "white" : 'midWhite'; ?>" title="ENG">ENG</a>
        </li>
    </ul> -->
    <a href="javascript:;" class="menu-button mobile-inline" title="Nasleđe menu" onclick="open_menu();event.stopPropagation();">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="16" viewBox="0 0 22 16" class="menu-icon">
            <g id="hamburger" transform="translate(-273 -42)">
                <rect width="22" height="2" rx="1" transform="translate(273 49)" fill="#000"/>
                <rect width="17" height="2" rx="1" transform="translate(273 56)" fill="#000"/>
                <rect width="17" height="2" rx="1" transform="translate(273 42)" fill="#000"/>
            </g>
        </svg>
    </a>
</aside>
