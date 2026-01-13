<?php include "library/conn.php";?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Xisaabiye</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Interface
    </div>
 
    <?php 
    // Get all menus
    $menues = mysqli_query($conn, "SELECT * FROM menues ");
    while ($menu = mysqli_fetch_array($menues)){
        $menuID = $menu['menuID']; 
    ?>
    
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" 
                data-toggle="collapse" 
                data-target="#menu_<?php echo $menuID; ?>"
                aria-expanded="true" 
                aria-controls="menu_<?php echo $menuID; ?>">

                <i class="<?php echo $menu['menuIcon']; ?>"></i>
                <span><?php echo $menu['menuName']; ?></span>
            </a>
            
            <div id="menu_<?php echo $menuID; ?>" 
                class="collapse" 
                aria-labelledby="headingTwo" 
                data-parent="#accordionSidebar">

                <div class="bg-white py-2 collapse-inner rounded">

                    <?php
                    // Get submenus for this menu
                    $sub = mysqli_query($conn, "SELECT * FROM submenues WHERE menuID = $menuID");
                    while ($submenu = mysqli_fetch_array($sub)) {
                    ?>
                        <a class="collapse-item" href="<?php echo $submenu['menuUrl']; ?>">
                            <i class="<?php echo $submenu['menuIcon']; ?>"></i>
                            <?php echo $submenu['subMenuName']; ?>
                        </a>
                    <?php } ?>

                </div>
            </div>
        </li>

    <?php } ?>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
