<?php
	namespace App\Modules\Admin\MenuComposer;

	/**
	 * Collects the entries of the admin side menu.
	 */
	class MenuComposer {
		/**
		 * @var array  The entries definitions, see Item
		 */
		public static $menu = [];

		/**
		 * Gets the entries definitions, ordered by key.
		 *
		 * @return     array
		 */
		public static function get_menu() {
			ksort(self::$menu);
			return self::$menu;
		}

		/**
		 * Gets the entries as Item objects.
		 *
		 * @return     Item[]
		 */
		public static function get_items() {
			return array_map(function($data) {
				$item = new Item();
				$item->data = $data;
				return $item;
			}, self::get_menu());
		}

		/**
		 * Adds an entry. Pushing again the same key replaces the entry, without a key it is appended.
		 *
		 * @param      array        $data  The entry definition, see Item
		 * @param      string|null  $key
		 */
		public static function push(array $data, ?string $key = null) {
			if(!empty($key)) {
				self::$menu[$key] = $data;
			}
			else {
				self::$menu[] = $data;
			}
		}
	}