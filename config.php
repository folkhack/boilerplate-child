<?php
/**
 * Boilerplate Child theme configuration.
 *
 * Child themes load before the parent theme in WordPress. Defining the full
 * Boilerplate configuration here lets this child theme replace parent defaults
 * while the parent still loads its reusable PHP/template systems.
 */

define( 'BP_BUILD_VERSION', 'c-2026.2.1' );

//
//  SETUP
//

    // Setup global textdomain for the theme
    define( 'BP_TEXT_DOMAIN', 'boilerplate' );

    // Disable WP emojis
    define( 'BP_WP_EMOJI_SUPPORT_ENABLED', false );

    // Post-type support
    // - All disabled by default for parent theme. This is a tumbler-esque feature that
    //      ideally supports different formatting on an index feed for each post type.
    //         For Boilerplate this would be implemented on a child theme.
    // - Possible values: gallery, video, audio, link, image, quote, aside, status, chat
    define( 'BP_ENABLED_POST_TYPES', [] );

    // Mail from sender address and name
    define( 'BP_MAIL_FROM_SENDER',      'no-reply@boilerplate.test' );
    define( 'BP_MAIL_FROM_SENDER_NAME', 'Boilerplate Website' );

    // Minimum amount of search characters so empty search does not return all content in site
    // - false to disable
    define( 'BP_MIN_SEARCH_CHARS', 3 );

    // Show the post types for the search results page
    define( 'BP_SEARCH_POST_TYPE_BADGES_ENABLED', true );

    // Enable/disable oEmbeds
    define( 'BP_OEMBEDS_ENABLED', true );

//
//  IMAGES
//

    // Set image quality on image generation/resizing
    define( 'BP_JPEG_DEFAULT_QUALITY', 82 );
    define( 'BP_JPEG_LARGE_QUALITY',   60 );
    define( 'BP_JPEG_TRIGGER_LARGE_W',  1700 );
    define( 'BP_JPEG_TRIGGER_LARGE_H',  1700 );

    // Image sizes
    define( 'BP_HEADER_IMAGE_W', 1700 );
    define( 'BP_LARGER_IMAGE_W', 1700 );
    define( 'BP_LARGER_IMAGE_H', 1700 );
    define( 'BP_POST_THUMB_W',   320 );


//
//  THEME GENERAL
//

    // Add a global body tag class
    // - Possible values: bp_two_right, bp_two_left (two left/right asides)
    define( 'BP_ADD_BODY_CLASS', '' );

    // Global gravatar support for both post author and comments
    define( 'BP_GLOBAL_GRAVATAR_ENABLED', true );

    // Fancybox support
    // - Adds Fancybox to all a.lightbox elements
    // - Adds Fancybox support to WordPress galleries
    define( 'BP_FANCYBOX_ENABLED', true );


//
//  COLOR MODE
//

    // Theme color mode
    // - system : use browser preference unless the visitor chooses a local override
    // - light  : force light mode and ignore visitor localStorage/browser preference
    // - dark   : force dark mode and ignore visitor localStorage/browser preference
    define( 'BP_COLOR_MODE', 'system' );

    // Client-side storage key used when BP_COLOR_MODE is system
    define( 'BP_COLOR_MODE_STORAGE_KEY', 'bp_color_mode' );

    // Color mode menu item support
    // - Add a Custom Link menu item in WordPress with one of these URLs:
    //      #bp-color-mode-toggle           icon only
    //      #bp-color-mode-toggle-with-text icon + text
    // - The toggle is hidden when BP_COLOR_MODE is forced to light/dark
    define( 'BP_COLOR_MODE_TOGGLE_ENABLED', true );


