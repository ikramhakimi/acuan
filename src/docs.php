<?php

/**
 * Component groups in menu order: group title => [component name => icon].
 * A component that is missing here still appears, under "Other".
 */
function component_groups(): array
{
  return [
    'Actions'      => [
      'button'       => 'square-mouse-pointer',
      'button-group' => 'square-split-horizontal',
      'button-social' => 'share-2',
      'link'         => 'link',
      'menu'         => 'square-menu',
      'nav-menu'     => 'menu',
      'finder'       => 'search',
      'breadcrumb'   => 'chevron-right',
      'pagination'   => 'ellipsis',
    ],
    'Forms'        => [
      'form'           => 'clipboard-list',
      'fieldset'       => 'group',
      'field-group'    => 'rows-3',
      'field'          => 'brackets',
      'input'          => 'text-cursor',
      'input-group'    => 'text-cursor-input',
      'input-number'   => 'hash',
      'input-password' => 'eye-off',
      'password-strength' => 'shield-check',
      'input-phone'       => 'phone',
      'file-upload'    => 'upload',
      'input-otp'      => 'rectangle-ellipsis',
      'calendar'       => 'calendar',
      'textarea'       => 'text-align-start',
      'select'         => 'chevrons-up-down',
      'combobox'       => 'search',
      'checkbox'       => 'square-check',
      'radio'          => 'circle-dot',
      'switch'         => 'toggle-right',
      'rating'         => 'star',
      'slider'         => 'sliders-horizontal',
      'quiz'           => 'list-checks',
      'stepper'        => 'git-commit-horizontal',
    ],
    'Layout'       => [
      'card'      => 'panel-top',
      'frame'     => 'frame',
      'tabs'      => 'folder',
      'accordion' => 'list-collapse',
      'collapse'  => 'unfold-vertical',
      'carousel'  => 'gallery-horizontal',
      'separator' => 'separator-horizontal',
      'sidebar'   => 'panel-left',
    ],
    'Media'        => [
      'image'      => 'image',
      'video'      => 'square-play',
      'gallery'    => 'images',
      'lightbox'   => 'maximize',
      'comparison' => 'columns-2',
      'glow'       => 'eclipse',
      'texture'    => 'grip',
    ],
    'Data display' => [
      'card-product' => 'shopping-bag',
      'item-product' => 'shopping-cart',
      'price'        => 'tag',
      'chart'        => 'chart-column',
      'stat'         => 'trending-up',
      'table'        => 'table',
      'data-list'    => 'list',
      'badge'        => 'tag',
      'status'       => 'circle-check',
      'avatar'       => 'circle-user',
      'avatar-group' => 'users',
      'message'      => 'message-square',
      'icon'         => 'shapes',
      'icon-payment' => 'credit-card',
      'icon-brand'   => 'layers',
      'code-block'   => 'code',
    ],
    'Feedback'     => [
      'alert'        => 'triangle-alert',
      'toast'        => 'message-square-check',
      'announcement' => 'bell',
      'dialog'       => 'app-window',
      'drawer'       => 'panel-right',
      'popover'      => 'picture-in-picture-2',
      'tooltip'      => 'info',
      'empty'        => 'inbox',
      'progress'     => 'gauge',
      'shimmer'      => 'loader-circle',
    ],
  ];
}

/** Component docs by group, in menu order: group title => [component name => [title, icon]]. Skips empty groups. */
function grouped_component_docs(): array
{
  $docs   = component_docs();
  $groups = [];

  foreach (component_groups() as $group => $icons) {
    foreach (array_intersect_key($icons, $docs) as $name => $icon) {
      $groups[$group][$name] = ['title' => $docs[$name]['title'], 'icon' => $icon];
      unset($docs[$name]);
    }
  }

  foreach ($docs as $name => $doc) {
    $groups['Other'][$name] = ['title' => $doc['title'], 'icon' => 'shapes'];
  }

  return $groups;
}

/** Finds every components/<name>/<name>.docs.php, keyed by component name, in menu order. */
function component_docs(): array
{
  static $docs = null;

  if ($docs !== null) {
    return $docs;
  }

  $docs = [];
  foreach (glob(APP_ROOT . '/components/*/*.docs.php') ?: [] as $file) {
    $docs[basename($file, '.docs.php')] = require $file;
  }

  // Menu order first, then components without a group.
  $order = array_merge([], ...array_values(array_map('array_keys', component_groups())));
  $docs  = array_merge(array_intersect_key(array_flip($order), $docs), $docs);

  return $docs;
}

/**
 * Foundation topics by group, in menu order: group title => [slug => [title, icon, description]].
 * Topics under '' have no group or icon, and come first. Each slug has a file in pages/docs/foundations/.
 */
function foundation_groups(): array
{
  return [
    ''            => [
      'tokens' => ['title' => 'Token index', 'description' => 'Every token in styles/tokens.css, by its full CSS name.'],
    ],
    'Essentials'  => [
      'colors' => ['title' => 'Colors', 'icon' => 'palette', 'description' => 'The palette, and the role each color plays.'],
      'fonts'  => ['title' => 'Fonts', 'icon' => 'type', 'description' => 'Font families, sizes, colors and text hierarchy.'],
      'icons'  => ['title' => 'Icons', 'icon' => 'shapes', 'description' => 'The icon set, sizes and usage.'],
    ],
    'Layout'      => [
      'layout'   => ['title' => 'Layout', 'icon' => 'layout-template', 'description' => 'Page widths, breakpoints, gutters and columns.'],
      'grouping' => ['title' => 'Grouping', 'icon' => 'group', 'description' => 'Spacing that shows what belongs together.'],
      'dividers' => ['title' => 'Dividers', 'icon' => 'separator-horizontal', 'description' => 'Lines that separate content, and the space around them.'],
      'products' => ['title' => 'Products', 'icon' => 'shopping-bag', 'description' => 'Which component shows a product, its parts and states.'],
      'lists'    => ['title' => 'Lists', 'icon' => 'list', 'description' => 'Bullets, numbers, rows, and labels with values.'],
    ],
    'Surfaces'    => [
      'surfaces' => ['title' => 'Surfaces', 'icon' => 'paint-bucket', 'description' => 'Backgrounds that content sits on.'],
      'borders'  => ['title' => 'Borders', 'icon' => 'square', 'description' => 'Outlines for containers, controls and focus.'],
      'radius'   => ['title' => 'Radius', 'icon' => 'square-round-corner', 'description' => 'Corner sizes, matched to element size.'],
      'shadows'  => ['title' => 'Shadows', 'icon' => 'eclipse', 'description' => 'Depth for elements that float above the page.'],
      'layering' => ['title' => 'Layering', 'icon' => 'layers', 'description' => 'How surfaces stack on the page, and which element appears on top.'],
    ],
    'Interaction' => [
      'sizing' => ['title' => 'Sizing', 'icon' => 'ruler', 'description' => 'Control heights, padding and hit areas.'],
      'states' => ['title' => 'States', 'icon' => 'mouse-pointer-click', 'description' => 'How controls respond, and how states combine.'],
      'forms'  => ['title' => 'Forms', 'icon' => 'clipboard-list', 'description' => 'Field order, groups, validation and errors.'],
      'motion' => ['title' => 'Motion', 'icon' => 'spline', 'description' => 'Timing and easing for transitions.'],
    ],
  ];
}

