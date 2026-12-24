<?php
	namespace App\Modules\Admin;
	
	class Admin extends \App\System\MVC\Controller {

		/**
		 * Returns the path of the logo set in config/admin.php, null to show the app name.
		 *
		 * @param string $theme The theme it is needed for, "light" or "dark".
		 */
		public static function getLogoPath(string $theme = "light"): ?string {
			$logo = config("admin.logo");
			return $logo instanceof \Closure ? $logo($theme) : $logo;
		}

		/**
		 * @return     array  List of arrays with "name" and "name_display"
		 */
		public function permissions(): array {
			return [
				[
					"name" => "admin.access",
					"name_display" => "Access the admin area"
				]
			];
		}

		public function setup(array $options = []) {
			$this->copyResources("Admin", [
				"only" => [
					"config"
				]
			]);
		}

		/**
		 * @return     mixed  Module view "Admin::dashboard"
		 */
		public function dashboard() {
			return module_view("Admin::dashboard");
		}

		/**
		 * Sends a file of the "src" folder and exits, 404 if missing.
		 * @param      string  $path  File path relative to the "src" folder
		 */
		public function src($path) {
			$root_path = realpath(__DIR__ . "/src");
			$real_path = realpath(__DIR__ . "/src/" . $path);
			//the second check stops the paths going out of the folder with ".."
			if($real_path !== false && str_starts_with($real_path, $root_path . DIRECTORY_SEPARATOR) && is_file($real_path)) {
				$extension = \App\System\File::getExtensionFromString($path);
				$mime = \App\System\File::getMIME($extension);
				header("Content-type: " . $mime);
				echo file_get_contents($real_path);
				exit();
			}
			abort(404);
		}
	}