//
//  NAVBAR
//

    // Navbar enabled
    define( 'BP_NAVBAR_ENABLED', true );

    // Define .navbar classes
    define( 'BP_NAVBAR_CLASSES', 'fixed-top navbar-expand-lg bp-navbar-shell' );

    // Navbar inner-container enabled
    define( 'BP_NAVBAR_INNER_BS5_CONTAINER_ENABLED', false );

    // Navbar name/logo
    define( 'BP_NAVBAR_BRAND_IMAGE_ENABLED',    true );
    define( 'BP_NAVBAR_BRAND_IMAGE_H1_ENABLED', false );
    define( 'BP_NAVBAR_BRAND_TEXT_ENABLED',     true );
    define( 'BP_NAVBAR_BRAND_TEXT_H1_ENABLED',  true );

    // Navbar left/right menus
    define( 'BP_NAVBAR_LEFT_MENU_ENABLED',  true );
    define( 'BP_NAVBAR_RIGHT_MENU_ENABLED', true );

    // Navigation dropdowns enabled via custom Bootstrap navwalker
    define( 'BP_NAVBAR_DROPDOWNS_ENABLED', true );

    // Legacy appended navbar search
    // - Special navbar search menu items are preferred for admin-placeable control.
    // - Keep disabled by default so search only appears when added in Appearance > Menus.
    define( 'BP_NAVBAR_SEARCH_ENABLED', false );

//
//  HEADER
//

    // Header enable/disable
    define( 'BP_HEADER_ENABLED', true );

    // Header enabled on sub-pages (ie: not homepage or frontpage)
    define( 'BP_HEADER_ON_SUB_PAGES_ENABLED', true );

    // Header heights
    // - Values must be valid CSS lengths (px, rem, vh, clamp(), etc.)
    define( 'BP_HEADER_HOME_MIN_HEIGHT_DESKTOP',       '420px' );
    define( 'BP_HEADER_HOME_MIN_HEIGHT_RESPONSIVE_2',  '300px' );
    define( 'BP_HEADER_INNER_MIN_HEIGHT_DESKTOP',      '300px' );
    define( 'BP_HEADER_INNER_MIN_HEIGHT_RESPONSIVE_2', '220px' );

    // Header blog description
    define( 'BP_HEADER_DESCRIPTION_ENABLED', true );

    // Enable header images
    // - Enables get_theme_mod( 'header_image_data' ) for WP customizer-driven header images
    // - Enables featured image header image support
    define( 'BP_HEADER_IMAGES_ENABLED', true );

    // Enable setting the header image as the featured image from the post/page
    // - Not ideal unless LARGE area is available for view
    define( 'BP_HEADER_POST_FEATURED_IMAGE_ENABLED', false );


//
//  FOOTER
//

    // Footer position
    // - Possible values:
    //   - APPEND_BP_PAGE        : footer appends content area (width of content)
    //   - APPEND_BP_GLOBAL_WRAP : footer appends global wrap (100% width of layout footer)
    define( 'BP_FOOTER_POSITION', 'APPEND_BP_PAGE' );

    // Show a copyright with the site name in the footer
    define( 'BP_COPYRIGHT_IN_FOOTER_ENABLED', true );

    // Show the BP_BUILD_VERSION in the footer
    define( 'BP_BUILD_IN_FOOTER_ENABLED', true );


//
//  ASIDES
//

    // Asides enable/disable
    define( 'BP_ASIDE_LEFT_ENABLED', true );
    define( 'BP_ASIDE_RIGHT_ENABLED', true );