/** Every foundation topic in menu order, without the groups: slug => [title, icon, description]. */
function foundation_docs(): array
{
  return array_merge([], ...array_values(foundation_groups()));
}

/**
 * The blocks library by group, in menu order: group slug => [title, icon, description, blocks].
 * Each block has a file at pages/docs/blocks/<group>/<name>.php, and is described here as name => [title, description,
 * use, avoid, needs, views]. use and avoid say when to choose it and when not to. needs is optional: component name =>
 * why, for a component that the page must have and the block does not call. views is optional: name => [title,
 * description], for a block that sets its look with $view. The first is the default.
 * Add a group or block here only once its file exists.
 */
function block_groups(): array
{
  $account_views = [
    'minimal'   => ['Minimal view', 'A centered form with a single column and no surrounding panel.'],
    'card'      => ['Card view', 'A panel with two provider shortcuts above the fields. Try the patterns behind it with the swatches.'],
    'social'    => ['Social view', 'Choose a provider first, or open the email form in its place.'],
    'split'     => ['Split view', 'A studio beside the form. Change its backdrop with the color swatches.'],
    'compact'   => ['Compact view', 'Close and reopen the panel. Set $embedded to true to use it in a dialog or drawer.'],
    'workspace' => ['Workspace view', 'A floating form over a full-width desk scene for a team workspace.'],
    'benefits'  => ['Benefits view', 'Three membership benefits and a group of members beside the form.'],
    'visual'    => ['Visual view', 'An abstract print with moving light. Pause it or use reduced motion.'],
  ];

  return [
    'ecommerce' => [
      'title'       => 'Ecommerce',
      'icon'        => 'shopping-bag',
      'description' => 'Sections for a shop, from browsing to checkout.',
      'blocks'      => [
        'product-listing'    => [
          'title'       => 'Product listing',
          'description' => 'Products in a grid or list, with filters that open in a drawer on a small screen.',
          'views'       => [
            'card'       => ['Card view', 'A white card around each product. For a gray page.'],
            'plain'      => ['Plain view', 'Only the pictures and text. Works on any page color.'],
            'list-card'  => ['List view, card', 'One product in a row, with a description. Each row is a card.'],
            'list-plain' => ['List view, plain', 'The same rows with a line between them.'],
          ],
          'use'         => [
            'People compare products by picture and price, such as on a category or collection page.',
            'All products are on one page, about 6 to 24, and people narrow them down by material, price or stock.',
            'Use a list view when people need a sentence about each product to choose.',
          ],
          'avoid'       => [
            'The products are a side note on another page. Use a Carousel.',
            'People choose by specifications more than by looks. Use a Table.',
            'The list needs several pages. The filters only see products on the page, so filter on the server instead.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that a product was added.',
          ],
        ],
        'product-detail'     => [
          'title'       => 'Product detail',
          'description' => 'The page of one product, from its pictures and choices to its reviews.',
          'views'       => [
            'standard' => ['Standard view', 'Pictures beside the choices. The pictures follow the chosen color, and each size has its own price and stock.'],
            'bundle'   => ['Bundle view', 'One product that people buy in sets, with the saving on each set. All pictures show at once.'],
            'guide'    => ['Guide view', 'Short choices on top, and long information below with a menu that follows the page.'],
          ],
          'use'         => [
            'People need more than a picture and a price to decide, such as sizes, materials or reviews.',
            'Use the standard view for most products.',
            'Use the bundle view when people often buy several of the same product.',
            'Use the guide view when people read before they buy, such as furniture or skincare.',
          ],
          'avoid'       => [
            'People only want to choose a color or size from a list. Use Product quick view.',
            'A product has more than about six sizes. Put them in a Select.',
            'The page sells several products as one offer. Use Card Product in its split variant.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that a product was added.',
          ],
        ],
        'product-reviews'    => [
          'title'       => 'Product reviews',
          'description' => 'All reviews of one product, with filters, sorting and a form to write one.',
          'views'       => [
            'list'   => ['List view', 'The filters beside the reviews, with the most helpful good and critical review on top.'],
            'scores' => ['Scores view', 'Each review also scores comfort, quality and value. People can sort by one of them.'],
            'wall'   => ['Wall view', 'Full reviews in cards of different heights, with larger photos.'],
          ],
          'use'         => [
            'A product has more reviews than its own page can show, and people look for the ones about their case.',
            'Use the list view for most products, and when reviews are long.',
            'Use the scores view when people weigh the same few things, such as the comfort and price of a chair.',
            'Use the wall view when most reviews are one or two sentences.',
          ],
          'avoid'       => [
            'A product has only a few reviews. Show them on its page, as in Product detail.',
            'You choose quotes about your shop. Those are testimonials, not reviews.',
            'There are more than about 50 reviews. The filters only see reviews on the page, so filter on the server instead.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that a review was sent.',
          ],
        ],
        'product-quick-view' => [
          'title'       => 'Product quick view',
          'description' => 'A closer look at a product in a dialog. Press the plus button on a card to open it.',
          'views'       => [
            'card'  => ['Card view', 'A white card around each product, with the button in its corner. For a gray page.'],
            'plain' => ['Plain view', 'Only the pictures and text, with the button on the picture. Works on any page color.'],
          ],
          'use'         => [
            'People choose between several products, and want to add one without losing their place in the list.',
            'A product has a few simple choices, such as a color and a size.',
          ],
          'avoid'       => [
            'People need reviews, measurements or a long text to decide. Link to the product page.',
            'A product has no choices. Add it from the card, as in Product listing.',
            'A product has more than four pictures, colors or sizes. Keep those on the product page.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that a product was added.',
          ],
        ],
        'cart-summary'       => [
          'title'       => 'Cart summary',
          'description' => 'What people are about to buy, with totals that follow each change.',
          'views'       => [
            'page'   => ['Page view', 'Lines beside an order summary. People can select which products to buy now.'],
            'table'  => ['Table view', 'Price, quantity and total in columns, with the summary below.'],
            'drawer' => ['Drawer view', 'The cart on top of any page, with only the subtotal. Press Open Cart.'],
          ],
          'use'         => [
            'People check, change or remove products before they pay.',
            'Use the page view for most shops, and when people keep products in the cart for later.',
            'Use the table view when people order several of each product and compare the amounts.',
            'Use the drawer view to show the cart without leaving the page.',
          ],
          'avoid'       => [
            'The order is paid. Use Receipt.',
            'People fill in their address or payment. That belongs in the checkout.',
          ],
        ],
        'checkout'           => [
          'title'       => 'Checkout',
          'description' => 'Where an order goes and how it is paid, with the total always in view.',
          'views'       => [
            'page'  => ['Page view', 'Everything on one page, in cards beside the order summary. No payment is taken in any view. Card 4242 4242 4242 4242 is accepted, and 4000 0000 0000 0002 is declined.'],
            'steps' => ['Steps view', 'One part at a time. Each step is checked before the next, and the last shows what people chose.'],
            'split' => ['Split view', 'The total on one side and the form on the other, with PayPal and Google Pay on top.'],
          ],
          'use'         => [
            'People know what they buy, and only need to say where it goes and how they pay.',
            'Use the page view for most shops. People see at once how much there is to fill in.',
            'Use the steps view when most people are on a phone, or when there is more to fill in.',
            'Use the split view for a page without other content, and when many people pay with a wallet.',
          ],
          'avoid'       => [
            'People still change products or quantities. Use Cart summary.',
            'The order is paid. Use Receipt.',
          ],
        ],
        'receipt'            => [
          'title'       => 'Receipt',
          'description' => 'What people paid for, how they paid and where the order is, ready to print.',
          'views'       => [
            'slip'  => ['Slip view', 'Everything on one narrow piece of paper, with the amount on top.'],
            'page'  => ['Page view', 'Everything about one order in panels, with its progress and shortcuts for what comes next.'],
            'split' => ['Split view', 'The parcel on one side, and the totals and progress on a dark panel.'],
          ],
          'use'         => [
            'The payment is done, and people want proof of it.',
            'Use the slip for a link in an email, or for a past order.',
            'Use the page where people come back to follow the order.',
            'Use the split view right after checkout, on a page without other content.',
          ],
          'avoid'       => [
            'The order is not paid yet. Show a cart or an invoice.',
            'People compare several orders. Use a Table.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that the items were added to the cart again.',
          ],
        ],
      ],
    ],
    'marketing' => [
      'title'       => 'Marketing',
      'icon'        => 'layout-template',
      'description' => 'Sections for a public site, from the first screen to the end of the page.',
      'blocks'      => [
        'announcement-bar' => [
          'title'       => 'Announcement bar',
          'description' => 'A short message above the navigation, with a way to act on it or dismiss it.',
          'views'       => [
            'sale'      => ['Sale view', 'One offer and a direct link to the collection.'],
            'update'    => ['Update view', 'A new feature, what it does and a link to try it.'],
            'countdown' => ['Countdown view', 'A live clock until the offer ends. Switch to the exact date at any time.'],
            'marquee'   => ['Marquee view', 'A moving list of shop benefits. Pause it to read the whole list.'],
          ],
          'use'         => [
            'Show one bar above the navigation when the news applies across the site.',
            'Set a fixed deadline with a time zone for a sale. Keep the end date on the offer page too.',
            'Use the marquee for short, independent messages people can read in any order.',
          ],
          'avoid'       => [
            'For a single sentence with an optional text link, use the Announcement component.',
            'Keep essential information such as fees beside the decision it affects.',
            'Use Alert for feedback about an action on the page.',
          ],
        ],
        'navbar' => [
          'title'       => 'Navbar',
          'description' => 'The top of every page, with the links, search, account and cart. Small screens get the same links in a drawer.',
          'views'       => [
            'dropdown' => ['Dropdown view', 'A few links, one dropdown with icons and descriptions, and one main action. Press Sign In to see the account menu.'],
            'mega'     => ['Mega view', 'Wide panels with columns of links, a featured card and a footer. Search with the icon or ⌘K.'],
            'shop'     => ['Shop view', 'Search first, then the account, wishlist and cart, above a row of categories. Move a product from the wishlist to the cart.'],
            'floating' => ['Floating view', 'A rounded bar over the first picture. Scroll to see it turn solid and narrower.'],
            'simple'   => ['Simple view', 'A few links and one action, with nothing to open.'],
            'preview'  => ['Preview view', 'Dropdowns with a picture that follows the link. Open Rooms and move over the links.'],
            'contact'  => ['Contact view', 'Opening hours, address and phone number in reach. The top strip scrolls away.'],
            'overlay'  => ['Overlay view', 'Only a Menu button, which opens large links with a picture and contact details.'],
          ],
          'use'         => [
            'Use the dropdown view for a service or a product with up to about six pages to choose from.',
            'Use the mega view when people need to see the range at once, with about 15 links or more.',
            'Use the shop view when people search, save and buy.',
            'Use the floating view over a large picture or color at the top of the page.',
            'Use the simple view for a landing page, or a site with up to about five pages.',
            'Use the preview view when people choose by looks, such as rooms, trips or projects.',
            'Use the contact view when people call or visit, such as a clinic, a salon or a repair shop.',
            'Use the overlay view for a small portfolio or studio site, where the page itself comes first.',
          ],
          'avoid'       => [
            'People work in an application with many sections. Use Sidebar.',
            'The links are sections of one long article. Use a table of contents beside it.',
            'The picture under the floating view is busy or changes. Use the dropdown view, which is always solid.',
            'People move between pages often. The overlay view hides the links behind a button, so choose another view.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms signing in and changes to the cart.',
          ],
        ],
        'faq'    => [
          'title'       => 'FAQ',
          'description' => 'Answers to the questions that stop someone from buying, with a form for the rest.',
          'views'       => [
            'split'   => ['Split view', 'The heading and the person who replies, beside about six questions.'],
            'topics'  => ['Topics view', 'Many questions in topics, with a menu that follows the page and a search.'],
            'open'    => ['Open view', 'Every answer in large type, with nothing to open.'],
            'order'   => ['Order view', 'A receipt beside the questions. The open question marks its line.'],
            'tabs'    => ['Tabs view', 'One narrow column, with a tab for each topic.'],
            'photo'   => ['Photo view', 'A large picture with the contact on it, beside the questions.'],
            'help'    => ['Help center view', 'A search, cards of topics and popular questions. Each topic opens in their place.'],
            'journey' => ['Journey view', 'Questions along a line, from before the order to years later.'],
            'hotspot' => ['Hotspot view', 'Numbers on a picture of the product. Each one opens the question about that part.'],
            'finder'  => ['Finder view', 'Two questions about what happened, then what to do next.'],
          ],
          'use'         => [
            'People stop before they buy, because they are not sure about delivery, returns or how something works.',
            'Use the split view on a landing or product page, with five to seven questions.',
            'Use the topics view on a help page, with more than ten questions.',
            'Use the open view when each answer fits in a few words.',
            'Use the order view after the payment, to explain what people paid.',
            'Use the tabs or photo view when the page needs something short and simple.',
            'Use the help center view as the start of a help page, when people come with a question of their own.',
            'Use the journey view for anything that happens in steps, such as an order, a booking or a treatment.',
            'Use the hotspot view on a product page, when the questions are about parts people can see.',
            'Use the finder view when the answer depends on what happened, such as a return or a repair.',
          ],
          'avoid'       => [
            'Everyone needs the answer, such as the price of delivery. Show it where people decide.',
            'The answers are long, with steps or pictures. Give each one its own page.',
            'The questions are not ones that people ask. Write a section about the product instead.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that a link was copied.',
          ],
        ],
        'cta'    => [
          'title'       => 'CTA',
          'description' => 'One clear action near the end of a page, with a short line that answers the last doubt.',
          'views'       => [
            'portraits'       => ['Portraits view', 'A wave of 13 portraits above the offer. Choose one to read what they said.'],
            'portraits-below' => ['Portraits below view', 'The portraits view upside down, with the offer first and the wave at the bottom.'],
            'quote'           => ['Quote view', 'One large quote on a dark panel, beside a card with the offer.'],
            'result'          => ['Result view', 'One large number that gives a reason to act, beside a picture with a quote.'],
            'product'         => ['Product view', 'The product between the words of the title, with what happens from the first to the last day.'],
            'simple'          => ['Simple view', 'A title, one sentence and a button on a colored panel.'],
            'order'           => ['Order view', 'One product in several colors. The panel, the picture and the button follow the color.'],
            'deal'            => ['Deal view', 'What is in a set, the old and new price, and the products beside it.'],
            'collage'         => ['Collage view', 'The offer beside three pictures on colored tiles.'],
            'band'            => ['Band view', 'A dark band from side to side, with one large number and two smaller ones.'],
            'glow'            => ['Glow view', 'A large title on a light panel, with warm light from below.'],
            'interface'       => ['Interface view', 'A real part of the product beside the offer, such as an order on its way.'],
            'proof'           => ['Proof view', 'A dark panel with one picture, and the faces and rating of customers below the button.'],
            'landscape'       => ['Landscape view', 'A wide picture with the title on top, and a card with the offer at the bottom.'],
            'gallery'         => ['Gallery view', 'The offer above six pictures with different heights, from side to side.'],
            'service'         => ['Service view', 'The title beside the offer, and three services with a picture each.'],
          ],
          'use'         => [
            'People have read what you offer, and the next step is clear.',
            'Use the portraits view when many people have done the same thing, and have something short to say about it.',
            'Use the portraits below view when the section above ends with pictures, so the title keeps them apart.',
            'Use the quote view when the action takes some trust, such as a project or a consultation.',
            'Use the result view when one true number is the best reason to act.',
            'Use the product view for a trial or a launch, with one product that people know by its shape.',
            'Use the simple or glow view on a page that already has many pictures, or has little room.',
            'Use the order view when a product has two to five colors, and people only need to choose one.',
            'Use the deal view for a set or a sale with one price.',
            'Use the collage view for a new collection, and the band view between two light sections.',
            'Use the interface view when the offer is an account or an app, and people can see what it does.',
            'Use the proof or landscape view when one picture sets the mood. It needs a dark, empty area for the text.',
            'Use the gallery view when the offer leads to several categories, and the service view for work you do at home.',
          ],
          'avoid'       => [
            'There are two actions that matter as much. Choose one, or ask in two places.',
            'The Footer below has the action view. Use another view of the Footer, so there is only one.',
            'You want to show several quotes in full. Use Testimonial.',
          ],
        ],
        'hero' => [
          'title'       => 'Hero',
          'description' => 'The opening of a home or campaign page, with one idea and one main action.',
          'views'       => [
            'split'     => ['Split view', 'Three services beside a picture that reaches the edge of the screen. Choose one to see the work, its price and its action.'],
            'cover'     => ['Cover view', 'A dark room with the title in its empty half. Move the slider to dim the lamp.'],
            'product'   => ['Product view', 'A product in front of its name, standing on the bar below. Choose another, or swipe, and the whole screen follows.'],
            'before-after' => ['Before and after view', 'One room before and after the work. Drag the divider, also through the text.'],
            'shop-room' => ['Shop the room view', 'A room with a button on each product. Choose some in the picture or in the bar, or take them all.'],
            'interface' => ['Interface view', 'A part of the product that works. Pack the four orders, and watch the list and the stock follow.'],
            'booking'   => ['Booking view', 'A showroom with the next seven days and their free times in the first screen. The button names the visit. Nothing is sent.'],
            'stages'    => ['Stages view', 'One room on four days of the work. Choose a day to see the room, what happens, and what there is to pay.'],
            'lead-form' => ['Lead form view', 'A price that follows three short steps, with a tape measure for the width. Nothing is sent.'],
            'finder'    => ['Finder view', 'A question, a search field and a shelf. Type, or choose a suggestion, and the best three products stand on it.'],
          ],
          'use'         => [
            'People arrive for the first time, and need to know what you offer and what to do next.',
            'Use the split view when you sell two or three services, and the people who do the work are the reason to choose you.',
            'Use the cover view when you have one scene in two states, such as a lamp on and off, or a street by day and by night.',
            'Use the product view for two to four main products, each with a cut-out picture and a short name.',
            'Use the before and after view for work that people can see, such as renovation, cleaning or repair.',
            'Use the shop the room view when products look better together, with three to five of them in one picture.',
            'Use the interface view for software, when one click shows what it does better than a picture of a dashboard.',
            'Use the booking view when a visit, a table or a class is what people come for, with up to about four times a day.',
            'Use the stages view when the work takes days or weeks and people worry about what happens, such as building or events.',
            'Use the lead form view when people ask for the price first, and you can work out a fair one from a few answers.',
            'Use the finder view for a shop with many products, when people know the need and not the name.',
          ],
          'avoid'       => [
            'The page is one of many, such as Our Team, Contact Us or a list of products. Start with a short page header.',
            'People come back every day to work. Start with their content.',
            'You ask for one action near the end of a page. Use CTA.',
          ],
          'needs'       => [
            'toast' => 'Once in the layout. It confirms that products were added in the shop the room view.',
          ],
        ],
        'page-header' => [
          'title'       => 'Page header',
          'description' => 'Names the page and shows where it sits in the site, with room for the content below.',
          'views'       => [
            'simple'   => ['Simple view', 'A breadcrumb, the page title and one sentence.'],
            'split'    => ['Split view', 'A very large title and a picture, beside a list of services. The picture follows the list.'],
            'cover'    => ['Cover view', 'The title on the empty wall of a wide picture.'],
            'people'   => ['People view', 'The team stands in front of a very large title. Each person shows a name and role.'],
            'contact'  => ['Contact view', 'When the shop is open, and the best way to reach it now. Light by day, dark when closed.'],
            'category' => ['Category view', 'One product per category on a shelf. Color shows the current one.'],
            'room'     => ['Room view', 'One room at a time. The wall, text and action follow the choice.'],
            'search'   => ['Search view', 'A large search field on a dark color, with the questions people ask most.'],
          ],
          'use'         => [
            'Start with simple for most public pages. Make the title the h1 on the page.',
            'Use split for Services or About when one action matters, such as checking prices.',
            'Use cover for About or Projects when a picture of the place or the work sets the scene.',
            'Use people above the team list and contact above a form. Set the hours in the shop’s time zone.',
            'Use category above Product listing. Keep the filters with the results.',
            'Use room for collections that belong to a place, with three to six rooms.',
            'Use search for Help, when people arrive with a question. Only one Finder on a page can use the shortcut.',
          ],
          'avoid'       => [
            'For the home page, use Hero to introduce the offer.',
            'For an application, use the dashboard page header.',
          ],
        ],
        'features' => [
          'title'       => 'Features',
          'description' => 'What a product or service does, shown with pictures or real parts of the interface.',
          'views'       => [
            'bento'    => ['Bento view', 'One large tile with the product in each color, and smaller tiles around it.'],
            'tabs'     => ['Tabs view', 'One feature at a time, beside the part of the interface it is about.'],
            'explorer' => ['Explorer view', 'A list of features beside a large picture that follows the open one.'],
            'callouts' => ['Callouts view', 'The product on a dark panel, with a line from each feature to its part.'],
          ],
          'use'         => [
            'People know what you offer, and want to know how it helps them.',
            'Use the bento view for a service with one main feature and about four smaller ones.',
            'Use the tabs view for software, with three to five features that each have a screen.',
            'Use the explorer view when each feature needs a picture and a sentence or two.',
            'Use the callouts view for one product with parts that people can point at.',
          ],
          'avoid'       => [
            'You want to answer doubts, such as returns or delivery costs. Use FAQ.',
            'All features matter as much, and none has a picture. Use a short list in the text.',
            'People compare products or plans. Use a table, so the differences line up.',
          ],
        ],
        'services' => [
          'title'       => 'Services',
          'description' => 'The work you do for people, with what each service costs or includes, and a way to book it.',
          'views'       => [
            'menu'         => ['Menu view', 'Services in groups, each with its time, price and a button to book it.'],
            'panels'       => ['Panels view', 'A row of colored panels. Choose one to open it and read about the service.'],
            'tabs'         => ['Tabs view', 'One service at a time, with a large picture, the price and what is included.'],
            'rows'         => ['Rows view', 'A numbered row for each service, with a picture and a link to its page.'],
            'slider'       => ['Slider view', 'Cards in a row that scrolls, with a picture and a price, and a bar for the place in it.'],
            'grid'         => ['Grid view', 'Eight small cards with a picture, and a last tile for everything else.'],
            'before-after' => ['Before and after view', 'Two pictures of one project with a divider to drag, beside the time and cost.'],
            'index'        => ['Index view', 'The services in large type on a dark panel, with a picture that follows the chosen one.'],
            'sectors'      => ['Sectors view', 'A tall picture for each type of customer, with the number of finished projects.'],
            'fan'          => ['Fan view', 'Three overlapping pictures that are links, above one action.'],
          ],
          'use'         => [
            'People pay for work, such as a repair, a visit or a treatment, and not only for a product.',
            'Use the menu view when people choose by price or time, such as for a clinic, salon or workshop.',
            'Use the panels view for four or five services that each have a good picture.',
            'Use the tabs view for three or four services, when people ask what the price includes.',
            'Use the rows view when each service has a page of its own.',
            'Use the slider view for five services or more on a page that is already long.',
            'Use the grid view for six to nine small services that need only a few words.',
            'Use the before and after view when people can see the result, such as a renovation, a garden or a repair.',
            'Use the index view for a studio or agency, with services that people know by name.',
            'Use the sectors view when you work for different types of customer, and have a true number for each.',
            'Use the fan view for three services that start with the same step.',
          ],
          'avoid'       => [
            'You want to explain what one product or service does. Use Features.',
            'There is only one service. Use CTA, with a button to book it.',
            'People compare plans with the same parts. Use a table, so the differences line up.',
          ],
        ],
        'overview' => [
          'title'       => 'Overview',
          'description' => 'One story about a place, a service or a product, in a bento grid of tiles to read or try.',
          'views'       => [
            'place'   => ['Place view', 'Choose a room on the floor plan to see its picture and when the sun is in it.'],
            'visit'   => ['Visit view', 'Choose a time to change the sky and see what happens in the workshop, beside the price and the way there.'],
            'process' => ['Process view', 'Choose a step to add a part to a drawn lamp. The last one switches it on.'],
          ],
          'use'         => [
            'One place, service or product has more to tell than a title and a picture, and leads to one main action.',
            'Use the place view when people choose a room or an area, such as in a showroom, hotel, clinic or coworking space.',
            'Use the visit view when the time of day changes what people see, such as in a workshop, school or resort.',
            'Use the process view for work in three or four steps that build on each other, such as a repair, a dental crown or a campaign.',
          ],
          'avoid'       => [
            'Each tile opens another page. Use Highlights.',
            'You want to explain what a product does. Use Features.',
            'People compare services or prices. Use Services.',
          ],
        ],
        'footer' => [
          'title'       => 'Footer',
          'description' => 'The end of every page, with links, contact details and legal text.',
          'views'       => [
            'sitemap'     => ['Sitemap view', 'A newsletter on top, and four groups of links beside the brand.'],
            'directory'   => ['Directory view', 'Eight groups of links, and a button back to the top.'],
            'card'        => ['Card view', 'The brand, a newsletter and three groups of links in a white card. For a gray page.'],
            'action'      => ['Action view', 'A colored band with one last action, above the links.'],
            'contact'     => ['Contact view', 'Address, opening hours and contact details on a dark surface, with the name in large letters.'],
            'photo'       => ['Photo view', 'A picture of the place, beside the ways to visit, write and call.'],
            'person'      => ['Person view', 'The person to talk to, with an email address and a call to book.'],
            'links'       => ['Large links view', 'A few links in large type on a dark surface, with social links in rows.'],
            'centered'    => ['Centered view', 'One sentence about the brand, with the links below it.'],
            'simple'      => ['Simple view', 'The logo and links in one row, and the legal text below.'],
            'shop'        => ['Shop view', 'Promises on top, a delivery check by postcode, and the ways to pay.'],
            'preferences' => ['Preferences view', 'Language, currency and cookies in one panel, below the links.'],
            'location'    => ['Location view', 'A map with directions by train, car or bike, and the hours with today marked.'],
            'support'     => ['Support view', 'Chat, email and phone with how fast each answers, and five common questions.'],
            'proof'       => ['Proof view', 'The words of one customer, beside four numbers.'],
            'updates'     => ['Updates view', 'The two latest articles beside the newsletter, with the topics below.'],
            'compliance'  => ['Compliance view', 'An important notice on top, with company details and what people have a right to.'],
            'app'         => ['App view', 'The app stores with a rating, and a QR code on large screens.'],
          ],
          'use'         => [
            'Every page of a public site. Choose one view for the whole site.',
            'Use the sitemap or card view for most sites, and the directory view for a site with many pages.',
            'Use the contact or photo view for a place people visit, such as a shop, studio or clinic.',
            'Use the person view for a studio or freelancer, where the next step is a conversation.',
            'Use the shop view for an online shop, and the preferences view when you sell in several countries.',
            'Use the location view when people ask how to get there, and the support view when they often need help.',
            'story'   => ['Story view', 'A short video beside three moments in it. Choose one to play from there.'],
            'launch'  => ['Launch view', 'One brightness slider that shows what the light is good for, how long a charge lasts and how far it reaches.'],
            'Use the proof, updates or app view to end on a customer, your latest articles or your app.',
            'Use the compliance view when the law asks for company details, such as for a clinic or a finance company.',
            'Use the large links, centered or simple view when there are about five links.',
          ],
          'avoid'       => [
            'The page is part of a dashboard or an app. Put these links in its menu.',
            'Use the story view when a video under a minute shows it best, such as an unboxing, a room tour or one class.',
            'Use the launch view when one setting changes what people get, such as brightness, the speed of an electric car or website traffic.',
            'The page already ends with a large call to action. Leave out the action view, so there is only one.',
            'People need a link to finish their task. Put it in the page, not only in the footer.',
          ],
        ],
        'testimonial' => [
          'title'       => 'Testimonial',
          'description' => 'Customers say in their own words why the product is worth buying.',
          'views'       => [
            'quote'           => ['Quote view', 'One large quote at a time, beside the person who said it, with logos below.'],
            'row'             => ['Row view', 'Quote cards side by side, with a bar for the place in the row and the average rating.'],
            'results'         => ['Results view', 'A number per customer, with the quote that explains it.'],
            'wall'            => ['Wall view', 'Many short quotes in cards of different heights, shown in steps.'],
            'reveal'          => ['Reveal view', 'A row of narrow portraits. Choose one to open it and read the quote.'],
            'floating'        => ['Floating view', 'One person at a time, with the name, result and quote as loose pieces around them.'],
            'portraits'       => ['Portraits view', 'A wave of 13 portraits above the title. Choose one to read what they said.'],
            'portraits-below' => ['Portraits below view', 'The portraits view upside down, with the title first and the wave at the bottom.'],
            'voices'          => ['Voices view', 'A large title and portrait on one panel, with the quote on a glass card.'],
            'companies'       => ['Companies view', 'A tab per company, with the person, the quote and what they ordered.'],
            'video'           => ['Video view', 'Videos and written quotes side by side. A video plays inside its card.'],
            'centered'        => ['Centered view', 'One large quote in the middle, under the logo of the company.'],
            'numbers'         => ['Numbers view', 'Rooms with a quote over them, beside one large number.'],
            'platforms'       => ['Platforms view', 'Short posts from different places, in columns that move slowly.'],
            'stories'         => ['Stories view', 'One large quote at a time, beside two results.'],
            'bento'           => ['Bento view', 'A story, a number, a picture, a quote and the rating, in tiles of different sizes.'],
          ],
          'use'         => [
            'People know what you sell, but are not sure that it is good.',
            'Use the quote view before a call to action, with one to five strong quotes.',
            'Use the row view on a landing, product or service page, with three to eight quotes.',
            'Use the results view when customers can name a number, such as time saved.',
            'Use the wall view on a page about customers, with ten quotes or more.',
            'Use the reveal, floating, portraits or voices view when you have good pictures of the people, cut out from their background.',
            'Use the portraits below view when the section above ends with pictures, so the title keeps them apart.',
            'Use the companies, centered or stories view when your customers are businesses that others know.',
            'Use the video view with short clips that have captions, and say in one line what each is about.',
            'Use the numbers or bento view when one true number supports what people say.',
            'Use the platforms view for short posts that people wrote in different places.',
          ],
          'avoid'       => [
            'You do not have real quotes yet. Show what the product does instead.',
            'People want to compare all opinions of one product. Show its reviews, with the critical ones too.',
            'The quote only says that you are great. Choose one that names what happened.',
          ],
        ],
        'login' => [
          'title'       => 'Login',
          'description' => 'Sign in with email, a passkey or a provider. Use fictional details to try the local demo.',
          'views'       => $account_views,
          'use'         => [
            'Choose minimal for returning users or social when most people use a connected account.',
            'Try Forgot password to preview the reset link, then choose a new password.',
            'The Create account link opens Register with the same layout.',
          ],
          'avoid'       => [
            'For a short interruption, use compact inside the current page instead of a full sign-in page.',
            'These examples simulate sign-in. Connect the controls to your authentication service before launch.',
          ],
        ],
        'register' => [
          'title'       => 'Register',
          'description' => 'Create an account and preview email verification. Use fictional details. No data is sent.',
          'views'       => $account_views,
          'use'         => [
            'Pair a view with the same Login layout. Keep the provider order consistent across both pages.',
            'Use workspace for a team name or benefits for an optional phone number.',
            'Submit the form to preview verification, edit the address or try sending the link again.',
          ],
          'avoid'       => [
            'If people can finish a purchase as guests, offer that path before asking them to register.',
            'Replace the sample policies and simulated verification with your own before launch.',
          ],
        ],
      ],
    ],
  ];
}

