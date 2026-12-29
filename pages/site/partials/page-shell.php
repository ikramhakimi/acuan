<?php
/**
 * Component: page shell
 * Purpose:   The standard public page: a header band, then an optional section menu, the content and an optional side
 *            panel, then more sections. The navbar and footer come from the site layout.
 * Structure: page_shell() prints the frame. page_shell_header() prints the header band alone.
 *            page_section_card() prints one titled card made of tiles for the content.
 * Data:      header: eyebrow (optional), title, text, actions (HTML), media (HTML: picture, video, carousel or form).
 *            menu: optional, label and links as id => ['label', 'icon']. Large screens only. For links to other pages, add
 *            href and current to each link. class can set another width.
 *            side: optional, label and content (HTML). Before the content on small screens, or after it with is_last.
 *            content and after are HTML. Escape dynamic values with e().
 * A page that uses it sets $page_has_band, so the layout puts the band against the navbar.
 */

// The header band on its own, for a page that lays out its own content.
function page_shell_header(array $header): void
{
  $header += ['eyebrow' => '', 'actions' => '', 'media' => ''];
  ?>
  <?php // Less padding on top: the navbar's own padding makes up the rest of the space. ?>
  <div class="page-top border-b border-border bg-background pt-group pb-section">
    <header class="page-hero mx-auto grid w-full max-w-page grid-cols-1 gap-section px-gutter lg:grid-cols-2">
      <div class="page-hero-content grid content-end justify-items-start gap-group">
        <div class="grid gap-item">
          <?php if ($header['eyebrow'] !== ''): ?>
            <p class="text-xs text-muted uppercase"><?= e($header['eyebrow']); ?></p>
          <?php endif; ?>
          <h1 class="text-5xl font-display font-semibold text-balance text-strong lg:text-6xl"><?= e($header['title']); ?></h1>
          <p class="max-w-medium text-base text-pretty"><?= e($header['text']); ?></p>
        </div>
        <?= $header['actions']; ?>
      </div>
      <?= $header['media']; ?>
    </header>
  </div>
  <?php
}

function page_shell(array $shell): void
{
  $menu = $shell['menu'] ?? [];
  $side = $shell['side'] ?? [];

  $menu_link_classes    = class_names(
    '[&>.icon]:size-4! gap-3! border-l-0! px-0! py-row-y-sm! pointer-coarse:py-row-y-md! hover:bg-transparent! hover:text-strong',
    '[&:target-current]:font-medium [&:target-current]:text-primary'
  );
  $menu_icon_classes    = '[&>.icon]:opacity-60 [&:target-current>.icon]:opacity-100';
  $menu_current_classes = 'bg-transparent! text-primary';

  $render_side = function () use ($side): void {
    ?>
    <aside class="page-side min-w-0 lg:order-last lg:w-80 lg:shrink-0" aria-label="<?= e($side['label']); ?>">
      <div class="page-side-panel grid gap-group rounded-container border border-border bg-muted p-container-lg lg:sticky lg:top-group">
        <?= $side['content']; ?>
      </div>
    </aside>
    <?php
  };

  $is_side_last = $side['is_last'] ?? false;
  ?>
  <div class="page-shell grid grid-cols-1 gap-page-y text-base">
    <?php page_shell_header($shell['header']); ?>

    <?php // The negative margin leaves the same space below the line as above it. ?>
    <div class="page-body mx-auto -mt-group grid w-full max-w-page grid-cols-1 gap-section px-gutter lg:flex lg:gap-item">
      <?php if ($menu !== []): ?>
        <?php // The browser marks the current section, as in the docs. ?>
        <nav class="<?= e(class_names('page-menu hidden shrink-0 [scroll-target-group:auto] lg:block', $menu['class'] ?? 'w-36')); ?>" aria-label="<?= e($menu['label']); ?>">
          <ul class="divide-y divide-dashed divide-border lg:sticky lg:top-group" role="list">
            <?php foreach ($menu['links'] as $id => $link): ?>
              <li>
                <?php component('link', [
                  'label'   => $link['label'],
                  'href'    => $link['href'] ?? '#' . $id,
                  'current' => $link['current'] ?? false,
                  'variant' => 'nav',
                  'icon'    => $link['icon'],
                  'class'   => class_names(
                    $menu_link_classes,
                    $link['current'] ?? false ? $menu_current_classes : $menu_icon_classes
                  ),
                ]); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endif; ?>

      <?php // The markup has the order of small screens, so focus follows what people see. ?>
      <?php if ($side !== [] && !$is_side_last): ?>
        <?php $render_side(); ?>
      <?php endif; ?>

      <div class="page-content grid min-w-0 grid-cols-1 content-start gap-inset lg:flex-1">
        <?= $shell['content']; ?>
      </div>

      <?php if ($side !== [] && $is_side_last): ?>
        <?php $render_side(); ?>
      <?php endif; ?>
    </div>

    <?= $shell['after'] ?? ''; ?>
  </div>
  <?php
}

// The negative margins leave 8px around the tiles, the same as the cards on the product page. $action is HTML beside the title.
function page_section_card(
  string $id,
  string $title,
  string $text,
  callable $render_tiles,
  string $tiles_class = '',
  string $action = ''
): void
{
  ob_start();
  ?>
  <div class="<?= e(class_names('page-tiles -mx-container -mb-container grid grid-cols-1 gap-related', $tiles_class)); ?>">
    <?php $render_tiles(); ?>
  </div>
  <?php
  $content = ob_get_clean();
  ?>
  <section class="page-section scroll-mt-group" id="<?= e($id); ?>" aria-label="<?= e($title); ?>">
    <?php component('card', [
      'title'         => $title,
      'heading_level' => 2,
      'description'   => $text,
      'header_action' => $action,
      'padding'       => 'lg',
      'content'       => $content,
    ]); ?>
  </section>
  <?php
}
