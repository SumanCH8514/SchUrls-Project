<!DOCTYPE html>
<html lang="<?php echo \Core\Localization::locale() ?>"<?php echo \Core\Localization::get('rtl')? 'dir="rtl"':''?><?php echo request()->cookie('darkmode') || \Helpers\App::themeConfig('homestyle', 'darkmode', true) ? 'data-scheme="dark" class="c_darkmode"' : '' ?>>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <?php meta() ?>

        <link href="<?php echo assets('backend/css/app.css') ?>?v=1.1" rel="stylesheet">
        <link href="<?php echo assets('frontend/libs/select2/dist/css/select2.min.css') ?>" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo assets('frontend/libs/fontawesome/all.min.css') ?>">
        <link href="<?php echo assets('backend/css/style.min.css') ?>?v=1.5" rel="stylesheet">
        <?php if(config('font')): ?>            
            <link href="https://fonts.googleapis.com/css2?family=<?php echo str_replace(' ', '+', config('font')) ?>:wght@300;400;600&display=swap" rel="stylesheet">
            <style>body{font-family:'<?php echo config('font') ?>' !important}</style>
        <?php endif ?>
        <?php if(\Core\Localization::get('rtl')): ?>
            <link rel="stylesheet" href="<?php echo assets('frontend/css/rtl.css') ?>" id="stylesheet">
        <?php endif ?>
        <?php echo html_entity_decode(config('customheader')) ?>
        <?php block('header') ?>
        <script>
            var appurl = '<?php echo config('url') ?>/';
        </script>
    </head>
    <body<?php echo request()->cookie('darkmode') || \Helpers\App::themeConfig('homestyle', 'darkmode', true) ? ' class="dark"' : '' ?>>
        <?php $user = \Core\Auth::user() ?>
        <?php if(\Helpers\App::loggedAs()): ?>
            <div class="alert alert-success mb-0 text-end p-2 rounded-0 d-block">
                <?php ee('You are logged in as another user') ?>
                <a href="<?php echo route('return') ?>" class="btn btn-light ms-2 btn-sm"><?php ee('Return to my account') ?></a>
            </div>
        <?php endif ?>
        <div class="wrapper">
            <nav id="sidebar" class="sidebar">
                <div class="sidebar-content js-simplebar">
                    <a class="sidebar-brand d-flex align-items-center justify-content-between" href="<?php echo route('home') ?>" style="gap: 0.5rem;">
                        <?php if (config('logo')): ?>
                            <img alt="<?php echo config('title') ?>" src="<?php echo uploads(config('logo')) ?>" class="img-responsive" style="height: auto; max-height: 42px; width: auto; max-width: 175px; object-fit: contain;">
                            <?php if(config('altlogo')): ?>
                                <img alt="<?php echo config('title') ?>" src="<?php echo uploads(config('altlogo')) ?>" class="img-responsive d-none" style="height: auto; max-height: 42px; width: auto; max-width: 175px; object-fit: contain;">
                            <?php endif ?>
                        <?php else: ?>
                            <span class="align-middle"><?php echo config('title') ?></span>
                        <?php endif ?>
                        <?php if($user->team()): ?>
                            <small class="badge bg-primary fs-6 ms-1 flex-shrink-0"><?php ee('Teams') ?></small>
                        <?php endif ?>                        
                    </a> 
                    <div class="position-relative">
                        <?php view('partials.sidebar_menu', ['user' => \Models\User::first($user->refresh()->rID())]) ?>
                    </div>
                </div>
            </nav>

            <div class="main">
                <nav class="navbar navbar-expand navbar-light navbar-bg">
                    <?php view('partials.topbar_menu', compact('user')) ?>
                </nav>

                <main class="content">
                    <div class="container-fluid p-0">
                        <?php \Helpers\App::ads('resp') ?>
                        <?php message() ?>
                        <?php section() ?>
                    </div>
                </main>
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row text-muted align-items-center text-center text-sm-start">
                            <div class="col-sm-6 text-center text-sm-start">
                                <p class="mb-0">
                                    <?php echo date('Y') ?> &copy; <a href="<?php echo route('home') ?>" class="text-muted"><strong><?php echo config('title') ?></strong></a>
                                </p>
                            </div>
                            <div class="col-sm-6 text-center text-sm-end mt-1 mt-sm-0">
                                <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                        <span><?php ee('Designed & Developed by') ?> <a href="https://sumanonline.com/" target="_blank" rel="noopener noreferrer" class="text-muted fw-bold"><strong>SumanOnline.Com</strong></a></span>
                                    </li>
                                    <?php if($langs = \Helpers\App::langs()): ?>
                                        <li class="list-inline-item dropup ms-2">
                                            <a class="text-muted" data-bs-toggle="dropdown" href="#"><i data-feather="globe" class="me-1"></i> <?php echo strtoupper(\Core\Localization::locale()) ?></a>
                                            <ul class="dropdown-menu">
                                                <?php foreach($langs  as $lang): ?>
                                                    <li><a class="dropdown-item" href="<?php echo url($lang['code'].'/user') ?>"><?php echo $lang['name'] ?></a></li>
                                                <?php endforeach ?>
                                            </ul>
                                        </li>
                                    <?php endif ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <?php view('partials.shortenermodal') ?>
        <script src="<?php echo assets('backend/js/app.js') ?>"></script>
        <script src="<?php echo assets('frontend/libs/jquery/dist/jquery.min.js') ?>"></script>
        <script src="<?php echo assets('frontend/libs/select2/dist/js/select2.min.js') ?>"></script>    
        <script src="<?php echo assets('frontend/libs/bootstrap-notify/bootstrap-notify.min.js') ?>"></script>                         
        <script src="<?php echo assets('frontend/libs/clipboard/dist/clipboard.min.js') ?>"></script>                         
        <?php block('footer') ?>
        <script type="text/javascript">
            var lang = <?php echo json_encode([
                "error" => e('Please enter a valid URL.'),
                "imageerror" => e('The selected image is not valid. Please select a jpg or png with a maximum size of 1mb'),
                "del" => "Delete",
                "continue"  =>  e("Continue"),
                "cookie" => e("This website uses cookies to ensure you get the best experience on our website."),
                "cookieok" => e("Got it!"),
                "cookiemore" => e("Learn more"),
                "couponinvalid" => e("The coupon enter is not valid"),
                "minurl" => e("You must select at least 1 url."),
                "minsearch" => e("Keyword must be more than 3 characters!"),
                "nodata" => e("No data is available for this request."),
                "modal" => [
                    "title" => e("Are you sure you want to proceed?"),
                    "proceed" => e("Proceed"),
                    "cancel" => e("Cancel"),
                    "close" => e("Close"),
                    "content" => e("Note that this action is permanent. Once you click proceed, you <strong>may not undo</strong> this. Click anywhere outside this modal or click <a href='#close' class='close-modal'>close</a> to close this.")
                ]]) ?>
        </script> 
        <script src="<?php echo assets('custom.min.js') ?>?v=1.5"></script>
        <script src="<?php echo assets('server.min.js') ?>?v=1.3"></script>
        <script>
            (function () {
                var qrWrap = document.getElementById('qr-preview');
                var previewTarget = document.getElementById('return-ajax');
                if (!qrWrap || !previewTarget || !window.jQuery) return;
                var $ = window.jQuery;
                var form = qrWrap.closest('form');
                if (!form) return;
                var previewBtn = form.querySelector('[data-trigger="preview"]');
                var previewUrl = qrWrap.getAttribute('data-preview-url') || (previewBtn ? previewBtn.getAttribute('data-url') : '');
                if (!previewUrl) return;

                var cardBody = previewTarget.parentElement;
                if (cardBody) {
                    cardBody.style.position = 'relative';
                }
                var statusBadge = document.createElement('span');
                statusBadge.className = 'badge bg-primary';
                statusBadge.textContent = 'Updating...';
                statusBadge.style.cssText = 'position:absolute;top:12px;right:12px;z-index:5;opacity:0;pointer-events:none;transition:opacity 0.15s ease;';
                if (cardBody) {
                    cardBody.appendChild(statusBadge);
                }

                var debounceTimer = null;
                var activeXhr = null;

                function runLivePreview() {
                    if (activeXhr && activeXhr.readyState !== 4) {
                        activeXhr.abort();
                    }
                    var data = new FormData(form);
                    previewTarget.style.transition = 'opacity 0.15s ease';
                    previewTarget.style.opacity = '0.55';
                    statusBadge.style.opacity = '1';

                    activeXhr = $.ajax({
                        type: 'POST',
                        url: previewUrl,
                        data: data,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            if (response) {
                                $(previewTarget).html(response);
                            }
                        },
                        complete: function (xhr, status) {
                            if (status !== 'abort') {
                                previewTarget.style.opacity = '1';
                                statusBadge.style.opacity = '0';
                            }
                        }
                    });
                }

                function schedulePreview(delay) {
                    if (debounceTimer) clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(runLivePreview, delay);
                }

                $(form).on('input', 'input[type="text"], input[type="url"], input[type="email"], input[type="tel"], input[type="number"], input[type="range"], textarea', function () {
                    schedulePreview(280);
                });

                $(form).on('change', 'select, input[type="radio"], input[type="checkbox"], input[type="file"], input[type="color"], input[type="hidden"]', function () {
                    schedulePreview(90);
                });

                $(form).on('change.spectrum hide.spectrum', 'input', function () {
                    schedulePreview(90);
                });

                $(form).on('click', '[data-trigger="switcher"]', function () {
                    schedulePreview(120);
                });

                if (previewBtn) {
                    $(previewBtn).off('click').on('click', function (e) {
                        e.preventDefault();
                        schedulePreview(0);
                    });
                }
            })();
        </script>
        <?php echo html_entity_decode(config('customfooter')) ?>
    </body>
</html>