/** Path of a block's file. */
function block_file(string $group, string $name): string
{
  return APP_ROOT . '/pages/docs/blocks/' . $group . '/' . $name . '.php';
}

/** Code of a block as it is copied. With a view, the line that sets $view has that view. */
function block_code(string $group, string $name, string $view = ''): string
{
  $file = block_file($group, $name);
  $code = (string) file_get_contents($file);

  // Inline local block partials so the Code tab and component list include the shared layout.
  $code = preg_replace_callback(
    "~^<\\?php require __DIR__ \\. '/(_[a-z0-9-]+\\.php)'; \\?>$~m",
    fn ($match) => rtrim((string) file_get_contents(dirname($file) . '/' . $match[1])),
    $code
  );

  return $view === '' ? $code : (string) preg_replace('/^\$view = .+;$/m', "\$view = '" . $view . "';", $code, 1);
}

/** Names of the components a block calls, read from its code, in the order of their first use. */
function block_components(string $code): array
{
  preg_match_all('/\bcomponent(?:_html)?\(\s*\'([a-z0-9-]+)\'/', $code, $calls);

  return array_values(array_unique($calls[1]));
}

/**
 * Tokens of one type from styles/tokens.css, e.g. design_tokens('color') => ['primary' => 'zinc-900'].
 * A same-line comment replaces the raw value, so radius shows "8px" instead of "0.5rem".
 */
