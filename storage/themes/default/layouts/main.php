<!DOCTYPE html>
<html lang="<?php echo \Core\Localization::locale() ?>"<?php echo \Core\Localization::get('rtl') ? 'dir="rtl"':''?>>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <?php meta() ?>

        <link rel="preconnect" href="https://www.google.com" crossorigin>
        <link rel="preconnect" href="https://www.gstatic.com" crossorigin>
        <?php $mainCssUrl = assets('frontend/css/style'.(request()->cookie('darkmode') || themeSettings::config('homestyle', 'darkmode', true) ? '-dark' : '').'.min.css').'?v=1.1'; ?>
        <link rel="preload" as="style" href="<?php echo $mainCssUrl ?>">
        <link rel="stylesheet" href="<?php echo $mainCssUrl ?>" id="stylesheet">
        <link rel="stylesheet" href="<?php echo assets('frontend/libs/fontawesome/all.min.css') ?>" media="print" onload="this.media='all'">
        <link rel="stylesheet" type="text/css" href="<?php echo assets('frontend/libs/select2/dist/css/select2.min.css') ?>" media="print" onload="this.media='all'">
        <link rel="stylesheet" type="text/css" href="<?php echo assets('frontend/libs/cookieconsent/cookieconsent.css') ?>" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="<?php echo assets('frontend/libs/fontawesome/all.min.css') ?>">
            <link rel="stylesheet" type="text/css" href="<?php echo assets('frontend/libs/select2/dist/css/select2.min.css') ?>">
            <link rel="stylesheet" type="text/css" href="<?php echo assets('frontend/libs/cookieconsent/cookieconsent.css') ?>">
        </noscript>
        <?php if(\Core\Localization::get('rtl')): ?>
            <link rel="stylesheet" href="<?php echo assets('frontend/css/rtl.css') ?>" id="stylesheet">
        <?php endif ?>
        <?php if(config('font') && !config('cookieconsent')->enabled): ?>
            <link href="https://fonts.googleapis.com/css2?family=<?php echo str_replace(' ', '+', config('font')) ?>:wght@300;400;600" rel="stylesheet">
            <style>body{font-family:'<?php echo config('font') ?>' !important}</style>
        <?php endif ?>
        <script>
            var appurl = '<?php echo url() ?>';
        </script>
        <?php echo html_entity_decode(config('customheader')) ?>
        <?php block('header') ?>
        <style>
            #header-main {
                position: relative;
                background-color: #ffffff !important;
                border-bottom: 1px solid rgba(15, 23, 42, 0.08);
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
                z-index: 1030;
            }
            #header-main #navbar-main {
                background-color: #ffffff !important;
                padding-top: 0.65rem;
                padding-bottom: 0.65rem;
            }
            #navbar-main .navbar-brand {
                display: inline-flex;
                align-items: center;
                flex-shrink: 0;
                padding-top: 0.25rem;
                padding-bottom: 0.25rem;
            }
            #navbar-main .navbar-brand img,
            #navbar-logo {
                height: auto !important;
                max-height: 48px !important;
                width: auto !important;
                max-width: 240px !important;
                object-fit: contain;
                display: block;
            }
            @media (max-width: 991.98px) {
                #navbar-main .suman-mob-actions {
                    visibility: visible !important;
                    margin-left: auto;
                }
                #navbar-main .suman-mob-dash-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    background: linear-gradient(135deg, #0088ff, #0066cc);
                    color: #ffffff;
                    font-size: 0.82rem;
                    font-weight: 600;
                    padding: 0.45rem 0.85rem;
                    border-radius: 0.5rem;
                    text-decoration: none;
                    white-space: nowrap;
                    box-shadow: 0 2px 6px rgba(0, 136, 255, 0.28);
                }
                #navbar-main .navbar-toggler {
                    visibility: visible !important;
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 0.5rem;
                    padding: 0.38rem 0.52rem;
                }
                html.suman-drawer-open,
                body.suman-drawer-open {
                    overflow: hidden !important;
                    overflow-y: hidden !important;
                    height: 100% !important;
                    overscroll-behavior: none !important;
                    touch-action: none !important;
                }
                #navbar-main .navbar-collapse-overlay {
                    overscroll-behavior: contain;
                    -webkit-overflow-scrolling: touch;
                    touch-action: pan-y;
                    position: fixed !important;
                    top: 0 !important;
                    right: 0 !important;
                    left: auto !important;
                    bottom: 0 !important;
                    width: min(85vw, 340px) !important;
                    height: 100vh !important;
                    height: 100dvh !important;
                    max-height: 100dvh !important;
                    margin: 0 !important;
                    padding: 1.25rem 1.25rem 2rem !important;
                    background: #ffffff !important;
                    border-radius: 0 !important;
                    border-left: 1px solid rgba(15, 23, 42, 0.08) !important;
                    box-shadow: -16px 0 48px rgba(15, 23, 42, 0.16) !important;
                    overflow-y: auto !important;
                    z-index: 1060 !important;
                    transform: translateX(105%) !important;
                    opacity: 0;
                    pointer-events: none;
                    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease !important;
                }
                #navbar-main .navbar-collapse-overlay.show,
                #navbar-main .navbar-collapse-overlay.collapsing {
                    transform: translateX(0) !important;
                    opacity: 1 !important;
                    pointer-events: auto !important;
                    height: 100dvh !important;
                }
                #navbar-main #navbar-main-collapse .navbar-toggler {
                    background: #f8fafc !important;
                    border: 1px solid #e2e8f0 !important;
                    border-radius: 0.5rem !important;
                    width: 36px;
                    height: 36px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    padding: 0 !important;
                    margin-left: auto;
                    color: #334155 !important;
                }
                #navbar-main #navbar-main-collapse .navbar-nav {
                    padding-top: 0.5rem;
                    gap: 0.25rem;
                }
                #navbar-main #navbar-main-collapse .navbar-nav .nav-link {
                    padding: 0.6rem 0.75rem !important;
                    border-radius: 0.5rem;
                }
                #navbar-main #navbar-main-collapse .dropdown-menu {
                    border: 0 !important;
                    border-radius: 0 !important;
                    background: transparent !important;
                    background-image: none !important;
                    box-shadow: none !important;
                    animation: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }
                #navbar-main #navbar-main-collapse .dropdown-body,
                #navbar-main #navbar-main-collapse .dropdown-body-right {
                    background: transparent !important;
                    padding: 0.35rem 0.5rem !important;
                }
                #navbar-main #navbar-main-collapse .dropdown-header {
                    padding-left: 0.25rem;
                    font-size: 0.75rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    color: #0066ff;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-actions {
                    visibility: visible !important;
                    margin-top: 1.5rem;
                    padding-top: 1.25rem;
                    border-top: 1px solid #e2e8f0;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-btn-row {
                    display: flex;
                    gap: 0.65rem;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-btn-col {
                    display: flex;
                    flex-direction: column;
                    gap: 0.6rem;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-btn {
                    flex: 1;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.45rem;
                    font-size: 0.88rem;
                    font-weight: 600;
                    padding: 0.65rem 1rem;
                    border-radius: 0.55rem;
                    text-decoration: none;
                    white-space: nowrap;
                    transition: transform 0.15s ease, box-shadow 0.15s ease;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-btn-primary {
                    background: linear-gradient(135deg, #0088ff, #0066cc);
                    color: #ffffff;
                    box-shadow: 0 3px 10px rgba(0, 102, 255, 0.26);
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-btn-secondary {
                    background: #f8fafc;
                    color: #0f172a;
                    border: 1px solid #cbd5e1;
                }
                #navbar-main #navbar-main-collapse .suman-mob-drawer-logout {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.4rem;
                    font-size: 0.84rem;
                    font-weight: 600;
                    color: #dc2626;
                    padding: 0.45rem;
                    text-decoration: none;
                }
                #navbar-main #navbar-main-collapse .dropdown-menu-xl .list-group-item {
                    padding: 0.45rem 0.25rem !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    transform: none !important;
                    background: transparent !important;
                }
                #navbar-main #navbar-main-collapse .dropdown-menu-xl .list-group-item::before,
                #navbar-main #navbar-main-collapse .dropdown-menu-xl .list-group-item a.h6::after {
                    display: none !important;
                }
                #navbar-main #navbar-main-collapse .dropdown-menu-xl .list-group-item .media > span.h6 {
                    width: auto;
                    height: auto;
                    background: transparent !important;
                    color: #0f172a !important;
                    box-shadow: none !important;
                    transform: none !important;
                    margin-right: 0.5rem;
                }
            }
            @media (max-width: 575.98px) {
                #navbar-main .navbar-brand img,
                #navbar-logo {
                    max-height: 36px !important;
                    max-width: 165px !important;
                }
            }
            #navbar-main .navbar-nav .nav-link {
                font-weight: 600;
                font-size: 0.9375rem;
                letter-spacing: -0.01em;
                color: #1e293b !important;
                padding: 0.5rem 0.9rem !important;
                border-radius: 0.5rem;
                transition: color 0.15s ease, background-color 0.15s ease;
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
            }
            #navbar-main .navbar-nav .nav-link:hover,
            #navbar-main .navbar-nav .nav-link:focus,
            #navbar-main .navbar-nav .show > .nav-link {
                color: #0066cc !important;
                background-color: rgba(0, 136, 255, 0.08);
            }
            #navbar-main .navbar-nav .btn-success {
                font-weight: 600;
                font-size: 0.9rem;
                padding: 0.55rem 1.2rem;
                border-radius: 0.5rem;
                box-shadow: 0 2px 6px rgba(16, 185, 129, 0.24);
                transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
            }
            #navbar-main .navbar-nav .btn-success:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(16, 185, 129, 0.32);
            }
        </style>
        <?php view('partials.navbar_styles') ?>
        <style>
            @property --suman-neon-angle {
                syntax: "<angle>";
                initial-value: 0deg;
                inherits: false;
            }
            @keyframes sumanNeonBorderSpin {
                to {
                    --suman-neon-angle: 360deg;
                }
            }
            #navbar-main .dropdown-menu {
                border: 2px solid transparent !important;
                border-radius: 0.75rem !important;
                background-image:
                    linear-gradient(#ffffff, #ffffff),
                    conic-gradient(
                        from var(--suman-neon-angle),
                        rgba(0, 136, 255, 0.14) 0deg,
                        rgba(0, 136, 255, 0.14) 215deg,
                        #0088ff 260deg,
                        #00e5ff 308deg,
                        #38bdf8 342deg,
                        rgba(0, 136, 255, 0.14) 360deg
                    );
                background-origin: border-box;
                background-clip: padding-box, border-box;
                box-shadow:
                    0 20px 44px rgba(15, 23, 42, 0.14),
                    0 0 20px rgba(0, 212, 255, 0.24);
                animation: sumanNeonBorderSpin 2.6s linear infinite;
                overflow: hidden;
            }
            @media (prefers-reduced-motion: reduce) {
                #navbar-main .dropdown-menu {
                    animation: none;
                }
            }
            #navbar-main .dropdown-menu-xl .bg-dropdown-secondary {
                background-color: #f8fafc !important;
            }
            #navbar-main .dropdown-menu-xl .list-group-item {
                position: relative;
                border-radius: 0.625rem;
                padding: 0.7rem 0.9rem !important;
                margin: 0.2rem 0;
                cursor: pointer;
                transition: background 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            }
            #navbar-main .dropdown-menu-xl .list-group-item::before {
                content: "";
                position: absolute;
                left: 0;
                top: 20%;
                bottom: 20%;
                width: 3px;
                border-radius: 999px;
                background: linear-gradient(180deg, #0088ff, #00e5ff);
                opacity: 0;
                transform: scaleY(0.4);
                transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            }
            #navbar-main .dropdown-menu-xl .list-group-item:hover {
                background: linear-gradient(135deg, rgba(0, 136, 255, 0.09), rgba(0, 229, 255, 0.06)) !important;
                transform: translateX(4px);
                box-shadow: inset 0 0 0 1px rgba(0, 136, 255, 0.16), 0 4px 14px rgba(0, 136, 255, 0.08);
            }
            #navbar-main .dropdown-menu-xl .list-group-item:hover::before {
                opacity: 1;
                transform: scaleY(1);
            }
            #navbar-main .dropdown-menu-xl .list-group-item a.h6 {
                color: #0f172a;
                font-weight: 600;
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                transition: color 0.18s ease;
            }
            #navbar-main .dropdown-menu-xl .list-group-item a.h6::before {
                content: "";
                position: absolute;
                inset: 0;
                z-index: 1;
            }
            #navbar-main .dropdown-menu-xl .list-group-item a.h6::after {
                content: "→";
                font-size: 0.9rem;
                color: #0088ff;
                opacity: 0;
                transform: translateX(-6px);
                transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            }
            #navbar-main .dropdown-menu-xl .list-group-item:hover a.h6 {
                color: #0066cc;
            }
            #navbar-main .dropdown-menu-xl .list-group-item:hover a.h6::after {
                opacity: 1;
                transform: translateX(0);
            }
            #navbar-main .dropdown-menu-xl .list-group-item .media > span.h6 {
                width: 34px;
                height: 34px;
                border-radius: 0.5rem;
                background: rgba(0, 136, 255, 0.08);
                color: #0066cc;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                margin-right: 0.35rem;
                transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            }
            #navbar-main .dropdown-menu-xl .list-group-item:hover .media > span.h6 {
                background: linear-gradient(135deg, #0088ff, #0ea5e9);
                color: #ffffff;
                transform: scale(1.06);
                box-shadow: 0 4px 10px rgba(0, 136, 255, 0.28);
            }
            #navbar-main .dropdown-menu-sm .dropdown-item {
                border-radius: 0.5rem;
                font-weight: 500;
                transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
            }
            #navbar-main .dropdown-menu-sm .dropdown-item:hover {
                background-color: rgba(0, 136, 255, 0.08);
                color: #0066cc;
                transform: translateX(2px);
            }
            body.suman-dark-mode #navbar-main .dropdown-menu {
                background-image:
                    linear-gradient(#0f172a, #0f172a),
                    conic-gradient(
                        from var(--suman-neon-angle),
                        rgba(56, 189, 248, 0.18) 0deg,
                        rgba(56, 189, 248, 0.18) 215deg,
                        #0088ff 260deg,
                        #00e5ff 308deg,
                        #38bdf8 342deg,
                        rgba(56, 189, 248, 0.18) 360deg
                    );
                box-shadow:
                    0 22px 50px rgba(2, 6, 23, 0.55),
                    0 0 22px rgba(0, 212, 255, 0.28);
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .bg-dropdown-secondary {
                background-color: #162033 !important;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .dropdown-header {
                color: #38bdf8;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item a.h6 {
                color: #f8fafc;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item small.text-muted {
                color: #94a3b8 !important;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item .media > span.h6 {
                background: rgba(56, 189, 248, 0.14);
                color: #38bdf8;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item:hover {
                background: linear-gradient(135deg, rgba(56, 189, 248, 0.16), rgba(0, 136, 255, 0.12)) !important;
                box-shadow: inset 0 0 0 1px rgba(56, 189, 248, 0.28), 0 6px 18px rgba(2, 6, 23, 0.35);
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item:hover a.h6,
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item a.h6::after {
                color: #38bdf8;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-xl .list-group-item:hover .media > span.h6 {
                background: linear-gradient(135deg, #0088ff, #0ea5e9);
                color: #ffffff;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-sm .dropdown-item {
                color: #e2e8f0;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-sm .dropdown-item:hover {
                background-color: rgba(56, 189, 248, 0.14);
                color: #38bdf8;
            }
            body.suman-dark-mode #navbar-main .dropdown-menu-sm .dropdown-divider {
                border-top-color: rgba(148, 163, 184, 0.18);
            }
        </style>
    </head>
    <body<?php echo request()->cookie('darkmode') ? ' class="suman-dark-mode"' : '' ?>>
        <header id="header-main">
            <?php if(\Helpers\App::loggedAs()): ?>
                <div class="alert alert-success mb-0 text-right p-2 rounded-0 d-block">
                    <?php ee('You are logged in as another user') ?>
                    <a href="<?php echo route('return') ?>" class="btn btn-light ml-2 btn-xs"><?php ee('Return to my account') ?></a>
                </div>
            <?php endif ?>
            <nav class="navbar navbar-main navbar-expand-lg navbar-light bg-white" id="navbar-main">
                <div class="container border-0">
                    <a class="navbar-brand" href="<?php echo route('home') ?>" title="<?php echo config('title') ?>">
                        <?php if(config('logo')): ?>
                            <img alt="<?php echo config('title') ?>" src="<?php echo uploads(config('logo')) ?>" id="navbar-logo" width="232" height="48" decoding="async" fetchpriority="high">
                        <?php else: ?>
                            <h1 class="h5 mt-2 text-dark"><?php echo config('title') ?></h1>
                        <?php endif ?>
                    </a>
                    <div class="d-flex align-items-center d-lg-none suman-mob-actions" style="gap: 0.5rem;">
                        <?php if(\Core\Auth::logged()): ?>
                            <a href="<?php echo route('dashboard') ?>" class="suman-mob-dash-btn">
                                <i data-feather="layout" style="width:14px;height:14px;"></i>
                                <span><?php ee('Dashboard') ?></span>
                            </a>
                        <?php endif ?>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-main-collapse" aria-controls="navbar-main-collapse" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse navbar-collapse-overlay" id="navbar-main-collapse">
                        <div class="position-relative">
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-main-collapse" aria-controls="navbar-main-collapse" aria-expanded="false" aria-label="Toggle navigation">
                                <i data-feather="x"></i>
                            </button>
                        </div>
                        <?php view('partials.main_menu') ?>
                    </div>
                </div>
            </nav>
        </header>

        <?php section() ?>

        <?php view('partials.footer') ?>

        <script src="<?php echo assets('bundle.pack.js') ?>"></script>
        <script src="<?php echo assets('frontend/libs/feather-icons/dist/feather.min.js') ?>"></script>
        <?php if(config('cookieconsent')->enabled): ?>
            <script id="cookieconsent-script" src="<?php echo assets('frontend/libs/cookieconsent/cookieconsent.js') ?>"></script>
        <?php endif ?>
        <?php block('footer') ?>
        <script type="text/javascript">
            var lang = <?php echo json_encode([
                "error" => e('Please enter a valid URL.'),
                "couponinvalid" => e("The coupon enter is not valid"),
                "minurl" => e("You must select at least 1 url."),
                "minsearch" => e("Keyword must be more than 3 characters!"),
                "nodata" => e("No data is available for this request."),
                "datepicker" => [
                    '7d' => 'Last 7 Days',
                    '3d' => 'Last 30 Days',
                    'tm' => 'This Month',
                    'lm' => 'Last Month',
                ],
                'cookie' => [
                    'title' => e('Cookie Preferences'),
                    'description' => !empty(config('cookieconsent')->message) ? e(config('cookieconsent')->message) : e('This website uses essential cookies to ensure its proper operation and tracking cookies to understand how you interact with it. You have the option to choose which one to allow.'),
                    'button' => ' <button type="button" data-cc="c-settings" class="cc-link" aria-haspopup="dialog">'.e('Let me choose').'</button>',
                    'accept_all' => e('Accept All'),
                    'accept_necessary' => e('Accept Necessary'),
                    'close' => e('Close'),
                    'save' => e('Save Settings'),
                    'necessary' => [
                        'title' => e('Strictly Necessary Cookies'),
                        'description' => e('These cookies are required for the correct functioning of our service and without these cookies you will not be able to use our product.')
                    ],
                    'analytics' => [
                        'title' => e('Targeting and Analytics'),
                        'description' => e('Providers such as Google use these cookies to measure and provide us with analytics on how you interact with our website. All of the data is anonymized and cannot be used to identify you.')
                    ],
                    'ads' => [
                        'title' => e('Advertisement'),
                        'description' => e('These cookies are set by our advertisers so they can provide you with relevant ads.')
                    ],
                    'extra' => [
                        'title' => e('Additional Functionality'),
                        'description' => e('We use various providers to enhance our products and they may or may not set cookies. Enhancement can include Content Delivery Networks, Google Fonts, etc')
                    ],
                    'privacy' => [
                        'title' => e('Privacy Policy'),
                        'description' => e('You can view our privacy policy').' <a target="_blank" class="cc-link" href="'.(!empty(config('cookieconsent')->link) ? config('cookieconsent')->link : route('page', ['privacy'])).'">'.e('here').'</a>. '.e('If you have any questions, please do not hesitate to').' <a href="'.route('contact').'" target="_blank" class="cc-link">'.e('Contact us').'</a>'
                    ]
                ]
                ]) ?>
        </script>
        <script>
            feather.replace({
                'width': '1em',
                'height': '1em'
            })
        </script>
        <script src="<?php echo assets('frontend/js/app.min.js') ?>?v=1.2"></script>
        <script src="<?php echo assets('server.min.js') ?>?v=1.2"></script>
        <script>
            (function () {
                var navCollapse = document.getElementById('navbar-main-collapse');
                if (!navCollapse) return;
                var savedScrollY = 0;
                var isLocked = false;
                function blockBackgroundScroll(e) {
                    if (!isLocked) return;
                    if (!navCollapse.contains(e.target)) {
                        e.preventDefault();
                    }
                }
                function lockScroll() {
                    if (!isLocked) {
                        savedScrollY = window.scrollY || window.pageYOffset || 0;
                        isLocked = true;
                        document.documentElement.classList.add('suman-drawer-open');
                        document.body.classList.add('suman-drawer-open');
                        document.body.style.position = 'fixed';
                        document.body.style.top = '-' + savedScrollY + 'px';
                        document.body.style.left = '0';
                        document.body.style.right = '0';
                        document.body.style.width = '100%';
                    }
                }
                function unlockScroll() {
                    if (!isLocked) return;
                    isLocked = false;
                    document.documentElement.classList.remove('suman-drawer-open');
                    document.body.classList.remove('suman-drawer-open');
                    document.body.style.position = '';
                    document.body.style.top = '';
                    document.body.style.left = '';
                    document.body.style.right = '';
                    document.body.style.width = '';
                    window.scrollTo(0, savedScrollY);
                }
                document.addEventListener('wheel', blockBackgroundScroll, { passive: false });
                document.addEventListener('touchmove', blockBackgroundScroll, { passive: false });
                if (window.jQuery) {
                    window.jQuery(navCollapse)
                        .on('show.bs.collapse shown.bs.collapse', lockScroll)
                        .on('hide.bs.collapse hidden.bs.collapse', unlockScroll);
                }
                window.addEventListener('resize', function () {
                    if (window.innerWidth >= 992) unlockScroll();
                });
            })();
        </script>
        <?php echo html_entity_decode(config('customfooter')) ?>
        <?php if(!empty(config('analytic'))): ?>
			<script<?php echo \Helpers\App::cookieConsent('analytics') ?>async src='https://www.googletagmanager.com/gtag/js?id=<?php echo config('analytic') ?>'></script>
            <script<?php echo \Helpers\App::cookieConsent('analytics') ?>>window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js', new Date());gtag('config', '<?php echo config('analytic') ?>');</script>
		<?php endif ?>
        <?php if(config('font') && config('cookieconsent')->enabled): ?>            
            <script<?php echo \Helpers\App::cookieConsent('extra') ?>>
                $('head').append('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=<?php echo str_replace(' ', '+', config('font')) ?>:wght@300;400;600;900">').append('<style>body{font-family:\'<?php echo config('font') ?>\' !important}</style>');
            </script>
        <?php endif ?>
    </body>

</html>