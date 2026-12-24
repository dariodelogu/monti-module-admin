<?php
	$language_items = [];
	$languages = \Project::get()->getLanguages();
	foreach($languages as $language) {
		if(mb_strtolower($language) != mb_strtolower(\Language::get())) {
			$language_items[] = [
				"text" => ucfirst($language),
				"link" => url("language.change", ["language" => $language]),
				"attributes" => [
					"class" => "rounded"
				]
			];
		}
	}

	$theme_choices = [
		"light" => [
			"label" => __("Light"),
			"icon" => "bi bi-sun"
		],
		"dark" => [
			"label" => __("Dark"),
			"icon" => "bi bi-moon"
		],
		"system" => [
			"label" => __("System"),
			"icon" => "bi bi-circle-half"
		]
	];
	$theme_items = [];
	foreach($theme_choices as $theme_key => $theme_choice) {
		$theme_items[] = [
			"text" => '<i class="' . $theme_choice["icon"] . ' me-2"></i>' . $theme_choice["label"],
			"attributes" => [
				"class" => "rounded",
				"role" => "button",
				"data-theme-choice" => $theme_key,
				"data-theme-icon" => $theme_choice["icon"]
			]
		];
	}

	$user_items = [
		[
			"text" => __("Homepage"),
			"link" => "/",
			"attributes" => [
				"class" => "rounded"
			]
		],
		[
			"text" => __("Logout"),
			"link" => url("users.logout"),
			"attributes" => [
				"class" => "rounded"
			]
		]
	];
?>
<ul class="navbar-nav ms-auto">
	<?php if(count($languages) > 1): ?>
		<li class="nav-item py-1 pe-2">
			<?= view("HTMLelements/dropdown", [
				"button_text" => ucfirst(\Language::get()),
				"button_class" => "border-0 rounded",
				"align_right" => true,
				"items" => $language_items
			]) ?>
		</li>
	<?php endif; ?>
	<li class="nav-item py-1 pe-2">
		<?= view("HTMLelements/dropdown", [
			"button_text" => '<i id="admin-theme-icon" class="bi bi-circle-half"></i><span class="visually-hidden">' . __("Theme") . '</span>',
			"button_class" => "border-0 rounded",
			"align_right" => true,
			"items" => $theme_items
		]) ?>
	</li>
	<li class="nav-item py-1 pe-2">
		<?= view("HTMLelements/dropdown", [
			"button_text" => '<i class="bi bi-person-circle me-2"></i>' . htmlspecialchars(\Auth::user()->username),
			"button_class" => "border-0 rounded",
			"align_right" => true,
			"items" => $user_items
		]) ?>
	</li>
</ul>