function design_tokens(string $type): array
{
  $css     = (string) file_get_contents(APP_ROOT . '/styles/tokens.css');
  $pattern = '/--' . preg_quote($type, '/') . '-([a-z0-9-]+):\s*([^;]+);(?:[ \t]*\/\*\s*(.*?)\s*\*\/)?/';
  $tokens  = [];

  preg_match_all($pattern, $css, $matches, PREG_SET_ORDER);
  foreach ($matches as $match) {
    $tokens[$match[1]] = $match[3] ?? preg_replace('/^var\(--color-([a-z0-9-]+)\)$/', '$1', $match[2]);
  }

  return $tokens;
}

/**
 * Every declaration in styles/tokens.css in source order, as [name, value, note, group] rows.
 * Resets such as --leading-*: initial are left out. Unlike design_tokens(), the raw value and comment stay separate.
 * The group is the start of the comment above, e.g. "Surfaces", up to its first colon or full stop.
 */
function theme_declarations(): array
{
  $css         = (string) file_get_contents(APP_ROOT . '/styles/tokens.css');
  $comment     = '\/\*\s*(?<comment>.*?)\s*\*\/[ \t]*$';
  $declaration = '(?<name>--[a-z0-9-]+):\s*(?<value>[^;]+);(?:[ \t]*\/\*\s*(?<note>.*?)\s*\*\/)?';
  $group       = '';
  $rows        = [];

  preg_match_all('/^[ \t]*(?:' . $comment . '|' . $declaration . ')/ms', $css, $matches, PREG_SET_ORDER);
  foreach ($matches as $match) {
    if ($match['comment'] !== '') {
      $group = (string) strtok($match['comment'], ':.');
      continue;
    }

    $rows[] = ['name' => $match['name'], 'value' => $match['value'], 'note' => $match['note'] ?? '', 'group' => $group];
  }

  return $rows;
}

