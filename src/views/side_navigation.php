<?php
	$this->parent(view("html"));

	$aside_attributes = $aside_attributes ?? [];
	$aside_attributes["class"] = "flex-fill position-relative " . ($aside_attributes["class"] ?? "");

	$content_attributes = $content_attributes ?? [];
	$content_attributes["class"] = "flex-fill " . ($content_attributes["class"] ?? "");

	$main_attributes = $main_attributes ?? [];
	$main_attributes["class"] = "p-3 " . ($main_attributes["class"] ?? "");
?>

<?php $this->start_style() ?>
	<style>
		:root {
			--aside-w: 250px;
		}

		#side-navigation-main-wrapper {
			min-height: 100vh;
		}

		#side-navigation-main-header {
			z-index: 888;
		}

		#side-navigation-main-header nav {
			min-height: 50px;
		}

		#side-navigation-aside .btn-link {
			transition: all 0.25s ease-in-out;
		}

		#side-navigation-aside-layer {
			position: fixed;
			top: 0px;
			left: 0px;
			width: 100%;
			height: 100%;
			display: none;
			z-index: -1;
		}

		#side-navigation-aside {
			z-index: 999;
			min-height: 100vh;
			max-width: var(--aside-w);
			width: var(--aside-w);
		}

		#side-navigation-aside-content {
			position: sticky;
			top: 0px;
			bottom: 0px;
			overflow-y: auto;
			max-height: 100vh;
		}

		#side-navigation-aside-content::-webkit-scrollbar {
			width: 4px;
		}

		#side-navigation-aside-content::-webkit-scrollbar-thumb {
			border-radius: 5px;
		}

		#side-navigation-close-aside {
			position: relative;
			left: 8px;
			top: 12px;
		}

		@media(min-width: 737px) {
			#side-navigation-main.navigation-expanded #side-navigation-main-wrapper {
				max-width: calc(100% - var(--aside-w));
			}

			#side-navigation-main #side-navigation-aside {
				display: none;
			}

			#side-navigation-main.navigation-expanded #side-navigation-aside {
				display: block !important;
			}
		}

		@media(max-width: 736px) {
			#side-navigation-main #side-navigation-main-wrapper {
				max-width: 100%;
			}

			#side-navigation-main #side-navigation-aside {
				position: fixed !important;
				top: 0px;
				left: 0px;
				display: none;
			}

			#side-navigation-main.navigation-expanded #side-navigation-aside {
				display: block !important;
			}

			#side-navigation-aside-layer {
				z-index: 999;
			}

			#side-navigation-main.navigation-expanded #side-navigation-aside-layer {
				display: block !important;
			}

			#side-navigation-aside {
				z-index: 999;
				min-height: 100vh;
				max-width: 80%;
				width: var(--aside-w);
			}
		}

		#side-navigation-aside .btn-link {
			text-decoration: none !important;
			cursor: pointer !important;
			border-radius: 5px;
			word-break: break-word;
			white-space: break-spaces;
			display: block;
			text-align: left;
		}

		#side-navigation-aside .actions-submenu .btn-link:not(:last-child) {
			margin-bottom: 5px;
		}

		#side-navigation-aside button.btn-link {
			padding: 6px 38px 6px 15px;
		}

		.open-submenu.expanded {
			background-color: rgba(255, 255, 255, 0.4);
			border-bottom-right-radius: 0px !important;
			border-bottom-left-radius: 0px !important;
		}

		.open-submenu.expanded + .actions-submenu {
			height: inherit;
			padding: 10px;
		}

		.open-submenu .submenu-arrow {
			transition: transform 0.15s linear;
		}

		.open-submenu.expanded .submenu-arrow > i {
			display: block;
			transform: rotate(180deg);
		}

		.actions-submenu a:hover {
			text-decoration: none !important;
			cursor: pointer !important;
			border-radius: 5px;
		}

		.actions-submenu {
			height: 0px;
			overflow: hidden;
			border-bottom-left-radius: 5px;
			border-bottom-right-radius: 5px;
			background-color: rgba(0, 0, 0, 0.02);
		}

		#side-navigation-aside .btn-link::after {
			display: none !important;
		}

		#side-navigation-aside .dropdown-menu a:active {
			color: inherit !important;
		}

		#side-navigation-aside .submenu-angle {
			position: absolute;
			top: 12px;
			right: 15px;
			transition: all 0.1s ease-in-out;
		}

		#side-navigation-aside-content::-webkit-scrollbar-thumb {
			background: #ccc;
		}

		#side-navigation-aside-content::-webkit-scrollbar-thumb:hover {
			background: #aaa;
		}

		#side-navigation-aside-content::-webkit-scrollbar-track {
			background-color: rgba(255, 255, 255, 0.4);
		}

		#side-navigation-aside-layer {
			background-color: rgba(0, 0, 0, 0.5);
		}
	</style>
