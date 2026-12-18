<?php

namespace Theme;

use Theme\Traits\HasFields;
use VarnishPurger;

class GeneralContent
{
  use HasFields;

  public static string $name = 'general-content';

  public static function init(): void
  {
    // Add the general content options page
    add_action('acf/init', [static::class, 'addOptionsPage']);

    // Register general content fields
    add_action('acf/init', [static::class, 'registerFields']);

    // Purge Varnish cache when general content is saved
    add_action('acf/save_post', [static::class, 'purgeOnSave']);
  }

  /**
   * Get the translated title. Not a property, because translations are not available yet when the theme loads.
   */
  public static function title(): string
  {
    return __('General content', 'theme');
  }

  /**
   * Add the general content options page.
   */
  public static function addOptionsPage()
  {
    acf_add_options_page([
      'menu_slug' => static::$name,
      'menu_title' => __('General', 'theme'),
      'page_title' => static::title(),
      'icon_url' => 'core-admin/layout',
    ]);
  }

  /**
   * Register general content fields.
   */
  public static function registerFields()
  {
    $key = static::$name;

    acf_add_local_field_group([
      'key' => static::$name,
      'title' => static::title(),
      'fields' => array_merge(static::ctaFields($key, true)),
      'instruction_placement' => 'field',
      'location' => [
        [
          [
            'param' => 'options_page',
            'operator' => '==',
            'value' => static::$name,
          ],
        ],
      ],
    ]);
  }

  /**
   * Purge Varnish cache when general content is saved.
   *
   * @param int|string $postId
   */
  public static function purgeOnSave($postId)
  {
    if ($postId === 'options' && class_exists(VarnishPurger::class)) {
      VarnishPurger::purge_url(home_url('/?vhp-regex'));
    }
  }
}
