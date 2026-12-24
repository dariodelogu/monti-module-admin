<?php
	namespace App\Modules\Admin\MenuComposer;

	/**
	 * A page inside a group of the admin side menu, described by the keys of Item except "submenu".
	 */
	class Subitem  extends \App\Modules\Admin\MenuComposer\Item {

		/**
		 * Prints the subitem with the Admin::menu/subitem view.
		 *
		 * @return     string
		 */
		#[\Override]
		public function render() {
			if(!empty($this->data["icon"])) {
				$this->data["icon"] = '<i class="' . $this->data["icon"] . '"></i>';
			}
			$this->data["active"] = $this->isCurrentPage();
			return module_view("Admin::menu/subitem", $this->data)->render();
		}
	}