<?php 
$decorpress_menu_style = get_theme_mod('arilewp_menu_style', 'sticky');   
$decorpress_menu_container_size = get_theme_mod('arilewp_menu_container_size', 'container-full');
?>
	<!-- Theme Menubar -->
	<nav class="navbar navbar-expand-lg not-sticky navbar-light navbar-header-wrap classic-header  <?php if($decorpress_menu_style == 'sticky'){echo 'header-sticky'; }?>">
		<div class="<?php echo esc_attr($decorpress_menu_container_size); ?>">
			<div class="site-nav-shell">
				<div class="site-nav-brand">
					<?php arilewp_header_logo(); ?>
				</div>
				<button class="navbar-toggler site-nav-toggle" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation','decorpress'); ?>">
					<span class="site-nav-toggle-box" aria-hidden="true">
						<span class="site-nav-toggle-line"></span>
						<span class="site-nav-toggle-line"></span>
						<span class="site-nav-toggle-line"></span>
					</span>
				</button>
				<?php 
					wp_nav_menu( array(
						 'theme_location'  => 'primary',
						 'container'       => 'div',
						 'container_class' => 'collapse navbar-collapse site-nav-menu',
						 'container_id' => 'navbarNavDropdown',
						 'menu_class'      => 'nav navbar-nav m-right-auto',
						 'fallback_cb'     => 'arilewp_bootstrap_navwalker::fallback',
						 'walker'          => new arilewp_bootstrap_navwalker()
					) );
				?>
			</div>
		</div>
	</nav>
	<!-- /Theme Menubar -->
