<?php
	\Document::get()->title = __("Dashboard");
	$this->parent(module_view("Admin::template"));
?>

<?php $this->start_section("admin_content") ?>
<?php $this->stop_section() ?>