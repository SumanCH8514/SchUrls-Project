<footer class="position-relative" id="footer-main">
    <style>
        .suman-footer {
            position: relative;
            background: #070d1f;
            color: #cbd5e1;
            padding-top: 3.75rem;
            padding-bottom: 0;
            overflow: hidden;
            border-top: 1px solid rgba(148, 163, 184, 0.12);
        }
        .suman-footer.suman-footer-light {
            background: #f8fafc;
            color: #475569;
            border-top: 1px solid #e2e8f0;
        }
        .suman-footer-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr 0.85fr 0.9fr 1.35fr;
            gap: 2rem 1.75rem;
            padding-bottom: 2.75rem;
        }
        .suman-footer-desc {
            font-size: 0.86rem;
            line-height: 1.6;
            color: #94a3b8;
            margin-top: 1rem;
            margin-bottom: 1.25rem;
        }
        .suman-footer-light .suman-footer-desc {
            color: #64748b;
        }
        .suman-footer-socials {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .suman-footer-socials a {
            width: 36px;
            height: 36px;
            border-radius: 0.55rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(148, 163, 184, 0.14);
            color: #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }
        .suman-footer-socials a:hover {
            background: rgba(0, 102, 255, 0.18);
            border-color: rgba(56, 189, 248, 0.45);
            color: #ffffff;
            transform: translateY(-2px);
        }
        .suman-footer-light .suman-footer-socials a {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #334155;
        }
        .suman-footer-heading {
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1.1rem;
            letter-spacing: -0.01em;
        }
        .suman-footer-light .suman-footer-heading {
            color: #0f172a;
        }
        .suman-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
        }
        .suman-footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.86rem;
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        .suman-footer-links a:hover {
            color: #ffffff;
            transform: translateX(3px);
        }
        .suman-footer-light .suman-footer-links a {
            color: #475569;
        }
        .suman-footer-light .suman-footer-links a:hover {
            color: #0066ff;
        }
        .suman-footer-link-chevron {
            color: #38bdf8;
            font-size: 0.85rem;
            line-height: 1;
            flex-shrink: 0;
        }
        .suman-footer-sub-text {
            font-size: 0.85rem;
            line-height: 1.55;
            color: #94a3b8;
            margin-bottom: 1rem;
        }
        .suman-footer-sub-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 0.65rem;
            padding: 0.3rem 0.3rem 0.3rem 0.75rem;
            gap: 0.45rem;
        }
        .suman-footer-light .suman-footer-sub-box {
            background: #ffffff;
            border-color: #cbd5e1;
        }
        .suman-footer-sub-box input {
            background: transparent;
            border: 0;
            outline: none;
            color: #ffffff;
            font-size: 0.84rem;
            width: 100%;
            min-width: 0;
        }
        .suman-footer-light .suman-footer-sub-box input {
            color: #0f172a;
        }
        .suman-footer-sub-box input::placeholder {
            color: #64748b;
        }
        .suman-footer-sub-btn {
            background: #0066ff;
            border: 0;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.52rem 0.95rem;
            border-radius: 0.48rem;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .suman-footer-sub-btn:hover {
            background: #0052cc;
        }
        .suman-footer-sub-note {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.76rem;
            color: #94a3b8;
            margin-top: 0.75rem;
        }
        .suman-footer-bottom {
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            padding: 1.35rem 0 2.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            z-index: 2;
        }
        .suman-footer-copy {
            font-size: 0.82rem;
            color: #94a3b8;
        }
        .suman-footer-copy a,
        .suman-footer-credit a {
            color: #38bdf8;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .suman-footer-copy a:hover,
        .suman-footer-credit a:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }
        .suman-footer-light .suman-footer-copy a,
        .suman-footer-light .suman-footer-credit a {
            color: #0066ff;
        }
        .suman-footer-credit {
            font-size: 0.82rem;
            color: #94a3b8;
        }
        .suman-footer-light .suman-footer-credit {
            color: #64748b;
        }
        .suman-footer-bottom-links {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }
        .suman-footer-bottom-links a {
            font-size: 0.82rem;
            color: #cbd5e1;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .suman-footer-bottom-links a:hover {
            color: #ffffff;
        }
        .suman-footer-light .suman-footer-bottom-links a {
            color: #475569;
        }
        .suman-footer-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 44px;
            pointer-events: none;
            z-index: 1;
        }
        @media (max-width: 1199.98px) {
            .suman-footer-grid {
                grid-template-columns: 1.4fr 1fr 1fr 1fr;
            }
            .suman-footer-sub-col {
                grid-column: 1 / -1;
                max-width: 420px;
            }
        }
        @media (max-width: 767.98px) {
            .suman-footer {
                padding-top: 2.75rem;
            }
            .suman-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 2rem 1.25rem;
            }
            .suman-footer-brand-col,
            .suman-footer-sub-col {
                grid-column: 1 / -1;
                max-width: none;
            }
            .suman-footer-bottom {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                gap: 0.35rem;
                padding: 1.15rem 0 2.1rem;
            }
            .suman-footer-bottom-links {
                justify-content: center;
                gap: 0.5rem;
            }
        }
    </style>
    <div class="suman-footer <?php echo themeSettings::config('homestyle', 'light', 'suman-footer-light', '') ?>">
        <div class="container position-relative" style="z-index: 2;">
            <div class="suman-footer-grid">
                <div class="suman-footer-brand-col">
                    <a href="<?php echo route('home') ?>" title="<?php echo config('title') ?>" class="d-inline-flex align-items-center text-decoration-none <?php echo themeSettings::config('homestyle', 'light', '', 'bg-white rounded px-3 py-2 shadow-sm') ?>">
                        <?php if(config('logo')): ?>
                            <img alt="<?php echo config('title') ?>" src="<?php echo uploads(config('logo')) ?>" width="174" height="36" loading="lazy" decoding="async" style="height: auto; max-height: 36px; width: auto; max-width: 185px; object-fit: contain; display: block;">
                        <?php else: ?>
                            <span class="h5 font-weight-bold mb-0 text-dark"><?php echo config('title') ?></span>
                        <?php endif ?>
                    </a>
                    <p class="suman-footer-desc"><?php echo e(config('description')) ?></p>
                    <ul class="suman-footer-socials">
                        <?php if($facebook = config('facebook')): ?>
                            <li><a href="<?php echo $facebook ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                        <?php endif ?>
                        <?php if($twitter = config('twitter')): ?>
                            <li><a href="<?php echo $twitter ?>" target="_blank" aria-label="X"><i class="fab fa-x-twitter"></i></a></li>
                        <?php endif ?>
                        <?php if(isset(config('sociallinks')->instagram) && $instagram = config('sociallinks')->instagram): ?>
                            <li><a href="<?php echo $instagram ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
                        <?php endif ?>
                        <?php if(isset(config('sociallinks')->linkedin) && $linkedin = config('sociallinks')->linkedin): ?>
                            <li><a href="<?php echo $linkedin ?>" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                        <?php endif ?>
                        <?php if(isset(config('sociallinks')->youtube) && $youtube = config('sociallinks')->youtube): ?>
                            <li><a href="<?php echo $youtube ?>" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>
                        <?php endif ?>
                        <?php if(isset(config('sociallinks')->telegram) && $telegram = config('sociallinks')->telegram): ?>
                            <li><a href="<?php echo $telegram ?>" target="_blank" aria-label="Telegram"><i class="fab fa-telegram-plane"></i></a></li>
                        <?php endif ?>
                        <?php if(isset(config('sociallinks')->github) && $github = config('sociallinks')->github): ?>
                            <li><a href="<?php echo $github ?>" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a></li>
                        <?php endif ?>
                    </ul>
                </div>

                <div>
                    <div class="suman-footer-heading"><?php ee('Solutions') ?></div>
                    <ul class="suman-footer-links">
                        <li>
                            <a href="<?php echo route('page.qr') ?>">
                                <span class="suman-footer-link-chevron">&rsaquo;</span>
                                <span><?php ee('QR Codes') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo route('page.bio') ?>">
                                <span class="suman-footer-link-chevron">&rsaquo;</span>
                                <span><?php ee('Bio Profiles') ?></span>
                            </a>
                        </li>
                        <?php if(config('pro')): ?>
                            <li>
                                <a href="<?php echo route('pricing') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Pricing') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php foreach(\Helpers\App::pages('main') as $page): ?>
                            <li>
                                <a href="<?php echo route('page', [$page->seo]) ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee($page->name) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>

                <div>
                    <div class="suman-footer-heading"><?php ee('Company') ?></div>
                    <ul class="suman-footer-links">
                        <?php foreach(\Helpers\App::pages('company') as $page): ?>
                            <li>
                                <a href="<?php echo route('page', [$page->seo]) ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee($page->name) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                        <?php if(config('blog')): ?>
                            <li>
                                <a href="<?php echo route('blog') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Blog') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <li>
                            <a href="<?php echo route('faq') ?>">
                                <span class="suman-footer-link-chevron">&rsaquo;</span>
                                <span><?php ee('FAQ') ?></span>
                            </a>
                        </li>
                        <?php if(config('helpcenter')): ?>
                            <li>
                                <a href="<?php echo route('help') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Help Center') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(config('api')): ?>
                            <li>
                                <a href="<?php echo route('apidocs') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Developer API') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(config('pro') && config('affiliate')->enabled): ?>
                            <li>
                                <a href="<?php echo route('affiliate') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Affiliate Program') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(config('contact')): ?>
                            <li>
                                <a href="<?php echo route('contact') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Contact Us') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                    </ul>
                </div>

                <div>
                    <div class="suman-footer-heading"><?php ee('Legal') ?></div>
                    <ul class="suman-footer-links">
                        <?php foreach(\Helpers\App::pages('policy') as $page): ?>
                            <li>
                                <a href="<?php echo route('page', [$page->seo]) ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee($page->name) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                        <?php foreach(\Helpers\App::pages('terms') as $page): ?>
                            <li>
                                <a href="<?php echo route('page', [$page->seo]) ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee($page->name) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                        <?php foreach(\Helpers\App::pages() as $page): ?>
                            <?php if(!in_array($page->category, ['main', 'company', 'policy', 'terms'])): ?>
                                <li>
                                    <a href="<?php echo route('page', [$page->seo]) ?>">
                                        <span class="suman-footer-link-chevron">&rsaquo;</span>
                                        <span><?php ee($page->name) ?></span>
                                    </a>
                                </li>
                            <?php endif ?>
                        <?php endforeach ?>
                        <?php if(config('report')): ?>
                            <li>
                                <a href="<?php echo route('report') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Report') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(config('verifylink')): ?>
                            <li>
                                <a href="<?php echo route('links.verify') ?>">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Verify Link') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                        <?php if(config('cookieconsent')->enabled): ?>
                            <li>
                                <a href="" data-cc="c-settings">
                                    <span class="suman-footer-link-chevron">&rsaquo;</span>
                                    <span><?php ee('Cookie Settings') ?></span>
                                </a>
                            </li>
                        <?php endif ?>
                    </ul>
                </div>

                <div class="suman-footer-sub-col">
                    <div class="suman-footer-heading"><?php ee('Stay Updated') ?></div>
                    <p class="suman-footer-sub-text">
                        <?php ee('Get the latest updates, new tools, and features from') ?> <?php echo config('title') ?>.
                    </p>
                    <form class="suman-footer-sub-box" onsubmit="event.preventDefault(); var m=this.nextElementSibling.nextElementSibling; if(this.email.value){ m.textContent='<?php echo e('Thanks for subscribing!') ?>'; m.style.display='block'; this.reset(); }">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" placeholder="<?php echo e('Enter your email') ?>" required>
                        <button type="submit" class="suman-footer-sub-btn"><?php ee('Subscribe') ?></button>
                    </form>
                    <div class="suman-footer-sub-note">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span><?php ee('No spam. Unsubscribe anytime.') ?></span>
                    </div>
                    <div class="text-xs text-success mt-2" style="display:none;"></div>
                </div>
            </div>

            <div class="suman-footer-bottom">
                <div class="suman-footer-copy">
                    &copy; <?php echo date("Y") ?> <a href="<?php echo config('url') ?>"><?php echo config('title') ?></a>. <?php ee('All Rights Reserved') ?>.
                </div>
                <div class="suman-footer-bottom-links">
                    <div class="suman-footer-credit">
                        <?php ee('Designed & Developed by') ?> <a href="https://sumanonline.com/" target="_blank" rel="noopener noreferrer">SumanOnline.Com</a>
                    </div>
                    <?php if($langs = \Helpers\App::langs()): ?>
                        <div class="dropup">
                            <a data-toggle="dropdown" href="#">
                                <i data-feather="globe" style="width:14px;height:14px;"></i>
                                <span><?php echo strtoupper(\Core\Localization::locale()) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-right">
                                <?php foreach($langs as $lang): ?>
                                    <li><a class="dropdown-item" href="<?php echo url($lang['code']) ?>"><?php echo $lang['name'] ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
        <?php if(themeSettings::config('homestyle', 'light', false, true)): ?>
            <svg class="suman-footer-wave" viewBox="0 0 1440 44" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 24 C320 4, 620 42, 960 20 C1200 6, 1340 16, 1440 24 L1440 44 L0 44 Z" fill="rgba(0, 102, 255, 0.16)"/>
                <path d="M0 32 C380 14, 760 44, 1140 22 C1280 14, 1380 24, 1440 30 L1440 44 L0 44 Z" fill="rgba(14, 165, 233, 0.12)"/>
            </svg>
        <?php endif ?>
    </div>
</footer>
