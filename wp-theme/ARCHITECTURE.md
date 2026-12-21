# Peptide Store UK: WordPress theme contract

The only contract between the 3 builders. Source prototype: `f:\Peptide Store\` (`css/*.css`, `*.html`, `js/*.js`). Rules from `f:\Peptide Store\CLAUDE.md` still apply: real data only, no eyebrows/breadcrumbs/product counts/pills-as-buttons/emoji/gradients, no health claims, tokens only.

## 1. Identity
- Folder/slug `peptide-store-uk` at `f:\Peptide Store\wp-theme\peptide-store-uk\`. Text domain `peptide-store-uk`. Functions `psuk_`, classes `PSUK_`, constants `PSUK_VERSION` `PSUK_DIR` `PSUK_URI`. Version `1.0.0`.
- Targets: WP 6.5+, PHP 8.0+, WooCommerce 9+ (block cart/checkout), free Elementor 3.20+. No Elementor Pro APIs.
- `style.css` header: Theme Name: Peptide Store UK / Author: Peptide Store UK / Description (one line) / Version: 1.0.0 / Requires at least: 6.5 / Tested up to: 6.8 / Requires PHP: 8.0 / License: GPLv2 or later / License URI / Text Domain: peptide-store-uk / WC requires at least: 9.0 / WC tested up to: 9.9. No CSS in style.css.
- Escape all output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`). Wrap user-facing strings in `__()` / `esc_html__()`. Fixed labels ("Lab report", "Purity", etc.) are translatable strings, not Customizer fields.

## 2. File tree and owners (no shared files)
| File | Purpose | Owner |
|---|---|---|
| style.css | Theme headers only | A |
| functions.php | Constants; require `inc/setup.php`, `inc/customizer.php`, `inc/template-tags.php`, `inc/age-gate.php`, `inc/post-meta.php`, `inc/elementor/elementor.php`; `if ( class_exists( 'WooCommerce' ) ) require inc/woocommerce/woocommerce.php` | A |
| inc/setup.php | Theme supports, menus, `$content_width = 1180`, enqueue A assets, colour inline CSS | A |
| inc/customizer.php | Panel, sections, settings (§3.3), `psuk_option_defaults()`, `psuk_get_option()` | A |
| inc/template-tags.php | Shared render helpers (§3.4), `PSUK_Link_Walker` (outputs bare `<a>`, `is-current` + `aria-current="page"`) | A |
| inc/age-gate.php | Age gate markup on `wp_footer` | A |
| inc/post-meta.php | Post meta box "Featured product" → `_psuk_product_id` (int) | A |
| header.php | `<head>`, `wp_body_open`, skip link, topbar, header. Ends after `</header>` | A |
| footer.php | Global newsletter band (if enabled), footer, `wp_footer` | A |
| index.php, archive.php, search.php | Post lists: feature + `.blog-grid` of `psuk_render_post_card()`; search shows product cards for products | A |
| page.php | Elementor-built page → `the_content()` only, no title/container. Cart/checkout/account → wide `.container`. Else `.info-page` layout | A |
| single.php | Article: `.art-head`, `.art-visual`, auto TOC from H2s (adds ids), `.art-body__col`, `.art-product` card, `.art-ruo` disclaimer, `.art-more` (2 latest guide rows) | A |
| 404.php, searchform.php | Short 404 with shop link; search form | A |
| page-templates/full-width.php | Template Name "Peptide Store full width": header, `<main id="main">`, `the_content()`, footer. Elementor's own Canvas and Full Width also work (theme calls `wp_head`, `wp_body_open`, `wp_footer`, `body_class`) | A |
| template-parts/content-page.php, content-none.php, loop-posts.php | Page body, empty state, post loop | A |
| assets/css/tokens.css, base.css, components.css, sections.css, animations.css | Prototype CSS port (§3.1) | D |
| assets/js/theme.js | Menu, accordion, reveal, age gate behaviour (port of `js/main.js` + reveal from `js/home.js`). A prints the markup, D's JS drives it | D |
| inc/elementor/elementor.php | Category `peptide-store` "Peptide Store"; registers widgets on `elementor/widgets/register` (requires class files inside the callback); enqueues `psuk-elementor`; on `after_switch_theme` sets options `elementor_disable_color_schemes` and `elementor_disable_typography_schemes` to `yes` | B |
| inc/elementor/class-psuk-widget-base.php | `abstract PSUK_Widget_Base extends \Elementor\Widget_Base`: category, shared style-control helper | B |
| inc/elementor/widgets/class-psuk-widget-{hero,product-grid,category-cards,quality-band,guide-list,blog-cards,accordion,newsletter}.php | Widgets (§4) | B |
| assets/css/elementor.css | Elementor glue only: zero widget spacing (`[class*="elementor-widget-psuk-"]{--widgets-spacing:0;margin-block-end:0}`), column variants for the grid | B |
| elementor-templates/home.json | Home page for Templates > Import | B |
| woocommerce.php | `get_header()`; `<main id="main" class="psuk-wc">`; `is_product()` → `woocommerce_content()`, else `require inc/woocommerce/views/shop-archive.php`; `get_footer()` | C |
| inc/woocommerce/woocommerce.php | Loader for the files below | C |
| inc/woocommerce/setup.php | `add_theme_support('woocommerce')` + gallery zoom/lightbox/slider; drop `woocommerce-general` CSS; enqueue C assets; `loop_shop_per_page` 9; remove breadcrumbs, result count, single meta, reviews tab | C |
| inc/woocommerce/product-fields.php | "Lab data" product-data tab, meta keys §3.5, save via `woocommerce_admin_process_product_object` | C |
| inc/woocommerce/product-display.php | PDP: size buttons, lab box `#lab`, dispatch line, disclaimer, Specs/Storage tabs, empty image area | C |
| inc/woocommerce/product-card.php | `psuk_render_product_card()`, `psuk_get_products()`, `psuk_get_lab_data()` | C |
| inc/woocommerce/shop.php | Shop query: GET filters (`filter_vial-size`, `min_price`/`max_price`, `psuk_stock=1`), sort labels, default sort `popularity` | C |
| inc/woocommerce/views/shop-archive.php | Shop markup (§5) | C |
| inc/woocommerce/checkout.php | Required tick box, classic + block (§6) | C |
| inc/woocommerce/mini-cart.php | Drawer markup on `wp_footer`, `psuk_cart_count_markup()`, fragments, wc-ajax `psuk_cart_qty` | C |
| inc/woocommerce/batch-lookup.php | `psuk_find_product_by_batch()`, `template_redirect` handler | C |
| woocommerce/content-product.php, loop/loop-start.php, loop/loop-end.php, loop/orderby.php, content-single-product.php, single-product/related.php, cart/mini-cart.php, global/quantity-input.php | Overrides only where hooks can't produce prototype markup. Keep all standard hooks; copy the current WC `@version` header | C |
| assets/css/woocommerce.css | Port of prototype Shop, Product page and Basket CSS + WC forms, notices, buttons, block cart/checkout touch-ups | C |
| assets/js/mini-cart.js, product.js, shop.js, admin-lab.js | Drawer; size/qty buttons; filter auto-submit; COA media picker | C |

## 3. Shared contracts

Builders: **A** theme core PHP + templates, **B** Elementor, **C** WooCommerce, **D** CSS/JS port into `assets/css` (5 files) + `assets/js/theme.js`. A enqueues D's files under the handles in §3.2.

### 3.1 CSS (D ports; class names identical to the prototype)
- `tokens.css` = `css/tokens.css` as-is. `base.css` = `css/base.css` + a short WP core block (`.screen-reader-text`, `.alignwide/.alignfull`, `.wp-caption`, `.entry-content` typography). `animations.css` = as-is.
- `components.css`: utilities, buttons, topbar, header, footer, newsletter band, product card, accordion, `.shop__cats/.shop__cat`, press feedback, age gate, `.pp-disclaimer`. Add `.shop__cat[aria-current="page"]` with the same rule as `[aria-pressed="true"]`.
- `sections.css`: Home, Blog and article, Info pages.
- C ports into `woocommerce.css`: "Basket" (`.cart-*`, `.qty*`), "Shop" (except `.shop__cats/.shop__cat`), "Product page" (`.pp-*`), `.check`, plus the cart/pp lines of the press-feedback and reduced-motion blocks. Write `.qty` as `div.qty`, because WC's `input.qty` would otherwise pick it up. Hide `.product-card .added_to_cart`.
- State classes: `html.age-gate-open`, `html.cart-is-open`, `.site-header.is-menu-open`, `.age-gate.is-open`, `details.accordion.is-closing`, `.reveal/.is-in`, `.is-added`, `.is-current`.

### 3.2 Enqueue handles (in load order)
| Handle | File | Deps | Owner |
|---|---|---|---|
| psuk-fonts | Google Fonts URL from tokens.css comment | none | A enqueues |
| psuk-tokens | assets/css/tokens.css (+ inline `:root{}` colour overrides) | psuk-fonts | A enqueues, D writes |
| psuk-base, psuk-components, psuk-sections, psuk-animations | as named | each the previous one | A enqueues, D writes |
| psuk-woocommerce | assets/css/woocommerce.css | psuk-components | C (priority 20) |
| psuk-elementor | assets/css/elementor.css | psuk-components | B (only if Elementor is loaded) |
| psuk-theme (JS) | assets/js/theme.js, footer | none | A enqueues, D writes |
| psuk-mini-cart (JS) | footer | jquery, wc-cart-fragments, wc-add-to-cart (enqueue both explicitly) | C |
| psuk-product, psuk-shop (JS) | footer, only on `is_product()` / shop archives | jquery (product also wc-add-to-cart-variation) | C |
| psuk-admin-lab (JS) | product edit screen | media | C |
All use version `PSUK_VERSION`.

### 3.3 Customizer (theme_mods; read only via `psuk_get_option( $id )`, which falls back to `psuk_option_defaults()`)
Panel `psuk_panel` "Peptide Store". Sections: `psuk_section_header`, `psuk_section_footer`, `psuk_section_age_gate`, `psuk_section_compliance`, `psuk_section_newsletter`, `psuk_section_colours`.
| ID | Default |
|---|---|
| psuk_topbar_text | Tracked UK delivery in plain packaging. (empty = no topbar) |
| psuk_wordmark | Peptide Store UK (used when there is no core `custom_logo`) |
| psuk_show_search, psuk_show_account | true |
| psuk_footer_brand | Peptide Store UK |
| psuk_footer_disclaimer | For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+. |
| psuk_footer_shop_heading / psuk_footer_explore_heading | Shop / Explore |
| psuk_footer_copyright | © {year} Peptide Store UK |
| psuk_age_gate_enabled | true |
| psuk_age_gate_title / _text | Are you 18 or over? / This site sells laboratory research products to adults only. |
| psuk_age_gate_yes / _no / _leave_url | I am 18 or over / Leave / https://www.google.co.uk |
| psuk_dispatch_line | Tracked UK delivery in plain packaging. |
| psuk_disclaimer | Same text as the footer disclaimer (product page, article) |
| psuk_checkout_consent | I confirm I am 18+, these products are for laboratory research use only, and I agree to the Terms. |
| psuk_newsletter_enabled | true (renders only if a shortcode or action is set) |
| psuk_newsletter_heading | Get 10% off your first order. |
| psuk_newsletter_shortcode, psuk_newsletter_action | '' |
| psuk_newsletter_field / _button / _placeholder | email / Subscribe / Email address |
| psuk_color_cobalt, _navy, _sky, _white, _light_blue, _light_blue_2, _border, _muted, _footer_text, _footer_line | Token values. Output only the ones that differ, as `--cobalt` etc. |
Menu locations: `primary` (Main menu), `footer-shop`, `footer-explore`. Fallbacks: Home/Shop/Guides links; footer-shop lists the product categories. Logo: `add_theme_support('custom-logo', height 32, flex-width)`.

### 3.4 PHP functions
| Function | Owner | Notes |
|---|---|---|
| `psuk_get_option( string $id ): mixed` / `psuk_option_defaults(): array` | A | |
| `psuk_icon( string $name ): string` | A | search, user, bag, menu, close, arrow, plus, tick. SVGs copied from the prototype |
| `psuk_render_empty_slot( array $attrs = [] ): string` | A | `<div class="product-card product-card--empty" aria-hidden="true"></div>` |
| `psuk_render_post_card( int\|WP_Post $post, bool $feature = false ): string` | A | `.blog-card` / `.blog-feature` markup from `js/articles.js`; empty #F2F8FD media when there is no thumbnail |
| `psuk_render_guide_row( string $title, string $url ): string` | A | `a.guide-row` + arrow |
| `psuk_render_accordion_item( string $summary, string $html, bool $open = false ): string` | A | `details.accordion` markup |
| `psuk_render_newsletter( array $args = [] ): string` | A | args: heading, shortcode, action, field, button, placeholder. Returns '' if there is no shortcode and no action |
| `psuk_is_elementor_page( int $id = 0 ): bool` | A | via `\Elementor\Plugin::$instance->documents->get($id)->is_built_with_elementor()`, guarded |
| `psuk_render_product_card( WC_Product $p, array $attrs = [] ): string` | C | Exact markup of `js/products.js` `renderProductCard`. `$attrs` are added to `<article>` (e.g. `data-reveal`, `style="--delay:50ms"`) |
| `psuk_get_products( array $args ): WC_Product[]` | C | args: `source` best_sellers (total_sales DESC) \| featured \| category \| latest; `count`; `category` (slug). Published, catalog-visible |
| `psuk_get_lab_data( int $id ): array` | C | keys cas, formula, mw, form, purity, batch, method, test_date, coa_url, storage, badge |
| `psuk_find_product_by_batch( string $batch ): int` | C | 0 if not found |
| `psuk_cart_count_markup(): string` | C | `<span class="cart-count" data-cart-count[ hidden]>N</span>` |
B and A must guard C's functions with `function_exists()` and fall back to `psuk_render_empty_slot()`.

Card details (C): variable product → smallest numeric `pa_vial-size` purchasable variation: size + price + button `class="product-card__add add_to_cart_button ajax_add_to_cart" data-add-to-cart data-product_id="{variation id}" data-quantity="1" aria-label="Add {name} {size} to basket"`. No button when not purchasable or out of stock. Tag from `_psuk_badge`: best-seller → "Best seller", new → "New". Image `woocommerce_thumbnail`, `alt=""`, lazy.

### 3.5 Product meta (C, "Lab data" tab on product edit)
`_psuk_cas`, `_psuk_formula`, `_psuk_mw`, `_psuk_form`, `_psuk_purity`, `_psuk_batch`, `_psuk_method`, `_psuk_test_date` (Y-m-d), `_psuk_coa_url` (URL + media button), `_psuk_storage` (textarea), plus `_psuk_badge` (select: none / best-seller / new). Stored on the parent product. Categories: Single peptides, Peptide blends, Lab supplies. Global attribute "Vial size" = `pa_vial-size`.

### 3.6 JS hooks and data attributes
| Hook | Emitter → handler |
|---|---|
| `[data-cart-open]` on `button.icon-btn.header-basket`, `[data-cart-close]` | A header / C drawer → C mini-cart.js |
| `[data-cart-count]` | C markup, refreshed by the WC fragment key `span.cart-count` |
| `.cart-panel li.cart-item[data-key={cart_item_key}]` with `[data-qty="-1\|1"]`, `[data-remove]` | C. POST to `psukCart.endpoint` (wc-ajax `psuk_cart_qty`: key, qty, nonce `psuk-cart`), applies the returned fragments |
| `[data-add-to-cart]` | C. jQuery `added_to_cart` → `.is-added` tick for 1500ms, scale bump on the count |
| `[data-reveal]` (+ `style="--delay:Nms"`), `window.psukReveal(root)` | A, B, C emit → D theme.js. Skip when `body.elementor-editor-active` or reduced motion |
| `details.accordion` | D theme.js (delegated close animation) |
| Menu toggle `.menu-toggle[aria-expanded]` | A markup → D theme.js (toggles `.is-menu-open`, swaps menu/close SVG) |
| `[data-psuk-age-gate][data-leave-url][data-preview]` (printed `hidden`), `[data-age-yes]`, `[data-age-leave]` | A markup → D theme.js. localStorage `psuk-age-ok=1`. While open, `inert` on all other body children |
| `[data-qty-step]`, `[data-psuk-size]` | C PDP |
| `form[data-psuk-filters]` | C shop.js auto-submit |
| Events | `psuk:age-confirmed` (D); `psuk:cart-opened` / `psuk:cart-closed` (C) on `document`. The cart will not open while `html.age-gate-open` is set |

### 3.7 Header and footer markup (A, same as `js/main.js`)
Skip link → `.topbar > .container` → `header.site-header > .site-header__inner` with `a.logo` (custom logo `<img>` or `span.logo-text`), `nav#main-nav.main-nav[aria-label=Main]` (bare `<a>` via walker), `.header-actions` with a search link (`/?s=`), account link (WC my-account), basket button (only if `psuk_cart_count_markup` exists), and `.menu-toggle[aria-controls=main-nav]`. Every template outputs `<main id="main">`. Footer: newsletter band, then `footer.site-footer` > `.site-footer__grid` (brand + disclaimer, 2 nav columns `ul.footer-links`) > `.site-footer__bottom`.

## 4. Elementor widgets (B)
Every widget gets the standard style controls: section background, responsive padding top/bottom, heading colour + Typography group, text colour + Typography, link/button colour, background, hover background, radius. Each outputs its own `<section>` + `.container` and uses `data-reveal` like `js/home.js`. Widgets that read live data return `is_dynamic_content(): true`. Name = `get_name()`.
| Name | Content controls | Markup |
|---|---|---|
| psuk-hero | heading, tag (h1/h2), text, button text, button link (empty = shop URL), panel image source (best seller / custom / none), custom image, float on/off | `section.home-hero` > `.home-hero__grid` > `.home-hero__text` (`.fade-up` with `--delay` 0/120/240) + `.home-hero__panel` (`img.home-hero__img.float`) |
| psuk-product-grid | heading, tag, link text + URL, source (best_sellers / featured / category / latest), category (product_cat select), count 1–12 (4), columns 2/3/4, fill empty slots (yes), tight top | `.home-section[--tight-top] > .container > .home-head (h2 + a) + .home-grid-4` (cards via C + empty slots) |
| psuk-category-cards | heading; repeater: name, link text (Browse →), URL, variant single/blend/supplies, optional bg colour/text colour (`{{CURRENT_ITEM}}`) | `.cat-grid > a.cat-card.cat-card--{variant} > span.cat-card__name + span` |
| psuk-quality-band | heading, text, link text + URL, field label, button text, not-found message, report card on/off, report title, source (best seller / product ID) | `section.quality-band#psuk-batch`, `form.batch-lookup` GET to `home_url('/')` with input `name="psuk_batch"` and `button.btn.btn--sky`, `p.batch-lookup__msg[role=status]` showing the message when `?psuk_batch_miss` is set, `.report-card` (Product/Purity/Batch + prototype SVG; hidden if no purity and no batch) |
| psuk-guide-list | heading, link text + URL, source (latest / category / manual), category, count (5), repeater title + URL | `.home-head` + `.guide-list` of `psuk_render_guide_row()` |
| psuk-blog-cards | heading, tag (h1), intro, topic filter on/off, topics (categories, multiple; empty = all), "All" label, count (9), feature first on/off | `section.blog` > `h1.blog__title`, `p.blog__intro`, `nav.shop__cats.blog__topics` with `a.shop__cat` links `?topic={slug}` (`aria-current` when active; server-side filter, no JS), feature + `.blog-grid` via `psuk_render_post_card()` |
| psuk-accordion | heading, tag, variant (faq → `home-section--faq` / terms → `blog-terms`), repeater question + answer (WYSIWYG), first open | `.home-head` + `.accordion-list` of `psuk_render_accordion_item()` |
| psuk-newsletter | heading, shortcode, form action URL, email field name, button, placeholder | `psuk_render_newsletter()` |

`home.json` (format `{"version":"0.4","title":"Home","type":"page","content":[…]}`): legacy section/column (full width, no gap, padding 0), each holding one widget in this order: hero, product grid (Best sellers, best_sellers, 4), category cards (3 items, relative URLs `/product-category/single-peptides/`, `/peptide-blends/`, `/lab-supplies/`), quality band, guide list (latest 5), accordion (the 5 FAQs from `index.html`). All copy is taken from `index.html`. The global newsletter band comes from footer.php, so it is not in the template.

## 5. Page mapping
| Prototype | WordPress |
|---|---|
| index.html | Static front page "Home", Elementor + `home.json`, template Elementor Full Width (or "Peptide Store full width") |
| shop.html | WC shop/category archives → `woocommerce.php` → `views/shop-archive.php`: `.container.shop` > `h1.shop__title`, `nav.shop__cats` (category links, `aria-current`), `.shop__layout` > `aside.filters` (form: Vial size checkboxes, price band radios <£30 / £30–60 / >£60, In stock) + `.shop__content` (`.shop__sort` with `orderby` select labelled Best sellers / Price low to high / Price high to low / Newest, `.shop__grid` cards, `.shop__empty`, WC pagination instead of "Show more"). No products at all → 9 empty slots |
| product.html | WC single → `content-single-product.php` override: `section.pp-top > .container.pp-grid` (WC gallery; summary: title, price, variation select visually hidden + `.pp-sizes` buttons that sync it, qty with `.qty__btn`, add button, `.pp-lab#lab` with COA Download only if a URL exists, `.pp-dispatch`, `.pp-disclaimer`); `section.pp-details` WC tabs Specs (`dl.pp-specs`) / Storage (omitted if empty) / Description (if any); `section.pp-related` "Often ordered with", 4 cards padded with empty slots |
| blog.html | Page "Guides": Elementor with Blog Cards + Product Grid + Accordion widgets (no template file). `index.php` covers a Posts page if one is set |
| article.html | `single.php` |
| thank-you.html | WC order-received. Text "Thank you for your order." via `woocommerce_thankyou_order_received_text` + a "Back to shop" button |

## 6. WooCommerce behaviour (C)
- Checkout tick box, label `psuk_get_option('psuk_checkout_consent')`. Classic: `woocommerce_review_order_before_submit` field `psuk_ruo_confirm`, validated on `woocommerce_checkout_process`, saved as order meta `_psuk_ruo_confirm=yes` on `woocommerce_checkout_create_order`. Block: on `woocommerce_init`, if `function_exists('woocommerce_register_additional_checkout_field')`, register `id 'psuk/ruo-confirm'`, `location 'order'`, `type 'checkbox'`, `required true`.
- Drawer: `.cart-overlay[data-cart-close]` + `aside.cart-panel[role=dialog]` with head (Basket, close) and body `div.widget_shopping_cart_content` (`mini-cart.php` override renders `.cart-list`/`.cart-item`/`.qty` rows, `.cart-empty`, foot with subtotal, Checkout `btn btn--primary btn--block`, View basket link). No consent box in the drawer; the checkout tick is the binding one. Focus trap and Esc as in `js/cart.js`.
- Batch lookup: `template_redirect` on `?psuk_batch` → found: `wp_safe_redirect( permalink . '#lab' )`; not found: redirect to the referer + `psuk_batch_miss=1#psuk-batch`.
- No image: `.product-card__media` / gallery area stays empty (#F2F8FD), never the WC placeholder.
- Setup by the owner (not code): GBP, UK shipping zone, Terms page, coupon `PEPTIDE10`, Rank Math (the theme outputs no meta and no breadcrumbs).

## 7. Packaging (PowerShell; .NET zip so entries use `/`)
```powershell
$src='f:\Peptide Store\wp-theme\peptide-store-uk'; $out='f:\Peptide Store\dist\peptide-store-uk.zip'
New-Item -ItemType Directory -Force 'f:\Peptide Store\dist' | Out-Null; if (Test-Path $out) { Remove-Item $out }
Add-Type -AssemblyName System.IO.Compression, System.IO.Compression.FileSystem
$zip=[System.IO.Compression.ZipFile]::Open($out,'Create')
Get-ChildItem $src -Recurse -File | Where-Object { $_.Name -ne 'ARCHITECTURE.md' } | ForEach-Object {
  $rel='peptide-store-uk/'+$_.FullName.Substring($src.Length+1).Replace('\','/')
  [void][System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$_.FullName,$rel) }
$zip.Dispose()
```
(Compress-Archive on Windows PowerShell 5.1 can write `\` separators, which break on Linux hosts.)

## 8. Verification
PHP syntax only: `npm i --prefix "$env:TEMP\psuk-lint" php-parser`, then a Node script that parses every `.php` with `new (require('php-parser').Engine)({parser:{version:'8.0'}})` and prints the errors. Also `node --check` on each `.js` file and `JSON.parse` on `home.json`. If npm is unavailable, skip.

## 9. Out of scope
Elementor Pro / Theme Builder; block/FSE theme; demo CSV and demo import; Blog Elementor template; Playground testing; product reviews; search overlay (the icon links to the search page); AJAX shop filtering and "Show more"; drawer and product-page consent checkboxes (replaced by the checkout tick); coupon/shipping/payment/Rank Math configuration; self-hosted fonts; email template styling; comments on articles; screenshot.png; .pot file.
