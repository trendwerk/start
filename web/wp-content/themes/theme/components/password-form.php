<form
  action="<?= esc_url(site_url('wp-login.php?action=postpass', 'login_post')); ?>"
  data-name="password-form"
  method="post"
>
  <input name="redirect_to" type="hidden" value="<?= esc_url(get_permalink($post)); ?>">

  <p><?= __('This content is password-protected. To view it, please enter the password below.'); ?></p>

  <?php if ($invalidPassword) { ?>
    <p class="text-red-700" id="password-error" role="alert"><?= $invalidPassword; ?></p>
  <?php } ?>

  <div class="flex flex-wrap gap-3">
    <label class="self-center" for="password"><?= __('Password:'); ?></label>

    <input
      <?= $invalidPassword ? 'aria-describedby="password-error"' : ''; ?>
      id="password"
      name="post_password"
      required
      spellcheck="false"
      type="password"
    >

    <button class="button" type="submit"><?= _x('Enter', 'post password form'); ?></button>
  </div>
</form>
