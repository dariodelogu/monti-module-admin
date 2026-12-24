<?php
	namespace App\Modules\Admin\MenuComposer;

	/**
	 * An entry of the admin side menu, described by the array given to MenuComposer::push():
	 * "title", "link", "icon" (CSS classes), "submenu" (the subitems, with the same keys),
	 * "can" (all the conditions must be granted) and "canAny" (at least one).
	 * A permission is a string checked for the logged user with the Authorizer, a boolean is a condition already evaluated.
	 */
	class Item {
		/**
		 * @var array  The item definition
		 */
		public $data = [];

		/**
		 * Whether all the "can" values are granted. An empty list is never granted.
		 *
		 * @throws     \Exception  If a value is neither a string nor a boolean
		 *
		 * @return     bool
		 */
		private function validateCan() {
			if(!is_array($this->data["can"])) {
				$this->data["can"] = [$this->data["can"]];
			}
			if(empty($this->data["can"])) {
				return false;
			}
			foreach($this->data["can"] as $item) {
				if(!is_string($item) && !is_bool($item)) {
					throw new \Exception('"can" parameter values must be string or boolean');
				}
				if((is_bool($item) && !$item) || (is_string($item) && !\App\System\Authorization\Authorizer::allows($item, \Auth::user()))) {
					return false;
				}
			}
			return true;
		}

		/**
		 * Whether at least one of the "canAny" values is granted.
		 *
		 * @throws     \Exception  If "canAny" is not an array or a value is neither a string nor a boolean
		 *
		 * @return     bool
		 */
		private function validateCanAny() {
			if(!is_array($this->data["canAny"])) {
				throw new \Exception('"canAny" parameter must be an array');
			}
			$bool = [];
			$string = [];
			foreach($this->data["canAny"] as $item) {
				if(!is_string($item) && !is_bool($item)) {
					throw new \Exception('"canAny" parameter values must be string or boolean');
				}
				if(is_bool($item)) {
					$bool[] = $item;
				}
				else if(is_string($item)) {
					$string[] = $item;
				}
			}
			return in_array(true, $bool, true) || \App\System\Authorization\Authorizer::allowsAny($string, \Auth::user());
		}

		/**
		 * Whether the link is the current page or a page below it.
		 *
		 * @return     bool
		 */
		public function isCurrentPage(): bool {
			$link = $this->data["link"] ?? null;
			if(!is_string($link) || $link === "") {
				return false;
			}
			$link_path = rtrim(\App\System\Translation\Language::getPathWithoutLanguage((string)parse_url($link, PHP_URL_PATH)), "/");
			if($link_path === "") {
				return false;
			}
			$current_path = rtrim(\App\System\Translation\Language::getPathWithoutLanguage(\App\System\Http\ServerRequest::get()->getUri()->getPath()), "/");
			return $current_path === $link_path || str_starts_with($current_path, $link_path . "/");
		}

		/**
		 * Whether the "can" or "canAny" condition is satisfied. An item without conditions satisfies it.
		 *
		 * @return     bool
		 */
		private function satisfiesConditions() {
			if(isset($this->data["can"])) {
				return $this->validateCan();
			}
			else if(isset($this->data["canAny"])) {
				return $this->validateCanAny();
			}
			return true;
		}

		/**
		 * Creates the subitems from the "submenu" definitions.
		 *
		 * @return     Subitem[]
		 */
		private function createSubitems(): array {
			$subitems = [];
			foreach($this->data["submenu"] ?? [] as $definition) {
				$subitem = new Subitem();
				$subitem->data = $definition;
				$subitems[] = $subitem;
			}
			return $subitems;
		}

		/**
		 * Whether the item must be shown: its condition is satisfied and, for a group, at least one subitem is shown.
		 *
		 * @return     bool
		 */
		public function canRender() {
			if(!$this->satisfiesConditions()) {
				return false;
			}
			if(empty($this->data["submenu"])) {
				return true;
			}
			return array_any($this->createSubitems(), fn($subitem) => $subitem->canRender());
		}

		/**
		 * Prints the item with the Admin::menu/item view.
		 *
		 * @return     string
		 */
		public function render() {
			if(!empty($this->data["icon"])) {
				$this->data["icon"] = '<i class="' . $this->data["icon"] . '"></i>';
			}
			$subitems = $this->createSubitems();
			$this->data["subitems"] = $subitems;
			$this->data["active"] = $this->isCurrentPage();
			//the group starts open when one of its pages is the current one
			$this->data["expanded"] = array_any($subitems, fn($subitem) => $subitem->canRender() && $subitem->isCurrentPage());
			return module_view("Admin::menu/item", $this->data)->render();
		}
	}