//
//  BREADCRUMBS
//
    define( 'BP_BREADCRUMBS_ENABLED',                 true );   // Global enable/disable for breadcrumbs
    define( 'BP_BREADCRUMBS_ON_HOME',                 false );  // Show breadcrumbs on homepage
    define( 'BP_BREADCRUMBS_ROOT_NAME',               'Home' ); // Root breadcrumb name (ex: "Home")
    define( 'BP_BREADCRUMBS_ROOT_URL',                null );   // Root breadcrumb URL; null uses get_bloginfo('url')
    define( 'BP_BREADCRUMBS_ROOT_SHOWN',              true );   // Show the root breadcrumb
    define( 'BP_BREADCRUMBS_CURRENT_SHOWN',           true );   // Show current as last breadcrumb (paged > 1 = 2nd from last)
    define( 'BP_BREADCRUMBS_ARTICLES_SHOWN',          true );   // Root articles (post) shown
    define( 'BP_BREADCRUMBS_LABELS_SHOWN',            true );   // "Archives", "Categories", "Tag", "Page 2" > "2"
    define( 'BP_BREADCRUMBS_PAGES_SHOWN',             true );   // Show pages when paged > 1
    define( 'BP_BREADCRUMBS_POST_CATEGORIES_SHOWN',   true );   // On a post/custom post type show the categories
    define( 'BP_BREADCRUMBS_POST_CATEGORY_LIMIT_ONE', false );  // Only show one category for a post
    define( 'BP_BREADCRUMBS_CUSTOM_POST_TYPES_SHOWN', true );   // Show custom post types for post as parent (instead of "articles")

    // Breadcrumb HTML wrappers:
    define( 'BP_BREADCRUMBS_PRE',          '<div id="bp_breadcrumbs"><div class="fade">' );
    define( 'BP_BREADCRUMBS_POST',         '</div></div>' );
    define( 'BP_BREADCRUMBS_DELIMITER',    ' <span class="delimiter">&raquo;</span> ' );
    define( 'BP_BREADCRUMBS_CRUMB_PRE',    '<span class="crumb">' );
    define( 'BP_BREADCRUMBS_CRUMB_POST',   '</span>' );
    define( 'BP_BREADCRUMBS_CURRENT_PRE',  '<span class="crumb current">' );
    define( 'BP_BREADCRUMBS_CURRENT_POST', '</span>' );
    define( 'BP_BREADCRUMBS_PAGE_PRE',     '<span class="crumb page">' );
    define( 'BP_BREADCRUMBS_PAGE_POST',    '</span>' );


//
//  INDEX / ARCHIVE / AUTHOR / CATEGORY / SEARCH / TAG
//

    // Blog title only show on is_home() (false for disabled)
    define( 'BP_BLOG_TITLE', false );

    // Thumbnails support
    define( 'BP_THUMBNAILS_ENABLED', true );

    // Excerpt word length
    define( 'BP_EXCERPT_WORD_LENGTH', 150 );

    // String that appends excerpts
    define( 'BP_EXCERPT_ENDING', ' [&#46;&#46;&#46;]' );

    // Summary meta items
    define( 'BP_SUMMARY_META_READ_ESTIMATE_ENABLED', true );
    define( 'BP_SUMMARY_META_CATEGORIES_ENABLED',    false );
    define( 'BP_SUMMARY_META_TAGS_ENABLED',          false );
    define( 'BP_SUMMARY_META_COMMENT_COUNT_ENABLED', true );

    // Header tag for post titles in index/archive/search loops.
    define( 'BP_PAGED_POSTS_HEADER_TAG', 'h3' );


//
//  SINGLE/POST
//
    // Author gravatar
    define( 'BP_POST_AUTHOR_GRAVATAR_ENABLED', true );

    // Single post comments
    // - NOTICE: comments disabled by default due to spam
    define( 'BP_POST_COMMENTS_ENABLED', false );

    // Single post social sharing
    define( 'BP_SINGLE_SHARING_ENABLED', true );

    // Prev/next enable
    define( 'BP_SINGLE_PREV_NEXT_ENABLED', true );

    // Maximum length for the previous/next post titles below post on single.php
    define( 'BP_SINGLE_PREV_NEXT_MAX_LEN', 50 );

    // Uses the title for the previous/next post links at bottom of single.php
    define( 'BP_SINGLE_PREV_NEXT_TITLES_ENABLED', true );

    // Single meta items
    define( 'BP_SINGLE_META_CATEGORIES_ENABLED',    true );
    define( 'BP_SINGLE_META_TAGS_ENABLED',          true );
    define( 'BP_SINGLE_META_COMMENT_COUNT_ENABLED', true );


