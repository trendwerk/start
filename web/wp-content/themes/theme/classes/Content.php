<?php

namespace Theme;

class Content
{
  public static function init(): void
  {
    // Remove empty paragraphs from the content
    add_filter('the_content', [static::class, 'removeEmptyParagraphs']);

    // Use our own password form
    add_filter('the_password_form', [static::class, 'passwordForm'], 10, 3);
  }

  /**
   * Remove empty paragraphs from the content.
   *
   * @param string $content
   * @return string
   */
  public static function removeEmptyParagraphs($content)
  {
    $content = str_replace('<p></p>', '', $content);

    return $content;
  }

  /**
   * Render our own form for password protected posts.
   *
   * @param string $form
   * @param \WP_Post|null $post
   * @param string $invalidPassword
   * @return string
   */
  public static function passwordForm($form, $post, $invalidPassword)
  {
    return component('password-form', [
      'invalidPassword' => $invalidPassword,
      'post' => $post,
    ]);
  }
}