/**
 * Tokens whose full name starts with one of the prefixes, by group: ['Surfaces' => [[name, value, role, utility], ...]].
 * The value is the readable one, or the note when the raw value is a formula.
 */
function token_groups(string ...$prefixes): array
{
  $metadata = token_metadata();
  $values   = token_values();
  $groups   = [];

  foreach (theme_declarations() as $token) {
    if (array_filter($prefixes, fn ($prefix) => strpos($token['name'], $prefix) === 0) === []) {
      continue;
    }

    $display = $values[$token['name']];

    $groups[$token['group']][] = [
      'name'    => $token['name'],
      'value'   => $display === $token['value'] && $token['note'] !== '' ? $token['note'] : $display,
      'role'    => $metadata[$token['name']][1] ?? 'No description yet',
      'utility' => $metadata[$token['name']][0] ?? $token['name'],
    ];
  }

  return $groups;
}

/** Size, line height and weight of a text role, read from its classes, e.g. "24px / 32px, weight 600". */
function text_role_spec(string $classes, array $weights): string
{
  $values  = token_values();
  $weight  = $weights['font-normal'][0];
  $sizes   = [];
  $leading = '';

  foreach (explode(' ', $classes) as $class) {
    $parts      = explode(':', $class);
    $utility    = (string) array_pop($parts);
    $breakpoint = $parts === [] ? '' : 'from ' . implode(' ', $parts) . ' ';

    if (isset($weights[$utility])) {
      $weight = $weights[$utility][0];
    } elseif (isset($values['--' . $utility . '--line-height'])) {
      // A role such as text-card-title brings its weight: var(--font-weight-semibold) => font-semibold.
      $role_weight = str_replace(['var(--font-weight-', ')'], ['font-', ''], $values['--' . $utility . '--font-weight'] ?? '');
      $weight      = $weights[$role_weight][0] ?? $weight;
      $sizes[] = $breakpoint . $values['--' . $utility] . ' / ' . $values['--' . $utility . '--line-height'];
    } elseif (strpos($utility, 'leading-') === 0 && isset($values['--' . $utility])) {
      $leading = $values['--' . $utility];
    }
  }

  // Without a size of its own, a role takes the body size.
  if ($sizes === []) {
    $sizes[] = $values['--text-base'] . ' / ' . $values['--text-base--line-height'];
  }

  // A leading class replaces the line height of every size.
  if ($leading !== '') {
    $sizes = array_map(fn ($size) => strtok($size, '/') . '/ ' . $leading, $sizes);
  }

  return implode(', ', $sizes) . ', weight ' . $weight;
}

