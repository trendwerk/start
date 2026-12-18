<?php
$isOpen = $item->isCurrent || $item->isParent;

// Define group classes based on level
// We write them fully here, to make sure they end up in the CSS output
if ($level == 1) {
  $group = 'group/level1';
  $groupOpen = 'lg:group-hover/level1:flex lg:group-focus-within/level1:flex';
} elseif ($level == 2) {
  $group = 'group/level2';
  $groupOpen = 'lg:group-hover/level2:flex lg:group-focus-within/level2:flex';
} else {
  $group = 'group/level3';
  $groupOpen = 'lg:group-hover/level3:flex lg:group-focus-within/level3:flex';
}
?>

<div
  class="
    menu-item <?= $group; ?> relative
    <?= !isset($isChild) ? 'max-lg:border-t max-lg:last:border-b border-white/25 font-semibold' : 'font-normal'; ?>
    <?= $isOpen ? 'menu-item-open' : ''; ?>
  "
  data-name="menu-item"
>
  <div class="flex">
    <a
      <?= $item->isCurrent ? 'aria-current="page"' : ''; ?>
      class="
        flex gap-1 items-center max-lg:w-full no-underline text-white/75 hover:text-white/100
        <?= !isset($isChild) ?
          'p-3 lg:px-4 lg:py-3 lg:text-gray-800 lg:hover:text-primary-600' :
          'p-1 lg:px-4 lg:w-full';
        ?>
      "
      href="<?= $item->url; ?>"
      target="<?= $item->target; ?>"
    >
      <?= $item->title; ?>

      <?php if ($item->children) { ?>
        <?= component('svg/chevron-down', [
          'class' => implode(' ', [
            'hidden lg:block w-5 h-5',
            $level > 1 ? '-rotate-90' : '',
          ]),
        ]); ?>
      <?php } ?>
    </a>

    <?php if ($item->children) { ?>
      <button
        aria-expanded="<?= $isOpen ? 'true' : 'false'; ?>"
        aria-label="<?= esc_attr(sprintf(__('Submenu of %s', 'theme'), $item->title)); ?>"
        class="
          menu-item-toggle flex h-12 w-12 -rotate-90 cursor-pointer items-center justify-center text-white/50 transition-all hover:text-white/100 lg:hidden
        "
        type="button"
      >
        <?= component('svg/chevron-down', ['class' => 'w-5 h-5']); ?>
      </button>
    <?php } ?>
  </div>

  <?php if ($item->children) { ?>
    <div class="
      menu-item-children hidden flex-col
      max-lg:mb-5 max-lg:ml-5
      lg:absolute lg:left-0 lg:w-60 lg:rounded lg:bg-primary-900 lg:py-3
      lg:group-last:right-0 lg:group-last:left-auto
      <?= $groupOpen; ?>
      <?= $level > 1 ? 'lg:left-full lg:top-0' : 'lg:left-0'; ?>
    ">
      <?php foreach ($item->children as $item) { ?>
        <?= component('menu-item', [
          'item' => $item,
          'isChild' => true,
          'level' => $level + 1,
        ]); ?>
      <?php } ?>
    </div>
  <?php } ?>
</div>
