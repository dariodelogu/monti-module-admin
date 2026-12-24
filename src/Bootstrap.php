<?php
	namespace App\Modules\Admin;

    class Bootstrap {

        public function init() {
			new Admin()->load_routes();
			\App\System\MVC\View\View::addModuleSourcePath(__DIR__ . "/views", "Admin");
			\App\System\Project::pushModule("Admin", Admin::class);
			\App\System\Events\Manager::getEvent("robots.onGenerate")->addListener(function(\App\Classes\Robots\Robots $robots) {
				$robots->disallow("/admin");
			});
        }
    }