/** Sample people with a picture that fits the name: key => name, sex, age, race, look and picture (the file name). */
function sample_people(): array
{
  $fields = ['picture', 'name', 'sex', 'age', 'race', 'look'];
  return array_map(fn ($row) => array_combine($fields, $row), require APP_ROOT . '/pages/docs/partials/sample-people.php');
}

/** Avatar props of one sample person. Size: sm (96px), md (192px) or '' for the 600px file. */
function sample_person(string $key, string $size = 'sm'): array
{
  $person = sample_people()[$key];
  $suffix = $size !== '' ? '-' . $size : '';

  return ['name' => $person['name'], 'src' => url('images/avatars/' . $person['picture'] . $suffix . '.webp')];
}

/**
 * Props for a preview outside the component's own page: the items of its first example.
 * Examples that show another component are skipped.
 * Links such as #props-title exist only on that page, so they get its full address.
 */
function component_preview_items(string $name): array
{
  $examples = array_filter(component_docs()[$name]['examples'] ?? [], fn ($example) => !isset($example['component']));
  $items    = reset($examples)['items'] ?? [];

  array_walk_recursive($items, function (&$value, $key) use ($name) {
    if ($key === 'href' && strpos((string) $value, '#') === 0) {
      $value = url('docs/components/' . $name) . $value;
    }
  });

  return $items;
}

