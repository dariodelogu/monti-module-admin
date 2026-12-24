<?php
	$sjs_script_tag = new \App\System\Document\Tag("script");
	$sjs_script_tag->attributes = [
		"src" => "/admin/src/js/sjs" . (env_var("TESTING", false) ? "" : ".min") . ".js"
	];

	$this->parent(module_view("Admin::side_navigation", [
		"asset_tags" => [
			"sjs" => $sjs_script_tag
		]
	]));
	$user = \Auth::user();

	$light_theme_logo = \App\Modules\Admin\Admin::getLogoPath("light");
	$dark_theme_logo = \App\Modules\Admin\Admin::getLogoPath("dark");
	$is_dashboard = url("admin.dashboard") === \App\System\Http\ServerRequest::get()->getUri()->getPath();
?>
<?php $this->start_style() ?>
	<link href="/admin/src/css/admin.css" rel="stylesheet" type= "text/css" media="screen"></link>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
	<style>
		#document-loading-content {
			position: fixed;
			top: 0px;
			left: 0px;
			background-color: var(--bs-body-bg);
			width: 100%;
			height: 100%;
			z-index: 9999;
		}

		#document-spinner-wrapper {
			position: fixed;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
		}
		
		.sk-folding-cube {
		  margin: 20px auto;
		  width: 40px;
		  height: 40px;
		  position: relative;
		  -webkit-transform: rotateZ(45deg);
		          transform: rotateZ(45deg);
		}

		.sk-folding-cube .sk-cube {
		  float: left;
		  width: 50%;
		  height: 50%;
		  position: relative;
		  -webkit-transform: scale(1.1);
		      -ms-transform: scale(1.1);
		          transform: scale(1.1); 
		}
		.sk-folding-cube .sk-cube:before {
		  content: '';
		  position: absolute;
		  top: 0;
		  left: 0;
		  width: 100%;
		  height: 100%;
		  background-color: #6c757d;
		  -webkit-animation: sk-foldCubeAngle 2.4s infinite linear both;
		          animation: sk-foldCubeAngle 2.4s infinite linear both;
		  -webkit-transform-origin: 100% 100%;
		      -ms-transform-origin: 100% 100%;
		          transform-origin: 100% 100%;
		}
		.sk-folding-cube .sk-cube2 {
		  -webkit-transform: scale(1.1) rotateZ(90deg);
		          transform: scale(1.1) rotateZ(90deg);
		}
		.sk-folding-cube .sk-cube3 {
		  -webkit-transform: scale(1.1) rotateZ(180deg);
		          transform: scale(1.1) rotateZ(180deg);
		}
		.sk-folding-cube .sk-cube4 {
		  -webkit-transform: scale(1.1) rotateZ(270deg);
		          transform: scale(1.1) rotateZ(270deg);
		}
		.sk-folding-cube .sk-cube2:before {
		  -webkit-animation-delay: 0.3s;
		          animation-delay: 0.3s;
		}
		.sk-folding-cube .sk-cube3:before {
		  -webkit-animation-delay: 0.6s;
		          animation-delay: 0.6s; 
		}
		.sk-folding-cube .sk-cube4:before {
		  -webkit-animation-delay: 0.9s;
		          animation-delay: 0.9s;
		}
		@-webkit-keyframes sk-foldCubeAngle {
		  0%, 10% {
		    -webkit-transform: perspective(140px) rotateX(-180deg);
		            transform: perspective(140px) rotateX(-180deg);
		    opacity: 0; 
		  } 25%, 75% {
		    -webkit-transform: perspective(140px) rotateX(0deg);
		            transform: perspective(140px) rotateX(0deg);
		    opacity: 1; 
		  } 90%, 100% {
		    -webkit-transform: perspective(140px) rotateY(180deg);
		            transform: perspective(140px) rotateY(180deg);
		    opacity: 0; 
		  } 
		}

		@keyframes sk-foldCubeAngle {
		  0%, 10% {
		    -webkit-transform: perspective(140px) rotateX(-180deg);
		            transform: perspective(140px) rotateX(-180deg);
		    opacity: 0; 
		  } 25%, 75% {
		    -webkit-transform: perspective(140px) rotateX(0deg);
		            transform: perspective(140px) rotateX(0deg);
		    opacity: 1; 
		  } 90%, 100% {
		    -webkit-transform: perspective(140px) rotateY(180deg);
		            transform: perspective(140px) rotateY(180deg);
		    opacity: 0; 
		  }
		}

		.swal-notify-custom {
			font-size: 0.6em;
			display: flex!important;
			padding-bottom: 0px;
			min-height: 52px;
			width: auto!important;
		}

		.swal-notify-custom h2 {
			font-weight: 300!important;
			padding-left: 0px!important;
		}

		.swal-notify-custom .swal2-icon {
			transform: scale(0.5)!important;
			margin: 0px;
		}
	</style>
<?php $this->stop_style() ?>

<?php $this->start_section("side_navigation_header") ?>
	<?= module_view("Admin::header") ?>
<?php $this->stop_section() ?>

