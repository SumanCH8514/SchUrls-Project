<section class="slice suman-hero-section" <?php echo themeSettings::config('homecolor') ?>>
    <style>
        .suman-hero-section {
            background: linear-gradient(180deg, #f3f7ff 0%, #f8faff 65%, #ffffff 100%) !important;
            padding-top: 3.5rem !important;
            padding-bottom: 0 !important;
            overflow-x: hidden;
        }
        .suman-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #eaf1ff;
            border: 1px solid #d5e3ff;
            color: #0f172a;
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }
        .suman-hero-title {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: #0b1224;
            margin-bottom: 1rem;
        }
        .suman-hero-title-accent {
            color: #0066ff;
            display: block;
        }
        .suman-hero-subtitle {
            font-size: 1.02rem;
            line-height: 1.6;
            color: #475569;
            max-width: 520px;
            margin-bottom: 1.5rem;
        }
        .suman-hero-form {
            margin-top: 0 !important;
            max-width: 620px;
            width: 100%;
        }
        .suman-hero-form .input-group {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 0.4rem;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            align-items: center;
            flex-wrap: nowrap;
        }
        .suman-hero-input-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            padding-left: 0.65rem;
            padding-right: 0.25rem;
            flex-shrink: 0;
        }
        .suman-hero-form #url {
            border: 0 !important;
            box-shadow: none !important;
            background: transparent !important;
            font-size: 0.94rem;
            color: #0f172a;
            padding: 0.6rem 0.6rem;
            height: auto;
            min-width: 0;
        }
        .suman-hero-form #url::placeholder {
            color: #94a3b8;
        }
        .suman-hero-form .input-group-append .btn-success {
            background: #0066ff !important;
            border-color: #0066ff !important;
            color: #ffffff !important;
            border-radius: 0.6rem !important;
            font-size: 0.92rem;
            font-weight: 600;
            padding: 0.68rem 1.35rem;
            box-shadow: 0 3px 10px rgba(0, 102, 255, 0.28);
            transition: background-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }
        .suman-hero-form .input-group-append .btn-success:hover {
            background: #0052cc !important;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(0, 102, 255, 0.35);
        }
        .suman-adv-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #f1f5f9 !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
            border-radius: 0.55rem !important;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.48rem 0.9rem;
            margin-top: 0.25rem;
            text-decoration: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .suman-adv-btn:hover {
            background: #e2e8f0 !important;
        }
        .suman-adv-btn[aria-expanded="true"] .suman-adv-chevron {
            transform: rotate(180deg);
        }
        .suman-adv-chevron {
            transition: transform 0.22s ease;
        }
        .suman-hero-form #advanced .control-label {
            color: #334155 !important;
            font-weight: 600;
            font-size: 0.82rem;
        }
        .suman-hero-form #advanced .form-control {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.6rem;
            color: #0f172a;
            font-size: 0.88rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .suman-hero-form #advanced .form-control:focus {
            border-color: #0066ff;
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.12);
        }
        .suman-hero-section #output-result {
            background: #ffffff;
            border-color: #cbd5e1 !important;
            max-width: 620px;
        }
        .suman-hero-section #output-result p {
            color: #0f172a !important;
        }
        .suman-hero-visual {
            position: relative;
            padding: 1rem 0.5rem 2rem;
            margin-top: 2.75rem;
        }
        .suman-hero-visual-glow {
            position: absolute;
            width: 280px;
            height: 280px;
            right: 4%;
            top: -10px;
            background: radial-gradient(circle, rgba(0, 102, 255, 0.16) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .suman-hero-browser {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1rem 1.25rem 1.5rem;
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.09);
            max-width: 340px;
            margin: 0 auto;
        }
        .suman-hero-browser-dots {
            display: flex;
            gap: 6px;
            margin-bottom: 1.25rem;
        }
        .suman-hero-browser-dots span {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }
        .suman-hero-link-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.85rem;
            background: #eff6ff;
            color: #0066ff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.15rem;
        }
        .suman-hero-short-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.6rem;
            padding: 0.55rem 0.8rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: #0f172a;
            margin-right: 4.5rem;
        }
        .suman-hero-short-pill span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-width: 0;
        }
        .suman-hero-chart-card {
            position: absolute;
            right: 4%;
            bottom: 0.35rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            padding: 0.8rem 1rem;
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 74px;
        }
        .suman-hero-chart-card span {
            width: 10px;
            border-radius: 5px 5px 2px 2px;
            background: linear-gradient(180deg, #0066ff, #38bdf8);
            display: inline-block;
        }
        .suman-hero-features {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.5rem;
            padding: 2.75rem 0 2.5rem;
        }
        .suman-hero-feat {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            min-width: 0;
        }
        .suman-hero-feat-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.65rem;
            background: #eaf2ff;
            color: #0066ff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .suman-hero-feat-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0b1224;
            line-height: 1.25;
            margin-bottom: 0.25rem;
        }
        .suman-hero-feat-desc {
            font-size: 0.8rem;
            line-height: 1.45;
            color: #64748b;
            margin: 0;
        }
        .suman-hero-stats-bar {
            background: linear-gradient(135deg, #0a1633 0%, #0f214d 100%);
            padding: 1.75rem 1rem;
        }
        .suman-hero-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.25rem;
        }
        .suman-hero-stat-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        .suman-hero-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 0.6rem;
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .suman-hero-stat-num {
            font-size: 1.35rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
        }
        .suman-hero-stat-label {
            font-size: 0.8rem;
            color: #cbd5e1;
            line-height: 1.25;
        }
        .suman-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            column-gap: 2.5rem;
            align-items: start;
        }
        .suman-hero-header {
            grid-column: 1;
            grid-row: 1;
        }
        .suman-hero-form-wrap {
            grid-column: 1;
            grid-row: 2;
        }
        .suman-hero-visual-col {
            grid-column: 2;
            grid-row: 1 / span 2;
        }
        .suman-hero-arrow {
            display: none;
        }
        body.suman-dark-mode .suman-hero-section {
            background: linear-gradient(180deg, #0b1120 0%, #0f172a 65%, #111827 100%) !important;
        }
        body.suman-dark-mode .suman-hero-badge {
            background: rgba(56, 189, 248, 0.12);
            border-color: rgba(56, 189, 248, 0.28);
            color: #e2e8f0;
        }
        body.suman-dark-mode .suman-hero-title {
            color: #f8fafc;
        }
        body.suman-dark-mode .suman-hero-title-accent {
            color: #38bdf8;
        }
        body.suman-dark-mode .suman-hero-subtitle {
            color: #94a3b8;
        }
        body.suman-dark-mode .suman-hero-form .input-group {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 14px 36px rgba(2, 6, 23, 0.45);
        }
        body.suman-dark-mode .suman-hero-form #url {
            color: #f8fafc;
        }
        body.suman-dark-mode .suman-hero-form #url::placeholder {
            color: #94a3b8;
        }
        body.suman-dark-mode .suman-adv-btn {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        body.suman-dark-mode .suman-adv-btn:hover {
            background: #334155 !important;
        }
        body.suman-dark-mode .suman-hero-form #advanced .control-label {
            color: #cbd5e1 !important;
        }
        body.suman-dark-mode .suman-hero-form #advanced .form-control {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }
        body.suman-dark-mode .suman-hero-browser,
        body.suman-dark-mode .suman-hero-chart-card {
            background: #1e293b;
            border-color: #334155;
        }
        body.suman-dark-mode .suman-hero-link-icon {
            background: rgba(56, 189, 248, 0.14);
            color: #38bdf8;
        }
        body.suman-dark-mode .suman-hero-short-pill {
            background: #0f172a;
            border-color: #334155;
            color: #f8fafc;
        }
        body.suman-dark-mode .suman-hero-feat-icon {
            background: rgba(56, 189, 248, 0.14);
            color: #38bdf8;
        }
        body.suman-dark-mode .suman-hero-feat-title {
            color: #f8fafc;
        }
        body.suman-dark-mode .suman-hero-feat-desc {
            color: #94a3b8;
        }
        body.suman-dark-mode #suman-bottom-stats .suman-stat-eyebrow {
            color: #94a3b8 !important;
        }
        body.suman-dark-mode #suman-bottom-stats .suman-stat-num {
            color: #38bdf8 !important;
        }
        body.suman-dark-mode #suman-bottom-stats .suman-stat-label {
            color: #f8fafc !important;
        }
        @media (max-width: 991.98px) {
            .suman-hero-section {
                padding-top: 1.35rem !important;
            }
            .suman-hero-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .suman-hero-header {
                grid-column: 1;
                grid-row: auto;
                order: 1;
            }
            .suman-hero-visual-col {
                grid-column: 1;
                grid-row: auto;
                order: 2;
            }
            .suman-hero-form-wrap {
                grid-column: 1;
                grid-row: auto;
                order: 3;
            }
            .suman-hero-badge {
                margin-bottom: 0.75rem;
                font-size: 0.78rem;
                padding: 0.3rem 0.75rem;
            }
            .suman-hero-title {
                font-size: 1.95rem;
                margin-bottom: 0.65rem;
            }
            .suman-hero-subtitle {
                font-size: 0.9rem;
                margin-bottom: 0.65rem;
            }
            .suman-hero-visual {
                margin-top: 0.4rem;
                margin-bottom: 0.75rem;
                padding: 0.65rem 0.5rem 1.45rem;
            }
            .suman-hero-arrow {
                display: block;
                position: absolute;
                left: 6%;
                top: 42%;
                width: 34px;
                height: 44px;
                color: #3b82f6;
                pointer-events: none;
            }
            .suman-hero-browser {
                max-width: 265px;
                padding: 0.75rem 0.95rem 1.15rem;
            }
            .suman-hero-browser-dots {
                margin-bottom: 0.75rem;
            }
            .suman-hero-link-icon {
                width: 40px;
                height: 40px;
                margin-bottom: 0.75rem;
            }
            .suman-hero-short-pill {
                margin-right: 2.5rem;
                font-size: 0.78rem;
                padding: 0.42rem 0.65rem;
            }
            .suman-hero-chart-card {
                height: 58px;
                padding: 0.55rem 0.75rem;
                gap: 6px;
                right: 8%;
                bottom: 0.25rem;
            }
            .suman-hero-chart-card span {
                width: 7px;
            }
            .suman-hero-form {
                max-width: none;
            }
            .suman-hero-form .input-group {
                padding: 0.32rem;
                margin-bottom: 0.85rem !important;
            }
            .suman-hero-form #url {
                font-size: 0.85rem;
                padding: 0.5rem 0.45rem;
            }
            .suman-hero-form .input-group-append .btn-success {
                font-size: 0.86rem;
                padding: 0.58rem 1rem;
            }
            .suman-adv-wrap {
                text-align: center;
            }
            .suman-adv-btn {
                margin-top: 0;
                background: #ffffff !important;
                box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            }
            .suman-hero-features {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0;
                padding: 1.25rem 0 1.4rem;
            }
            .suman-hero-feat {
                padding: 0.85rem 0.65rem;
                gap: 0.55rem;
            }
            .suman-hero-feat:nth-child(odd) {
                border-right: 1px solid rgba(148, 163, 184, 0.16);
                padding-left: 0;
            }
            .suman-hero-feat:nth-child(even) {
                padding-right: 0;
            }
            .suman-hero-feat:nth-child(1),
            .suman-hero-feat:nth-child(2) {
                border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            }
            .suman-hero-feat-icon {
                width: 34px;
                height: 34px;
            }
            .suman-hero-feat-title {
                font-size: 0.83rem;
            }
            .suman-hero-feat-desc {
                font-size: 0.72rem;
                line-height: 1.38;
            }
            .suman-hero-stats-bar {
                padding: 1.15rem 0.5rem;
            }
            .suman-hero-stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 0;
            }
            .suman-hero-stat-item {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                gap: 0.35rem;
                padding: 0.15rem 0.25rem;
                border-right: 1px solid rgba(255, 255, 255, 0.12);
            }
            .suman-hero-stat-item:last-child {
                border-right: 0;
            }
            .suman-hero-stat-icon {
                width: 28px;
                height: 28px;
                background: transparent;
            }
            .suman-hero-stat-num {
                font-size: 1rem;
            }
            .suman-hero-stat-label {
                font-size: 0.64rem;
                line-height: 1.2;
            }
        }
        @media (max-width: 359.98px) {
            .suman-hero-title {
                font-size: 1.68rem;
            }
            .suman-hero-stat-num {
                font-size: 0.88rem;
            }
            .suman-hero-stat-label {
                font-size: 0.58rem;
            }
        }
    </style>
    <div data-offset-top="#navbar-main">
        <div class="container position-relative">
            <div class="suman-hero-grid">
                <div class="suman-hero-header">
                    <span class="suman-hero-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0066ff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span><?php ee('URL Shortener') ?></span>
                    </span>
                    <h1 class="suman-hero-title">
                        <?php ee('Shorten, Share & Track') ?>
                        <span class="suman-hero-title-accent"><?php ee('Your Links') ?></span>
                    </h1>
                    <p class="suman-hero-subtitle">
                        <?php ee('Create short, branded links, track performance, and manage everything from a single dashboard.') ?>
                    </p>
                </div>
                <div class="suman-hero-form-wrap">
                    <?php message() ?>
                    <form class="suman-hero-form" method="post" action="<?php echo route('shorten') ?>" data-trigger="shorten-form">
                        <div class="input-group input-group-lg mb-3">
                            <span class="suman-hero-input-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            </span>
                            <input type="text" class="form-control" placeholder="<?php echo e("Paste a long URL (e.g. https://example.com/very-long-link)") ?>" name="url" id="url">
                            <div class="input-group-append">
                                <button class="btn btn-warning d-none" type="button"><?php ee('Copy') ?></button>
                                <button class="btn btn-success" type="submit"><?php ee('Shorten') ?></button>
                            </div>
                        </div>
                        <?php if(!config('pro')): ?>
                            <div class="suman-adv-wrap">
                                <a href="#advanced" data-toggle="collapse" aria-expanded="false" aria-controls="advanced" class="suman-adv-btn mb-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                    <span><?php ee('Advanced Options') ?></span>
                                    <svg class="suman-adv-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                </a>
                            </div>
                            <div class="collapse row" id="advanced">
                                <div class="col-md-6 mt-3">
                                    <div class="form-group">
                                        <label for="custom" class="control-label"><?php ee('Custom') ?></label>
                                        <input type="text" class="form-control" name="custom" id="custom" placeholder="<?php echo e("Type your custom alias here")?>" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6 mt-3">
                                    <div class="form-group">
                                        <label for="pass" class="control-label"><?php ee('Password Protection') ?></label>
                                        <input type="text" class="form-control border-start-0 ps-0" name="pass" id="pass" placeholder="<?php echo e("Type your password here")?>" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                        <?php if(!\Core\Auth::logged()) { echo \Helpers\Captcha::display('shorten'); } ?>
                    </form>
                    <div id="output-result" class="border border-success p-3 rounded d-none mt-3">
                        <div class="row">
                            <div id="qr-result" class="col-md-4 p-2"></div>
                            <div id="text-result" class="col-md-8">
                                <p><?php ee('Your link has been successfully shortened. Want to more customization options?') ?></p>
                                <a href="<?php echo \Core\Auth::logged() ? route('dashboard') : route('register') ?>" class="btn btn-sm btn-primary"><?php echo \Core\Auth::logged() ? e('Open Dashboard') : e('Get started') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="suman-hero-visual-col">
                    <?php if (isset($themeconfig->hero) && !empty($themeconfig->hero)): ?>
                        <div class="position-relative">
                            <figure class="mb-0">
                                <img src="<?php echo uploads($themeconfig->hero) ?>" alt="<?php echo config("title") ?>" fetchpriority="high" decoding="async" class="img-fluid rounded-lg shadow-lg w-100">
                            </figure>
                        </div>
                    <?php else: ?>
                        <div class="suman-hero-visual">
                            <div class="suman-hero-visual-glow"></div>
                            <svg class="suman-hero-arrow" viewBox="0 0 36 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M26 42 C8 36, 4 18, 22 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M16 6 L23 7 L20 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="suman-hero-browser">
                                <div class="suman-hero-browser-dots">
                                    <span style="background:#f87171;"></span>
                                    <span style="background:#fbbf24;"></span>
                                    <span style="background:#34d399;"></span>
                                </div>
                                <div class="suman-hero-link-icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                </div>
                                <div class="suman-hero-short-pill">
                                    <span><?php echo str_replace(['https://', 'http://'], '', config('url')) ?>/abc123</span>
                                    <svg width="14" height="14" style="flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="#0066ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                </div>
                            </div>
                            <div class="suman-hero-chart-card">
                                <span style="height:16px;"></span>
                                <span style="height:28px;"></span>
                                <span style="height:22px;"></span>
                                <span style="height:40px;"></span>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
            <div class="suman-hero-features">
                <div class="suman-hero-feat">
                    <span class="suman-hero-feat-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-feat-title"><?php ee('Short Links') ?></div>
                        <p class="suman-hero-feat-desc"><?php ee('Turn long URLs into clean, shareable links.') ?></p>
                    </div>
                </div>
                <div class="suman-hero-feat">
                    <span class="suman-hero-feat-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-feat-title"><?php ee('Track Performance') ?></div>
                        <p class="suman-hero-feat-desc"><?php ee('Monitor clicks, sources, and engagement.') ?></p>
                    </div>
                </div>
                <div class="suman-hero-feat">
                    <span class="suman-hero-feat-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-feat-title"><?php ee('Custom Aliases') ?></div>
                        <p class="suman-hero-feat-desc"><?php ee('Create branded and memorable links.') ?></p>
                    </div>
                </div>
                <div class="suman-hero-feat">
                    <span class="suman-hero-feat-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-feat-title"><?php ee('Secure & Reliable') ?></div>
                        <p class="suman-hero-feat-desc"><?php ee('Fast, secure, and always available.') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="suman-hero-stats-bar">
        <div class="container">
            <div class="suman-hero-stats-grid">
                <div class="suman-hero-stat-item">
                    <span class="suman-hero-stat-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-stat-num"><?php echo isset($count->links) ? $count->links.'+' : '50K+' ?></div>
                        <div class="suman-hero-stat-label"><?php ee('Links Created') ?></div>
                    </div>
                </div>
                <div class="suman-hero-stat-item">
                    <span class="suman-hero-stat-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l7.07 16.97 2.51-7.39 7.39-2.51L3 3z"/><path d="M13 13l6 6"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-stat-num"><?php echo isset($count->clicks) ? $count->clicks.'+' : '1M+' ?></div>
                        <div class="suman-hero-stat-label"><?php ee('Total Clicks') ?></div>
                    </div>
                </div>
                <div class="suman-hero-stat-item">
                    <span class="suman-hero-stat-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-stat-num"><?php echo isset($count->users) ? $count->users.'+' : '10K+' ?></div>
                        <div class="suman-hero-stat-label"><?php ee('Active Users') ?></div>
                    </div>
                </div>
                <div class="suman-hero-stat-item">
                    <span class="suman-hero-stat-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
                    </span>
                    <div>
                        <div class="suman-hero-stat-num">99.9%</div>
                        <div class="suman-hero-stat-label"><?php ee('Uptime') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php if(config('user_history') && !\Core\Auth::logged() && $urls = \Helpers\App::userHistory()): ?>
    <section class="slice pt-md-8 pb-0 bg-section-secondary">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="card bg-section-dark">
                        <div class="card-body">
                            <h4 class="text-white mb-5"><?php ee('Your latest links') ?></h4>
                            <?php foreach($urls as $url): ?>
                                <h6><a href="<?php echo $url['url'] ?>" target="_blank" class="text-white"><?php echo $url['meta_title'] ?></a></h6>
                                <a href="<?php echo \Helpers\App::shortRoute($url['domain'], $url['alias'].$url['custom']) ?>"><?php echo \Helpers\App::shortRoute($url['domain'], $url['alias'].$url['custom']) ?></a>
                                <hr class="border-primary opacity-5">
                            <?php endforeach ?>
                            <div class="d-flex mt-5 text-white">
                                <div class="opacity-8">
                                    <?php ee('Want more options to customize the link, QR codes, branding and advanced metrics?') ?>
                                </div>
                                <div class="ml-auto">
                                    <a href="<?php echo route('register') ?>" class="btn btn-primary btn-xs"><?php ee('Get Started') ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php \Helpers\App::ads('resp') ?>
                </div>
            </div>
        </div>
    </section>
<?php endif ?>
<?php if(config('public_dir')): ?>
    <section class="slice pt-md-8 pb-0 bg-section-secondary">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="card bg-section-dark">
                        <div class="card-body">
                            <h4 class="text-white mb-5"><?php ee('Latest links') ?></h4>
                            <?php foreach(\Core\DB::url()->where('public', '1')->orderByDesc('date')->limit(15)->findArray() as $url): ?>
                                <h6><a href="<?php echo $url['url'] ?>" target="_blank" class="text-white"><?php echo $url['meta_title'] ?></a></h6>
                                <a href="<?php echo \Helpers\App::shortRoute($url['domain'], $url['alias'].$url['custom']) ?>"><?php echo \Helpers\App::shortRoute($url['domain'], $url['alias'].$url['custom']) ?></a>
                                <hr class="border-primary opacity-5">
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php \Helpers\App::ads('resp') ?>
                </div>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="slice py-5">
        <div class="container pt-6 pt-lg-8">
            <div class="mb-8 text-center">
                <h2><?php ee('One short link, infinite possibilities.') ?></h2>
                <div class="fluid-paragraph mt-3">
                    <p class="lead lh-180">
                        <?php ee('A short link is a powerful marketing tool when you use it carefully. It is not just a link but a medium between your customer and their destination. A short link allows you to collect so much data about your customers and their behaviors.') ?>
                    </p>
                </div>
            </div>
            <div class="row mx-lg-n5 mt-sm-4">
                <div class="col-md-4 px-lg-5">
                    <div class="card bg-primary hover-translate-y-n10 shadow-none border-0">
                        <div class="card-body">
                            <div class="pb-4">
                                <div class="icon bg-white rounded-circle icon-shape shadow">
                                    <i data-feather="target"></i>
                                </div>
                            </div>
                            <div class="pt-2 pb-3">
                                <h5 class="text-white"><?php ee('Smart Targeting') ?></h5>
                                <p class="text-white opacity-8 mb-0">
                                    <?php ee('Target your customers to increase your reach and redirect them to a relevant page. Add a pixel to retarget them in your social media ad campaign to capture them.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-lg-5">
                    <div class="card bg-dark hover-translate-y-n10 shadow-none border-0">
                        <div class="card-body">
                            <div class="pb-4">
                                <div class="icon bg-white rounded-circle icon-shape shadow">
                                    <i data-feather="bar-chart-2"></i>
                                </div>
                            </div>
                            <div class="pt-2 pb-3">
                                <h5 class="text-white"><?php ee('In-Depth Analytics') ?></h5>
                                <p class="text-white opacity-8 mb-0">
                                    <?php ee("Share your links to your network and measure data to optimize your marketing campaign's performance. Reach an audience that fits your needs.") ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-lg-5">
                    <div class="card bg-dark-dark hover-translate-y-n10 shadow-none border-0">
                        <div class="card-body">
                            <div class="pb-4">
                                <div class="icon bg-white rounded-circle icon-shape shadow">
                                    <i data-feather="star"></i>
                                </div>
                            </div>
                            <div class="pt-2 pb-3">
                                <h5 class="text-white"><?php ee('Digital Experience') ?></h5>
                                <p class="text-white opacity-8 mb-0">
                                    <?php ee("Use various powerful tools increase conversion and provide a non-intrusive experience to your customers without disengaging them.") ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="slice">
        <div class="container">
            <div class="my-10">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5 order-lg-2">
                        <h5 class="h3"><?php ee('Perfect for sales & marketing') ?></h5>
                        <p class="lead my-4">
                            <?php ee('Understanding your users and customers will help you increase your conversion. Our system allows you to track everything. Whether it is the amount of clicks, the country or the referrer, the data is there for you to analyze it.') ?>
                        </p>
                        <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-primary text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-layer-group"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Redirection Tools') ?></span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-primary text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Powerful Statistics') ?></span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-primary text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Beautiful Profiles') ?></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="card mb-0 mr-lg-5 shadow-sm">
                            <div class="card-body p-2">
                                <img src="<?php echo assets('images/profiles.png') ?>" alt="<?php ee('Perfect for sales & marketing') ?>" width="653" height="400" loading="lazy" decoding="async" class="img-responsive w-100" style="height:auto;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="my-10">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-5">
                        <h3 class="h3"><?php ee('Powerful tools that work') ?></h3>
                        <p class="lead my-4">
                            <?php ee('Our product lets your target your users to better understand their behavior and provide them a better overall experience through smart re-targeting. We provide you many powerful tools to reach them better.') ?>
                        </p>
                        <ul class="list-unstyled mb-0">
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-success text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Link Management') ?></span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-success text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-user-secret"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Privacy Control') ?></span>
                                    </div>
                                </div>
                            </li>
                            <li class="py-2">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="icon icon-shape bg-success text-white icon-sm rounded-circle mr-3">
                                            <i class="fas fa-tachometer-alt"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="h6 mb-0"><?php ee('Powerful Dashboard') ?></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="card mb-0 ml-lg-5 shadow-sm">
                            <div class="card-body p-2">
                                <img src="<?php echo assets('images/filters.png') ?>" alt="<?php ee('Powerful tools that work') ?>" width="653" height="250" loading="lazy" decoding="async" class="img-responsive w-100 py-5" style="height:auto;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="my-10">
                <div class="row row-grid justify-content-between align-items-center">
                    <div class="col-lg-6">
                        <div class="card mb-0 mr-lg-5 shadow-sm">
                            <div class="card-body p-2">
                                <img src="<?php echo assets('images/qrcodes.png') ?>" alt="<?php ee('Powerful tools that work') ?>" width="653" height="400" loading="lazy" decoding="async" class="img-responsive w-100 py-5" style="height:auto;">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h3 class="h3"><?php ee('QR Codes') ?></h3>
                        <p class="lead my-4">
                            <?php ee('Easy to use, dynamic and customizable QR codes for your marketing campaigns. Analyze statistics and optimize your marketing strategy and increase engagement.') ?>
                        </p>
                        <a href="<?php echo \Core\Auth::logged() ? route('qr') : route('register') ?>" class="btn btn-primary my-3">
                            <?php echo \Core\Auth::logged() ? e('Open QR Codes') : e('Get Started') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="slice slice-lg <?php echo themeSettings::config('homestyle', 'light', 'bg-white border-top', 'bg-dark') ?>" <?php echo themeSettings::config('homecolor') ?>>
        <div class="container position-relative zindex-100">
            <div class="row row-grid align-items-center justify-content-between">
                <div class="col-lg-5">
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <img alt="<?php ee('New York, United States') ?>" src="<?php echo assets('images/flags/us.svg') ?>" width="48" height="48" loading="lazy" decoding="async" class="avatar text-white rounded mr-3">
                                        <div class="media-body">
                                            <div class="h6 mb-1"><?php ee('Someone visited your link') ?></div>
                                            <div class="h6 mb-0 text-sm">
                                                <span class="font-weight-bold"><?php ee('New York, United States') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto flex-fill mt-4 mt-sm-0 text-sm-right d-none d-lg-block">
                                    <span class="badge badge-pill badge-soft-success"><?php ee('{d} minutes ago', null, ['d' => 2]) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <img alt="<?php ee('Paris, France') ?>" src="<?php echo assets('images/flags/fr.svg') ?>" width="48" height="48" loading="lazy" decoding="async" class="avatar text-white rounded mr-3">
                                        <div class="media-body">
                                            <div class="h6 mb-1"><?php ee('Someone visited your link') ?></div>
                                            <div class="h6 mb-0 text-sm">
                                                <span class="font-weight-bold"><?php ee('Paris, France') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto flex-fill mt-4 mt-sm-0 text-sm-right d-none d-lg-block">
                                    <span class="badge badge-pill badge-soft-success"><?php ee('{d} minutes ago', null, ['d' => 5]) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2">
                        <div class="card-body p-3">
                            <div class="row row-grid align-items-center">
                                <div class="col-lg-8">
                                    <div class="media align-items-center">
                                        <img alt="<?php ee('London, United Kingdom') ?>" src="<?php echo assets('images/flags/gb.svg') ?>" width="48" height="48" loading="lazy" decoding="async" class="avatar text-white rounded mr-3">
                                        <div class="media-body">
                                            <div class="h6 mb-1"><?php ee('Someone visited your link') ?></div>
                                            <div class="h6 mb-0 text-sm">
                                                <span class="font-weight-bold"><?php ee('London, United Kingdom') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto flex-fill mt-4 mt-sm-0 text-sm-right d-none d-lg-block">
                                    <span class="badge badge-pill badge-soft-success"><?php ee('{d} minutes ago', null, ['d' => 8]) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="media d-flex mb-4">
                        <div class="media-body ml-4">
                            <h2 class="<?php echo themeSettings::config('homestyle', 'light', 'text-dark', 'text-white') ?> mt-4"><?php ee('Optimize your marketing strategy') ?></h2>
                            <p class="<?php echo themeSettings::config('homestyle', 'light', 'text-dark', 'text-white') ?> opacity-8">
                                <?php ee('Understanding your users and customers will help you increase your conversion. Our system allows you to track everything. Whether it is the amount of clicks, the country or the referrer, the data is there for you to analyze it.') ?>
                            </p>
                            <a href="<?php echo \Core\Auth::logged() ? route('user.stats') : route('register') ?>" class="btn btn-primary my-3">
                                <?php echo \Core\Auth::logged() ? e('Open Marketing Strategy') : e('Get Started') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-10 mb-6 justify-content-center text-center">
                <div class="col-lg-8 col-md-10">
                    <h2 class="<?php echo themeSettings::config('homestyle', 'light', 'text-dark', 'text-white') ?> mt-4"><?php ee('More features than asked for') ?></h2>
                </div>
            </div>
            <div class="row mx-lg-n4">
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-warning text-white mr-4">
                                    <i data-feather="loader"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('Custom Landing Page') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee('Create a custom landing page to promote your product or service on forefront and engage the user in your marketing campaign.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-primary text-white mr-4">
                                    <i data-feather="layers"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('CTA Overlays') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee('Use our overlay tool to display unobtrusive notifications, polls or even a contact on the target website. Great for campaigns.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-danger text-white mr-4">
                                    <i data-feather="compass"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('Event Tracking') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee('Add your custom pixel from providers such as Facebook and track events right when they are happening.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-success text-white mr-4">
                                    <i data-feather="users"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('Team Management') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee('Invite your team members and assign them specific privileges to manage links, bundles, pages and other features.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-info text-white mr-4">
                                    <i data-feather="globe"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('Branded Domain Names') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee("Easily add your own domain name for short your links and take control of your brand name and your users' trust.") ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 px-lg-4">
                    <div class="card shadow-sm">
                        <div class="p-3 d-flex">
                            <div>
                                <div class="icon icon-shape rounded-circle bg-warning text-white mr-4">
                                    <i data-feather="terminal"></i>
                                </div>
                            </div>
                            <div>
                                <span class="h6"><?php ee('Robust API') ?></span>
                                <p class="text-sm text-muted mb-0">
                                    <?php ee('Use our powerful API to build custom applications or extend your own application with our powerful tools.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="slice py-5">
        <div class="container">
            <div class="mb-5 text-center">
                <h3><?php ee('Integrations') ?></h3>
                <div class="fluid-paragraph mt-3">
                    <p class="lead lh-180">
                        <?php ee('Connect with popular tools and boost your productivity.') ?>
                    </p>
                </div>
            </div>
            <div class="hover-blurable">
                <a href="<?php echo \Core\Auth::logged() ? route('integrations') : route('register') ?>">
                    <?php $integTextClass = request()->cookie('darkmode') || themeSettings::config('homestyle', 'darkmode', true) ? 'text-white' : 'text-dark'; ?>
                    <div class="blurable-item client-group row justify-content-center">
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="WordPress" src="<?php echo assets("images/wp.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">WordPress</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Slack" src="<?php echo assets("images/slack.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Slack</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Shortcuts" src="<?php echo assets("images/shortcuts.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Shortcuts</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Google Tag Manager" src="<?php echo assets("images/gtm.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Google Tag Manager</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Facebook Pixels" src="<?php echo assets("images/facebook.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Facebook</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Zapier" src="<?php echo assets("images/zapier.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Zapier</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Bing" src="<?php echo assets("images/bing.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Bing</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Twitter" src="<?php echo assets("images/twitter.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Twitter</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Snapchat" src="<?php echo assets("images/snapchat.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Snapchat</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Reddit" src="<?php echo assets("images/reddit.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Reddit</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Google Analytics" src="<?php echo assets("images/ga.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="width:50px;height:50px;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Google Analytics</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="LinkedIn" src="<?php echo assets("images/linkedin.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">LinkedIn</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Pinterest" src="<?php echo assets("images/pinterest.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Pinterest</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Quora" src="<?php echo assets("images/quora.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Quora</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="TikTok" src="<?php echo assets("images/tiktok.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">TikTok</p>
                        </div>
                        <div class="client col-lg-2 col-md-3 col-4 py-3 text-center mb-3">
                            <img alt="Adroll" src="<?php echo assets("images/aroll.svg") ?>" width="50" height="50" loading="lazy" decoding="async" style="height:50px;width:auto;">
                            <p class="font-weight-bold <?php echo $integTextClass ?> my-3">Adroll</p>
                        </div>
                    </div>
                    <span class="blurable-hidden btn btn-sm btn-primary"><?php echo \Core\Auth::logged() ? e('Open Integrations') : e('Get Started') ?></span>
                </a>
            </div>
        </div>
    </section>
    <?php if($testimonials = config('testimonials')): ?>
        <section class="slice bg-section-secondary">
            <div class="container">
                <div class="row my-5 justify-content-center text-center">
                    <div class="col-lg-8 col-md-10">
                        <h2 class="mt-4"><?php ee('What our customers say about us') ?></h2>
                    </div>
                </div>
                <div class="row mx-n2">
                    <?php foreach($testimonials as $testimonial): ?>
                        <div class="col-md-4 px-sm-2">
                            <div class="card shadow-sm mb-3">
                                <div class="card-body p-3">
                                    <p><?php echo $testimonial->testimonial ?></p>
                                    <div class="d-flex align-items-center mt-3">
                                        <div>
                                            <?php if(isset($testimonial->avatar) && file_exists(appConfig('app')['storage']['avatar']['path'].'/'.$testimonial->avatar)) $testimonial->avatar = uploads($testimonial->avatar, 'avatar');else{if($testimonial->email){$testimonial->avatar = 'https://www.gravatar.com/avatar/'.md5(trim($testimonial->email)).'?s=64&d=identicon';}} ?>
											<?php echo $testimonial->avatar ? '<img src="'.$testimonial->avatar.'" class="avatar avatar rounded-circle bg-warning text-white"" alt="'.$testimonial->name.'">': '' ?>
                                        </div>
                                        <div class="pl-3">
                                            <span class="h6 text-sm mb-0"><?php echo $testimonial->name ?>  <?php echo $testimonial->job  ? "<small class=\"opacity-8 d-block\">{$testimonial->job}</small>" : "" ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </section>
    <?php endif ?>
    <?php if (config("homepage_stats")): ?>
    <section class="py-4 bg-section-secondary" id="suman-bottom-stats">
        <div class="container">
            <div class="row justify-content-center align-items-center text-center">
                <div class="col-4 py-2">
                    <div class="suman-stat-eyebrow" style="font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#64748b;margin-bottom:2px;"><?php ee('Powering') ?></div>
                    <div class="suman-stat-num" style="font-size:1.5rem;font-weight:800;line-height:1.2;color:#0066ff;margin-bottom:2px;"><?php echo $count->links ?>+</div>
                    <div class="suman-stat-label" style="font-size:0.85rem;font-weight:700;color:#0f172a;"><?php ee('Links') ?></div>
                </div>
                <div class="col-4 py-2">
                    <div class="suman-stat-eyebrow" style="font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#64748b;margin-bottom:2px;"><?php ee('Serving') ?></div>
                    <div class="suman-stat-num" style="font-size:1.5rem;font-weight:800;line-height:1.2;color:#0066ff;margin-bottom:2px;"><?php echo $count->clicks ?>+</div>
                    <div class="suman-stat-label" style="font-size:0.85rem;font-weight:700;color:#0f172a;"><?php ee('Clicks') ?></div>
                </div>
                <div class="col-4 py-2">
                    <div class="suman-stat-eyebrow" style="font-size:0.75rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#64748b;margin-bottom:2px;"><?php ee('Trusted by') ?></div>
                    <div class="suman-stat-num" style="font-size:1.5rem;font-weight:800;line-height:1.2;color:#0066ff;margin-bottom:2px;"><?php echo $count->users ?>+</div>
                    <div class="suman-stat-label" style="font-size:0.85rem;font-weight:700;color:#0f172a;"><?php ee('Happy Customers') ?></div>
                </div>
            </div>
        </div>
    </section>
    <?php endif ?>
<?php endif ?>