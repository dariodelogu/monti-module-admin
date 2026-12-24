<?php if(empty($submenu)): ?>	
	<a href="<?=$link?>" title="<?=$title?>" class="btn btn-link text-start<?=!empty($active) ? ' active' : ''?>"<?=!empty($active) ? ' aria-current="page"' : ''?>><span class="me-2"><?=($icon ?? "")?></span><?=$title?></a>
<?php else: ?>
	<div>
		<div class="btn btn-link d-flex open-submenu<?=!empty($expanded) ? ' expanded' : ''?>">
			<div class="flex-fill"><span class="me-2"><?=($icon ?? "")?></span><?=$title?></div>
			<div class="submenu-arrow"><i class="bi bi-caret-down-fill"></i></div>
		</div>
		<div class="actions-submenu">
			<?php foreach($subitems as $item) {
				if($item->canRender()) {
					echo $item->render();
				}
			} ?>
		</div>
	</div>
<?php endif; ?>