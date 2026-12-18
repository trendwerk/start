<?php
if (!defined('ABSPATH')) {
  exit;
}

use Theme\PostTypes\Page;
use Theme\PostTypes\Post;

// The posts page, or null if the homepage shows the latest posts
$postsPage = (int) get_option('page_for_posts');
$p = $postsPage ? new Page($postsPage) : null;

// Title
if (is_search()) {
  $label = __('Search results for', 'theme');
  $query = get_search_query();
  $title = "{$label} &ldquo;{$query}&rdquo;";
} elseif (is_author()) {
  $label = __('Articles by', 'theme');
  $author = get_the_author_meta('display_name', get_queried_object_id());
  $title = "{$label} {$author}";
} elseif (is_category() || is_tag() || is_tax()) {
  $label = __('Articles about', 'theme');
  $term = single_term_title('', false);
  $title = "{$label} &ldquo;{$term}&rdquo;";
} elseif (is_date()) {
  $label = __('Articles from', 'theme');
  $format = is_year() ? 'Y' : (is_month() ? 'F Y' : '');
  $date = get_the_date($format);
  $title = "{$label} {$date}";
} else {
  $title = $p ? $p->title() : __('Latest articles', 'theme');
}

// Posts
global $wp_query;

$posts = array_map(function ($post) {
  return new Post($post->ID);
}, $wp_query->posts);
?>

<?= component('head'); ?>
<?= component('header'); ?>

<?= component('hero', [
  'title' => $title,
  'p' => $p,
]); ?>

<main class="section">
  <div class="wrapper">
    <h1><?= $title; ?></h1>
    <?= component('posts', ['posts' => $posts]); ?>
    <?= component('pagination'); ?>
  </div>
</main>

<?= component('cta', ['p' => $p]); ?>
<?= component('footer'); ?>
