<?php

namespace Theme\Plugins;

class Acf
{
  public static function init(): void
  {
    // Use the latest version of ACF blocks by default
    add_filter('acf/blocks/default_block_version', [
      static::class,
      'defaultBlockVersion',
    ]);
  }

  /**
   * Use version 3 for ACF blocks, which shows the fields in a panel and the preview in the editor.
   */
  public static function defaultBlockVersion(int $version): int
  {
    return 3;
  }
}