<?php $this->start_section("side_navigation_aside") ?>
	<div class="text-center p-3">
		<a href="<?=url("admin.dashboard")?>" class="text-decoration-none">
			<?php if($light_theme_logo): ?>
				<img src="<?=$light_theme_logo?>" alt="<?=config("app.name")?>" class="img-fluid admin-logo-light"/>
				<img src="<?=$dark_theme_logo?>" alt="<?=config("app.name")?>" class="img-fluid admin-logo-dark"/>
			<?php else: ?>
				<span class="fs-6 fw-semibold text-body"><?=config("app.name")?></span>
			<?php endif; ?>
		</a>
	</div>
	<nav class="px-2 pb-5 menu-section flex-fill" aria-label="<?=__("Menu")?>">
		<a href="<?=url("admin.dashboard")?>" class="btn btn-link text-start<?=$is_dashboard ? " active" : ""?>"><span class="me-2"><i class="bi bi-grid"></i></span><?=__("Dashboard")?></a>
		<?php foreach(\App\Modules\Admin\MenuComposer\MenuComposer::get_items() as $item) {
			if($item->canRender()) {
				echo $item->render();
			}
		} ?>
	</nav>
<?php $this->stop_section() ?>

<?php $this->start_section("side_navigation_aside_footer") ?>
	<div id="aside-footer" class="text-center px-3 pb-2">
		<small>&copy;<?=date("Y")?> <?=config("app.name")?></small>
	</div>
<?php $this->stop_section() ?>

<?php $this->start_section("side_navigation_content") ?>
	<div id="document-loading-content">
		<div id="document-spinner-wrapper">
			<div class="sk-folding-cube">
				<div class="sk-cube1 sk-cube"></div>
				<div class="sk-cube2 sk-cube"></div>
				<div class="sk-cube4 sk-cube"></div>
				<div class="sk-cube3 sk-cube"></div>
			</div>
		</div>
	</div>
	<?php if(\Document::get()->title !== ""): ?>
		<div class="admin-page-header">
			<h1><?=htmlspecialchars(\Document::get()->title)?></h1>
		</div>
	<?php endif; ?>
	<div><?php $this->section("admin_content") ?></div>
<?php $this->stop_section() ?>

<?php $this->start_script() ?>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		//PHP parses multipart bodies only for POST: the Monti router reads the real method from _method
		sjs.onAjaxAppendData = function(data, options) {
			var httpMethod = options.type.toUpperCase().trim();
			var methodsSentAsPost = [
				"PUT",
				"PATCH",
				"DELETE"
			];
			if(data instanceof FormData && methodsSentAsPost.includes(httpMethod)) {
				if(!data.has("_method")) {
					data.append("_method", httpMethod);
				}
				options.type = "POST";
			}
		};

		var notify = {
			commonOptions: {
				position: "top-end",
				showConfirmButton: false,
				timer: 5000,
				timerProgressBar: true,
				customClass: {
					popup: "swal-notify-custom"
				},
				backdrop: false
			},
			getOptions: function(callOptions, notifyOptions) {
				var options = Object.assign({}, notify.commonOptions, callOptions);
				options = Object.assign(options, notifyOptions);
				return options;
			},
			success: function(options) {
				options = options || {};
				return Swal.fire(notify.getOptions(options, {
					title: options.title || "<?=__("Operation succeded")?>",
					icon: "success",
				}));
			},
			error: function(options) {
				options = options || {};
				return Swal.fire(notify.getOptions(options, {
					title: options.title || "<?=__("Something went wrong")?>",
					icon: "error",
				}));
			}
		}

		var modal = {
			confirm: function(options) {
				options = options || {};
				var m = Swal.fire({
					titleText: options.title || "",
					html: options.text || "<?=__("Are you sure?")?>",
					showCloseButton: true,
					showCancelButton: true,
					focusConfirm: false,
					confirmButtonText: options.confirmText || "<?=__("Confirm")?>",
					cancelButtonText: options.cancelText || "<?=__("Cancel")?>",

					customClass: {
						confirmButton: "btn text-primary me-2",
						cancelButton: "btn btn-danger ms-2"
					},
					buttonsStyling: false
				});

				if(typeof options.confirm === "function") {
					m.then(function(result) {
						if(result.isConfirmed) {
							return options.confirm(result);
						}
					});
				}

				if(typeof options.cancel === "function") {
					m.then(function(result) {
						if((result.dismiss || "").length > 0) {
							return options.cancel(result);
						}
					});
				}
				return m;
			}
		}
		sjs.documentReady(function() {
			//the dropdown button shows the icon of the chosen theme
			var markThemeIcon = function() {
				//without the theme in the html view of the project the page must load anyway
				if(!window.ThemeManager) {
					return;
				}
				var chosenButton = document.querySelector("[data-theme-choice='" + ThemeManager.getChoice() + "']");
				if(chosenButton) {
					document.getElementById("admin-theme-icon").setAttribute("class", chosenButton.getAttribute("data-theme-icon"));
				}
			};
			document.addEventListener("themechange", markThemeIcon);
			markThemeIcon();

			//the markdown editor has its own dark stylesheet, enabled by a class on its container
			var markEditorsTheme = function() {
				var isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
				document.querySelectorAll(".toastui-editor-defaultUI").forEach(function(editor) {
					editor.parentElement.classList.toggle("toastui-editor-dark", isDark);
				});
			};
			if(document.querySelector(".toastui-editor-defaultUI")) {
				var editorStylesheet = document.createElement("link");
				editorStylesheet.rel = "stylesheet";
				editorStylesheet.href = "https://uicdn.toast.com/editor/latest/theme/toastui-editor-dark.css";
				document.head.appendChild(editorStylesheet);
				markEditorsTheme();
				document.addEventListener("themechange", markEditorsTheme);
			}
			setTimeout(function() {
				document.getElementById("document-loading-content").remove();
			}, 250);
		});
	</script>
<?php $this->stop_script() ?>