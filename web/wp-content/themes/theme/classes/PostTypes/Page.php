<?php

namespace Theme\PostTypes;

use Theme\Traits\HasFields;
use Theme\Traits\IsPost;

class Page
{
  use IsPost;
  use HasFields;

  public static string $postType = 'page';

  public static function init(): void
  {
    // Register page fields
    add_action('acf/init', [static::class, 'registerFields']);
  }

  /**
   * Register page fields.
   */
  public static function registerFields()
  {
    $key = static::$postType;

    acf_add_local_field_group([
      'key' => "{$key}_settings",
      'title' => __('Page', 'theme') . ' ' . __('settings', 'theme'),
      'fields' => array_merge(
        static::headerFields($key),
        static::ctaFields($key),
      ),
      'instruction_placement' => 'field',
      'location' => [
        [
          [
            'param' => 'post_type',
            'operator' => '==',
            'value' => $key,
          ],
        ],
      ],
    ]);
  }
}
