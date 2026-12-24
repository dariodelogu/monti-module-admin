<?php
	router()->group("admin", function($g) {
		$g->get('/', "Admin@dashboard")->name("admin.dashboard");
		
		$g->get("/src/{path:.*}", "Admin@src")->withoutLanguage();
	})
	->namespace("\App\Modules\Admin")
	->middleware(\App\Modules\Users\Middlewares\IsLogged::class)
	->middleware(\App\Modules\Admin\Middlewares\AdminMiddleware::class);