/** Names of the components a pattern calls, read from its file and the files it includes. */
function pattern_components(string $pattern): array
{
  $folder = APP_ROOT . '/pages/docs/patterns/';
  $code   = (string) file_get_contents($folder . $pattern . '.php');

  preg_match_all('/\bcomponent(?:_html)?\(\s*\'([a-z0-9-]+)\'/', $code, $calls);
  preg_match_all('/\$pattern_(card|frame|dialog|drawer)\(/', $code, $wrappers);
  preg_match_all('/\binclude __DIR__ \. \'\/([a-z0-9-]+)\.php\'/', $code, $includes);

  return array_values(array_unique(array_merge(
    $calls[1],
    $wrappers[1],
    ...array_map('pattern_components', $includes[1])
  )));
}

/**
 * Patterns by the component they call, most used first, then in menu order: component name => [pattern name, ...].
 * A component that no pattern calls has an empty list.
 */
function pattern_component_usage(array $patterns): array
{
  $usage = array_fill_keys(array_keys(component_docs()), []);

  foreach ($patterns as $pattern) {
    foreach (pattern_components($pattern) as $name) {
      $usage[$name][] = $pattern;
    }
  }

  // PHP 7.4 does not keep the order of equal items, so the menu position decides.
  $position = array_flip(array_keys($usage));
  uksort($usage, fn ($a, $b) => [count($usage[$b]), $position[$a]] <=> [count($usage[$a]), $position[$b]]);

  return $usage;
}

