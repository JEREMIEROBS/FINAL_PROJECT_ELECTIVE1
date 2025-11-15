<div id="layoutSidenav_nav">
    <?php
    // Include RBAC configuration
    require_once __DIR__ . '/../../Config/RBAC.php';
    
    // Get available menu items for current user
    $menu_items = getAvailableMenuItems();
    
    // Group menu items by section
    $sections = [];
    foreach ($menu_items as $item) {
        $section = $item['section'];
        if (!isset($sections[$section])) {
            $sections[$section] = [];
        }
        $sections[$section][] = $item;
    }
    ?>
    
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <?php foreach ($sections as $section_name => $items): ?>
                    <div class="sb-sidenav-menu-heading"><?php echo htmlspecialchars($section_name); ?></div>
                    
                    <?php 
                    // Check if section has collapsible items (Maintenance)
                    if ($section_name === 'Maintenance' && count($items) > 1): 
                    ?>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMaintenance" aria-expanded="false" aria-controls="collapseMaintenance">
                            <div class="sb-nav-link-icon"><i class="fas fa-wrench"></i></div>
                            Maintenance
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-chevron-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseMaintenance" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <?php foreach ($items as $item): ?>
                                    <a class="nav-link" href="<?php echo htmlspecialchars($item['url']); ?>">
                                        <div class="sb-nav-link-icon"><i class="fas <?php echo htmlspecialchars($item['icon']); ?>"></i></div>
                                        <?php echo htmlspecialchars($item['label']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </nav>
                        </div>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <a class="nav-link" href="<?php echo htmlspecialchars($item['url']); ?>">
                                <div class="sb-nav-link-icon"><i class="fas <?php echo htmlspecialchars($item['icon']); ?>"></i></div>
                                <?php echo htmlspecialchars($item['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            <?php 
            require_once __DIR__ . '/../../Config/RBAC.php';
            echo htmlspecialchars(getRoleNameById(getCurrentUserRole())); 
            ?>
        </div>
    </nav>
</div>