//
//  PAGE
//

    // Page social sharing
    define( 'BP_PAGE_SHARING_ENABLED', false );

    // Page comments
    define( 'BP_PAGE_COMMENTS_ENABLED', true );


//
//  COMMENTS
//

    // Global post comments
    define( 'BP_COMMENTS_ENABLED', true );

    // Comments allowed tags/attributes
    define( 'BP_COMMENTS_ALLOWED_TAGS_AND_ATTRS', [
        'b'    => [],
        'i'    => [],
        'ol'   => [],
        'ul'   => [],
        'li'   => [],
        'code' => []
    ]);

    // Auto-link the URL's posted in comments
    define( 'BP_COMMENTS_AUTO_LINK_URLS_ENABLED', false );

    // Gravatar support
    define( 'BP_COMMENT_GRAVATAR_ENABLED', true );

    // Link to the comment author's provided website
    define( 'BP_COMMENT_AUTHOR_WEBSITE_LINK_ENABLED', true );

    // Input for the comment author's website
    // - TODO: block on POST (can be posted if added input field back in)
    define( 'BP_COMMENT_AUTHOR_WEBSITE_INPUT_ENABLED', true );


//
//  SHARING
//

    // Global sharing enable (affects page and post sharing).
    define( 'BP_SHARING_ENABLED', true );

    // Social sharing service registry.
    //
    // To add, remove, reorder, recolor, or disable a sharing option, edit this
    // array. Colors are emitted as scoped CSS custom properties on each link,
    // keeping platform identity out of Sass while leaving layout/focus/hover
    // behavior in assets/sass/parent_theme/posts/social_sharing.scss.
    //
    // Supported types:
    // - link   : standard external share URL; supports URL tokens below.
    // - email  : mailto URL; supports URL tokens below.
    // - copy   : JavaScript copy-link action; no URL template needed.
    // - native : JavaScript Web Share API action; no URL template needed.
    //
    // URL tokens available in templates:
    // - {url}, {title}, {excerpt}, {image}, {site_name}
    // - {title_url}         : encoded "Title URL"
    // - {title_newline_url} : encoded "Title\nURL"
    define( 'BP_SHARING_SERVICES', [
        'native' => [
            'enabled'     => true,
            'type'        => 'native',
            'label'       => 'Native Share',
            'share_label' => 'Share this post',
            'icon'        => 'bi bi-share',
            'color'       => '#343a40',
            'hover_color' => '#212529',
            'text_color'  => '#ffffff',
        ],

        'copy_link' => [
            'enabled'       => true,
            'type'          => 'copy',
            'label'         => 'Copy Link',
            'share_label'   => 'Copy link',
            'success_label' => 'Link copied',
            'icon'          => 'bi bi-link-45deg',
            'color'         => '#6c757d',
            'hover_color'   => '#495057',
            'text_color'    => '#ffffff',
        ],

        'x' => [
            'enabled'     => true,
            'type'        => 'link',
            'label'       => 'X',
            'share_label' => 'Share on X',
            'icon'        => 'bi bi-twitter-x',
            'url'         => 'https://x.com/intent/post?text={title_url}',
            'color'       => '#000000',
            'hover_color' => '#333333',
            'text_color'  => '#ffffff',
        ],

        'facebook' => [
            'enabled'     => true,
            'type'        => 'link',
            'label'       => 'Facebook',
            'share_label' => 'Share on Facebook',
            'icon'        => 'bi bi-facebook',
            'url'         => 'https://www.facebook.com/sharer/sharer.php?u={url}',
            'color'       => '#1877f2',
            'hover_color' => '#0f5fca',
            'text_color'  => '#ffffff',
        ],

        'linkedin' => [
            'enabled'     => true,
            'type'        => 'link',
            'label'       => 'LinkedIn',
            'share_label' => 'Share on LinkedIn',
            'icon'        => 'bi bi-linkedin',
            'url'         => 'https://www.linkedin.com/sharing/share-offsite/?url={url}',
            'color'       => '#0a66c2',
            'hover_color' => '#004182',
            'text_color'  => '#ffffff',
        ],

        'reddit' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'Reddit',
            'share_label' => 'Share on Reddit',
            'icon'        => 'bi bi-reddit',
            'url'         => 'https://www.reddit.com/submit?url={url}&title={title}',
            'color'       => '#ff4500',
            'hover_color' => '#d93a00',
            'text_color'  => '#ffffff',
        ],

        'bluesky' => [
            'enabled'     => true,
            'type'        => 'link',
            'label'       => 'Bluesky',
            'share_label' => 'Share on Bluesky',
            'icon'        => 'bi bi-bluesky',
            'url'         => 'https://bsky.app/intent/compose?text={title_url}',
            'color'       => '#1185fe',
            'hover_color' => '#006edc',
            'text_color'  => '#ffffff',
        ],

        'threads' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'Threads',
            'share_label' => 'Share on Threads',
            'icon'        => 'bi bi-threads',
            'url'         => 'https://www.threads.com/intent/post?text={title_url}',
            'color'       => '#000000',
            'hover_color' => '#333333',
            'text_color'  => '#ffffff',
        ],

        'pinterest' => [
            'enabled'        => false,
            'type'           => 'link',
            'label'          => 'Pinterest',
            'share_label'    => 'Share on Pinterest',
            'icon'           => 'bi bi-pinterest',
            'url'            => 'https://pinterest.com/pin/create/link/?url={url}&media={image}&description={title}',
            'requires_image' => true,
            'color'          => '#bd081c',
            'hover_color'    => '#9f0718',
            'text_color'     => '#ffffff',
        ],

        'email' => [
            'enabled'     => true,
            'type'        => 'email',
            'label'       => 'Email',
            'share_label' => 'Share via Email',
            'icon'        => 'bi bi-envelope-open',
            'url'         => 'mailto:?subject={title}&body={title_newline_url}',
            'color'       => '#495057',
            'hover_color' => '#343a40',
            'text_color'  => '#ffffff',
        ],

        'whatsapp' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'WhatsApp',
            'share_label' => 'Share on WhatsApp',
            'icon'        => 'bi bi-whatsapp',
            'url'         => 'https://wa.me/?text={title_url}',
            'color'       => '#25d366',
            'hover_color' => '#1da851',
            'text_color'  => '#ffffff',
        ],

        'telegram' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'Telegram',
            'share_label' => 'Share on Telegram',
            'icon'        => 'bi bi-telegram',
            'url'         => 'https://t.me/share/url?url={url}&text={title}',
            'color'       => '#26a5e4',
            'hover_color' => '#168acd',
            'text_color'  => '#ffffff',
        ],

        'mastodon' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'Mastodon',
            'share_label' => 'Share on Mastodon',
            'icon'        => 'bi bi-mastodon',
            'url'         => 'https://mastodon.social/share?text={title_url}',
            'color'       => '#6364ff',
            'hover_color' => '#4e4fd7',
            'text_color'  => '#ffffff',
        ],

        'hackernews' => [
            'enabled'     => false,
            'type'        => 'link',
            'label'       => 'Hacker News',
            'share_label' => 'Share on Hacker News',
            'icon'        => 'bi bi-lightning-charge-fill',
            'url'         => 'https://news.ycombinator.com/submitlink?u={url}&t={title}',
            'color'       => '#ff6600',
            'hover_color' => '#d95700',
            'text_color'  => '#ffffff',
        ],
    ] );


// Global define BP configuration as set
define( 'BP_CONFIG_SET', true );