/** Readable value: "0.5rem" => "8px" and "var(--color-zinc-50)" => "zinc-50". Other values stay the same. */
function token_display_value(string $value): string
{
  if (preg_match('/^([\d.]+)rem$/D', $value, $match) === 1) {
    return (float) $match[1] * 16 . 'px';
  }

  return (string) preg_replace('/^var\(--color-([a-z0-9-]+)\)$/D', '$1', $value);
}

/** The value behind a token that points to another token: "var(--text-xl)" => "1.125rem". Other values stay the same. */
function follow_token(string $value, array $raw_values): string
{
  while (preg_match('/^var\((--[a-z0-9-]+)\)$/D', $value, $match) === 1 && isset($raw_values[$match[1]])) {
    $value = $raw_values[$match[1]];
  }

  return $value;
}

/** Display values by full name, e.g. ['--radius-control' => '6px']. A token that points to another shows its value. */
function token_values(): array
{
  $raw_values = array_column(theme_declarations(), 'value', 'name');

  return array_map(fn ($value) => token_display_value(follow_token($value, $raw_values)), $raw_values);
}

/** Current font name: the first one in a font token, without quotes, e.g. '--font-sans' => 'Strichpunkt Sans'. */
function font_family_name(string $token): string
{
  return trim((string) strtok(token_values()[$token] ?? '', ','), " \"'");
}

/** Usage notes for the token index: full name => [utility, role, foundation slug]. */
function token_metadata(): array
{
  return require APP_ROOT . '/pages/docs/partials/token-metadata.php';
}

/**
 * Compares styles/tokens.css with the token index in both directions. Every list is empty when all is well.
 * Also finds palette colors in markup and text colors that are hard to read, see src/token-checks.php.
 * References to the Tailwind palette and contrast are checked only where node_modules is installed.
 */
function token_problems(): array
{
  $declarations  = theme_declarations();
  $names         = array_column($declarations, 'name');
  $metadata      = token_metadata();
  $tailwind_file = APP_ROOT . '/node_modules/tailwindcss/theme.css';
  $references    = [];

  if (is_file($tailwind_file)) {
    preg_match_all('/^\s*(--[a-z0-9-]+):/m', (string) file_get_contents($tailwind_file), $tailwind);
    preg_match_all('/var\((--[a-z0-9-]+)\)/', implode(' ', array_column($declarations, 'value')), $used);
    $references = array_diff(array_unique($used[1]), $names, $tailwind[1]);
  }

  $incomplete = array_filter($metadata, fn ($entry) => in_array('', $entry, true) || !isset(foundation_docs()[$entry[2]]));

  return [
    'Declared more than once'            => array_values(array_unique(array_diff_assoc($names, array_unique($names)))),
    'In tokens.css, not in the index'    => array_values(array_diff($names, array_keys($metadata))),
    'In the index, not in tokens.css'    => array_values(array_diff(array_keys($metadata), $names)),
    'Missing a utility, role or topic'   => array_keys($incomplete),
    'Points to a token that is not there' => array_values($references),
    'Palette color instead of a role'    => palette_color_uses(),
    'Text below 4.5:1 contrast'          => text_contrast_problems(),
  ];
}

/** PHP snippet for a component call, generated from the same props the preview uses. */
function component_snippet(string $name, array $props): string
{
  return "<?php component('" . $name . "', " . export_php($props) . "); ?>";
}

/** Exports a value as PHP code in the project's format: short arrays, 2 spaces, aligned arrows. */
function export_php($value, int $depth = 0): string
{
  if (!is_array($value)) {
    return is_bool($value) ? ($value ? 'true' : 'false') : var_export($value, true);
  }

  if ($value === []) {
    return '[]';
  }

  $indent  = str_repeat('  ', $depth + 1);
  $is_list = array_keys($value) === range(0, count($value) - 1);
  $keys    = array_map(fn ($key) => var_export($key, true), array_keys($value));
  $width   = max(array_map('strlen', $keys));
  $lines   = [];

  foreach (array_values($value) as $index => $item) {
    $prefix  = $is_list ? '' : str_pad($keys[$index], $width) . ' => ';
    $lines[] = $indent . $prefix . export_php($item, $depth + 1) . ',';
  }

  return "[\n" . implode("\n", $lines) . "\n" . str_repeat('  ', $depth) . ']';
}

/** Code shown for an example. Its own 'code' wins, for props that contain HTML from other components. */
function component_example_code(string $name, array $example): string
{
  $name = $example['component'] ?? $name;

  return $example['code'] ?? implode("\n\n", array_map(fn ($props) => component_snippet($name, $props), $example['items']));
}

/** The components before and after this one in the menu, as ['previous' => name or null, 'next' => name or null]. */
function component_neighbors(string $name): array
{
  $names = array_keys(component_docs());
  $index = (int) array_search($name, $names, true);

  return ['previous' => $names[$index - 1] ?? null, 'next' => $names[$index + 1] ?? null];
}

/**
 * Splits PHP code into [type, text] parts for coloring. Types: name, value, comment and plain.
 * Joining every text gives back the original code.
 */
function php_code_parts(string $code): array
{
  $tokens = token_get_all($code);
  $parts  = [];

  foreach ($tokens as $index => $token) {
    $text = is_array($token) ? $token[1] : $token;
    $type = php_code_type($tokens, $index);
    $last = count($parts) - 1;

    if ($last >= 0 && $parts[$last][0] === $type) {
      $parts[$last][1] .= $text;
      continue;
    }

    $parts[] = [$type, $text];
  }

  return $parts;
}

/** Type of one token for php_code_parts(). A string before => is an array key, so it counts as a name. */
function php_code_type(array $tokens, int $index): string
{
  $id = $tokens[$index][0];

  if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
    return 'comment';
  }

  if ($id === T_VARIABLE) {
    return 'name';
  }

  if ($id === T_STRING) {
    return in_array(strtolower($tokens[$index][1]), ['true', 'false', 'null'], true) ? 'value' : 'name';
  }

  if ($id === T_CONSTANT_ENCAPSED_STRING) {
    $next = $tokens[$index + 1][0] ?? null;
    $next = $next === T_WHITESPACE ? ($tokens[$index + 2][0] ?? null) : $next;

    return $next === T_DOUBLE_ARROW ? 'name' : 'value';
  }

  return in_array($id, [T_LNUMBER, T_DNUMBER, T_ENCAPSED_AND_WHITESPACE], true) ? 'value' : 'plain';
}
