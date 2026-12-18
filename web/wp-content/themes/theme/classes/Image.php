<?php

namespace Theme;

use Exception;
use InvalidArgumentException;
use League\Glide\ServerFactory;
use League\Glide\Signatures\SignatureFactory;
use League\Glide\Signatures\SignatureInterface;

class Image
{
  private int $id;
  private string $url;
  private string $fit;
  private array $widths;

  public int $height;
  public int $width;
  public string $alt;
  public string $class;
  public string $loading;
  public string $size;
  public string $sizes;
  public string $src;
  public string $srcset;

  public static function init(): void
  {
    // Handle image resizing with Glide
    add_action('after_setup_theme', [static::class, 'handleResize']);
  }

  /**
   * Handle image resizing with Glide. Only accepts URLs signed by this class, so visitors can't fill the disk with other sizes.
   */
  public static function handleResize()
  {
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    $params = wp_unslash($_GET);

    // Bail if this is not an image request
    if ($uri !== '/img' || !isset($params['url'])) {
      return;
    }

    // Return the resized image, or the 404 page if the signature is invalid or the file is missing or not an image
    try {
      static::signature()->validateRequest($uri, $params);

      $server = ServerFactory::create([
        'source' => 'wp-content/uploads',
        'cache' => 'wp-content/uploads/glide-cache',
        'max_image_size' => 2400 * 2400,
      ]);
      $server->outputImage($params['url'], $params);
    } catch (Exception $exception) {
      status_header(404);
      include get_query_template('404');
    }

    die();
  }

  /**
   * Get the signature that protects the resize URLs.
   */
  private static function signature(): SignatureInterface
  {
    return SignatureFactory::create(wp_salt());
  }

  public function __construct(array $args)
  {
    // Throw error if src, width or height argument is not set
    if (
      !isset($args['src']) ||
      !isset($args['width']) ||
      !isset($args['height'])
    ) {
      throw new InvalidArgumentException('Missing required "src" argument.');
    }

    // Set URL and alt attributes if an image ID is passed to $args['src']
    if (
      is_int($args['src']) ||
      !filter_var($args['src'], FILTER_VALIDATE_URL)
    ) {
      $this->id = $args['src'];
      $this->url = wp_get_attachment_image_url($args['src'], 'full');

      $alt = get_post_meta($this->id, '_wp_attachment_image_alt', true);
      $this->alt = $args['alt'] ?? $alt;
    } else {
      $this->url = $args['src'];
      $this->alt = $args['alt'] ?? '';
    }

    // Set image properties
    $this->class = $args['class'] ?? '';
    $this->fit = $args['fit'] ?? 'crop';
    $this->height = $args['height'];
    $this->loading = $args['loading'] ?? 'lazy';
    $this->sizes = $args['sizes'] ?? 'auto';
    $this->width = $args['width'];
    $this->widths = $args['widths'] ?? [];

    // Set src and srcset properties after we've set the other properties
    $this->src = $this->src();
    $this->srcset = $this->srcset();
  }

  /**
   * Build the resized image src.
   */
  private function src(): string
  {
    return $this->resize([
      'h' => $this->height,
      'w' => $this->width,
    ]);
  }

  /**
   * Build the srcset of resized image widths, including retina sizes.
   */
  private function srcset(): string
  {
    // Add image width
    $widths = array_merge($this->widths, [$this->width]);

    // Add retina image sizes
    $widths = array_merge(
      $widths,
      array_map(function ($number) {
        return $number * 2;
      }, $widths)
    );

    // Remove duplicate widths and sort
    $widths = array_unique($widths);
    sort($widths);

    // Map widths to array with resized images and widths
    $images = array_map(function ($width) {
      $height = isset($this->height)
        ? intval(round(($width / $this->width) * $this->height))
        : null;

      $src = $this->resize([
        'h' => $height,
        'w' => $width,
      ]);

      return "{$src} {$width}w";
    }, $widths);

    return implode(', ', $images);
  }

  /**
   * Get the signed Glide URL of the resized image. Images outside our uploads, such as production images on a local site, keep their own URL.
   */
  private function resize(array $params): string
  {
    $url = set_url_scheme($this->url);
    $uploadsUrl = set_url_scheme(wp_upload_dir()['baseurl']);

    if (!str_starts_with($url, $uploadsUrl)) {
      return $this->url;
    }

    $params = static::signature()->addSignature('/img', [
      'url' => substr($url, strlen($uploadsUrl)),
      ...$params,
      'fit' => $this->fit,
      'fm' => 'webp',
      'q' => 75,
    ]);

    return home_url('/img?' . http_build_query($params));
  }
}