<?php $this->stop_style(["id" => "side-navigation-css", "minify" => true]) ?>

<?php $this->start_style() ?>
	<?php foreach($asset_tags ?? [] as $asset_tag): ?>
		<?php if($asset_tag->get_tag_name() !== "script"): ?>
			<?= $asset_tag->render() ?>
		<?php endif ?>
	<?php endforeach ?>
<?php $this->stop_style() ?>

<?php $this->start_section("body") ?>
	<section id="side-navigation-main" class="container-fluid p-0">
		<a href="#side-navigation-content" class="visually-hidden-focusable"><?=__("Salta al contenuto principale")?></a>
		<div id="side-navigation-aside-layer" class="side-navigation-toggle-aside d-none"></div>
		<section class="d-flex">
			<aside id="side-navigation-aside" <?= generate_html_attributes($aside_attributes) ?>>
				<div id="side-navigation-aside-content">
					<div class="sections-wrapper d-flex flex-column">
						<?php $this->section("side_navigation_aside") ?>
					</div>
				</div>
				<?php $this->section("side_navigation_aside_footer") ?>
			</aside>
			<div id="side-navigation-main-wrapper" <?= generate_html_attributes($content_attributes) ?>>
				<header id="side-navigation-main-header" class="sticky-top">	
					<nav class="navbar navbar-expand-md">
						<a href="#" title="<?=__("Expand/Collapse navigation menu")?>" aria-label="<?=__("Expand/Collapse navigation menu")?>" id="side-navigation-toggle-aside" class="side-navigation-toggle-aside px-2 py-1 ms-2"><i class="bi bi-box-arrow-left"></i></a>
						<?php $this->section("side_navigation_header") ?>
					</nav>
				</header>
				<main id="side-navigation-content" <?= generate_html_attributes($main_attributes) ?>>
					<?php $this->section("side_navigation_content") ?>
				</main>
			</div>
		</section>
	</section>
<?php $this->stop_section() ?>

<?php $this->start_script() ?>
	<?php foreach($asset_tags ?? [] as $asset_tag): ?>
		<?php if($asset_tag->get_tag_name() === "script"): ?>
			<?= $asset_tag->render() ?>
		<?php endif ?>
	<?php endforeach ?>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var sideNavigation = document.getElementById("side-navigation-main");
			var toggleIcon = document.querySelector("#side-navigation-toggle-aside i");
			var largeScreenQuery = window.matchMedia("(min-width: 737px)");
			// the aside is remembered separately for large and small screens
			var isExpanded = {
				lg: true,
				sm: false
			};

			function getScreenSize() {
				return largeScreenQuery.matches ? "lg" : "sm";
			}

			function renderAside() {
				var screenSize = getScreenSize();
				var isOpen = isExpanded[screenSize];
				sideNavigation.classList.toggle("navigation-expanded", isOpen);
				toggleIcon.className = isOpen && screenSize == "lg" ? "bi bi-box-arrow-left" : "bi bi-box-arrow-right";
			}

			largeScreenQuery.addEventListener("change", function() {
				// back on a large screen, the small one starts closed again
				if(largeScreenQuery.matches) {
					isExpanded.sm = false;
				}
				renderAside();
			});

			document.querySelectorAll(".side-navigation-toggle-aside").forEach(function(toggleButton) {
				toggleButton.addEventListener("click", function(e) {
					e.preventDefault();
					var screenSize = getScreenSize();
					isExpanded[screenSize] = !isExpanded[screenSize];
					renderAside();
				});
			});

			document.querySelectorAll(".open-submenu").forEach(function(submenuButton) {
				submenuButton.addEventListener("click", function(e) {
					e.preventDefault();
					submenuButton.classList.toggle("expanded");
				});
			});

			renderAside();
		});
	</script>
<?php $this->stop_script() ?>