<ul class="navbar-nav ml-lg-auto">
    <li class="nav-item nav-item-spaced d-lg-block">
        <a class="nav-link" href="<?php echo route('home') ?>"><?php ee('Home') ?></a>
    </li>
    <?php if(config('pro')): ?>
    <li class="nav-item nav-item-spaced d-lg-block">
        <a class="nav-link" href="<?php echo route('pricing') ?>"><?php ee('Pricing') ?></a>
    </li>
    <?php endif ?>
    <li class="nav-item nav-item-spaced dropdown dropdown-animate" data-toggle="hover">
        <a class="nav-link" data-toggle="dropdown" href="#" aria-haspopup="true" aria-expanded="false"><?php ee('Solutions') ?></a>
        <div class="dropdown-menu dropdown-menu-xl p-0">
            <div class="row no-gutters">
                <div class="col-12 col-lg-6 order-lg-2">
                    <div class="dropdown-body dropdown-body-right bg-dropdown-secondary h-100">
                        <div class="dropdown-header">
                            <?php ee('Resources') ?>
                        </div>
                        <?php if(config('api')): ?>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item bg-transparent border-0 px-0 py-2">
                                    <div class="media d-flex">
                                        <span class="h6">
                                            <i data-feather="code"></i>
                                        </span>
                                        <div class="media-body ml-2">
                                            <a href="<?php echo route('apidocs') ?>" class="d-block h6 mb-0"><?php ee('Developer API') ?></a>
                                            <small class="text-sm text-muted mb-0"><?php ee('Guide on how to use our API') ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                        <?php if(config('helpcenter')): ?>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item bg-transparent border-0 px-0 py-2">
                                <div class="media d-flex">
                                    <span class="h6">
                                        <i data-feather="help-circle"></i>
                                    </span>
                                    <div class="media-body ml-2">
                                        <a href="<?php echo route('help') ?>" class="d-block h6 mb-0"><?php ee('Help Center') ?></a>
                                        <small class="text-sm text-muted mb-0"><?php ee('Check out our help center') ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif ?>
                    </div>
                </div>
                <div class="col-12 col-lg-6 order-lg-1 mt-4 mt-lg-0">
                    <div class="dropdown-body">
                        <div class="dropdown-header">
                            <?php ee('Solutions') ?>
                        </div>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item border-0">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <a href="<?php echo route('page.qr') ?>" class="d-block h6 mb-0"><?php ee('QR Codes') ?></a>
                                        <small class="text-sm text-muted mb-0"><?php ee('Customizable & trackable QR codes') ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item border-0">
                                <div class="media d-flex">
                                    <div class="media-body">
                                        <a href="<?php echo route('page.bio') ?>" class="d-block h6 mb-0"><?php ee('Bio Pages') ?></a>
                                        <small class="text-sm text-muted mb-0"><?php ee('Convert your social media followers') ?></small>
                                    </div>
                                </div>
                            </div>
                            <?php if($plugged = plug('solutionsmenu')): ?>
                                <?php foreach($plugged as $page): ?>
                                    <?php if(is_array($page)): ?>
                                        <div class="list-group-item border-0">
                                            <div class="media d-flex">
                                                <div class="media-body">
                                                    <a href="<?php echo $page['link'] ?>" class="d-block h6 mb-0"><?php echo $page['title'] ?></a>
                                                    <?php if(isset($page['description'])): ?>
                                                        <small class="text-sm text-muted mb-0"><?php echo $page['description'] ?></small>
                                                    <?php endif ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif ?>
                                <?php endforeach ?>
                            <?php endif ?>
                            <?php foreach(\Helpers\App::pages('main') as $page): ?>
                                <div class="list-group-item border-0">
                                    <div class="media d-flex">
                                        <div class="media-body">
                                            <a href="<?php echo route('page', [$page->seo]) ?>" class="d-block h6 mb-0"><?php ee($page->name) ?></a>
                                            <small class="text-sm text-muted mb-0"><?php echo $page->metadata->description ?? '' ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </li>
    <?php if(config('blog')): ?>
    <li class="nav-item nav-item-spaced d-lg-block">
        <a class="nav-link" href="<?php echo route('blog') ?>"><?php ee('Blog') ?></a>
    </li>
    <?php endif ?>
    <?php if($plugged = plug('homemenu')): ?>
        <?php foreach($plugged as $pages): ?>
            <?php if(is_array($pages)): ?>
                <?php foreach($pages as $page): ?>
                    <li class="nav-item nav-item-spaced d-lg-block">
                        <a class="nav-link" href="<?php echo $page['link'] ?>"><?php echo $page['title'] ?></a>
                    </li>                
                <?php endforeach ?>
            <?php endif ?>
        <?php endforeach ?>
    <?php endif ?>
</ul>
<ul class="navbar-nav align-items-lg-center d-none d-lg-flex ml-lg-auto">
    <?php if(themeSettings::config('languageselector', 'top') && $langs = \Helpers\App::langs()): ?>
        <li class="dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#"><i data-feather="globe" class="mr-1"></i> <?php echo strtoupper(\Core\Localization::locale()) ?></a>
            <ul class="dropdown-menu">
                <?php foreach($langs  as $lang): ?>
                    <li><a class="dropdown-item" href="<?php echo url($lang['code']) ?>"><?php echo $lang['name'] ?></a></li>
                <?php endforeach ?>
            </ul>
        </li>
    <?php endif ?>
    <?php if(\Core\Auth::logged()): ?>
        <?php if(user()->admin): ?>
            <li class="nav-item mr-2">
                <a class="suman-nav-btn suman-nav-btn-secondary" href="<?php echo route('admin') ?>">
                    <i data-feather="shield" style="width:15px;height:15px;"></i>
                    <span><?php ee('Admin Panel') ?></span>
                </a>
            </li>
        <?php endif ?>
        <li class="nav-item mr-2">
            <a class="suman-nav-btn suman-nav-btn-primary" href="<?php echo route('dashboard') ?>">
                <i data-feather="layout" style="width:15px;height:15px;"></i>
                <span><?php ee('Dashboard') ?></span>
            </a>
        </li>
        <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
            <a class="nav-link suman-avatar-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="avatar rounded-circle">
                    <img src="<?php echo user()->avatar() ?>" alt="">
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow suman-user-dropdown">
                <div class="suman-user-dropdown-header">
                    <img src="<?php echo user()->avatar() ?>" alt="" class="suman-user-dropdown-avatar">
                    <div class="suman-user-dropdown-meta">
                        <div class="suman-user-dropdown-name"><?php echo htmlspecialchars((string) (user()->name ?: user()->username ?: 'Account'), ENT_QUOTES, 'UTF-8') ?></div>
                        <?php if(!empty(user()->email)): ?>
                            <div class="suman-user-dropdown-email"><?php echo htmlspecialchars((string) user()->email, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                <div class="dropdown-divider my-2"></div>
                <?php if(user()->username && user()->public): ?>
                    <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('profile', user()->username) ?>"><i data-feather="user"></i><span><?php ee('Public Profile') ?></span></a>
                <?php endif ?>
                <?php if(config('pro') && !user()->team()): ?>
                    <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('billing') ?>"><i data-feather="credit-card"></i><span><?php ee('Billing') ?></span></a>
                <?php endif ?>
                <?php if(config('affiliate')->enabled): ?>
                    <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('user.affiliate') ?>"><i data-feather="box"></i><span><?php ee('Affiliate') ?></span></a>
                <?php endif ?>
                <?php if(config('userlogging')): ?>
                    <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('user.security') ?>"><i data-feather="shield"></i><span><?php ee('Security') ?></span></a>
                <?php endif ?>
                <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('settings') ?>"><i data-feather="settings"></i><span><?php ee('Settings') ?></span></a>
                <a class="dropdown-item suman-user-dropdown-item" href="<?php echo route('help') ?>"><i data-feather="help-circle"></i><span><?php ee('Help') ?></span></a>
                <div class="dropdown-divider my-2"></div>
                <a class="dropdown-item suman-user-dropdown-item suman-user-dropdown-logout" href="<?php echo route('logout') ?>"><i data-feather="log-out"></i><span><?php ee('Log out') ?></span></a>
            </div>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo route('login') ?>"><?php ee('Login') ?></a>
        </li>
    <?php endif ?>
    <li class="nav-item">
        <?php if(!\Core\Auth::logged()): ?>
            <?php if(config("user") && !config("private") && !config("maintenance")): ?>
                <a href="<?php echo route('register') ?>" class="btn btn-sm btn-success btn-icon ml-3">
                    <span class="btn-inner--text"><?php ee('Get Started') ?></span>
                </a>
            <?php endif ?>
        <?php endif ?>
    </li>
</ul>
<div class="d-lg-none suman-mob-drawer-actions">
    <?php if(\Core\Auth::logged()): ?>
        <div class="suman-mob-drawer-btn-col">
            <a href="<?php echo route('dashboard') ?>" class="suman-mob-drawer-btn suman-mob-drawer-btn-primary">
                <i data-feather="layout" style="width:15px;height:15px;"></i>
                <span><?php ee('Dashboard') ?></span>
            </a>
            <?php if(user()->admin): ?>
                <a href="<?php echo route('admin') ?>" class="suman-mob-drawer-btn suman-mob-drawer-btn-secondary">
                    <i data-feather="shield" style="width:15px;height:15px;"></i>
                    <span><?php ee('Admin Panel') ?></span>
                </a>
            <?php endif ?>
            <a href="<?php echo route('logout') ?>" class="suman-mob-drawer-logout">
                <i data-feather="log-out" style="width:14px;height:14px;"></i>
                <span><?php ee('Log out') ?></span>
            </a>
        </div>
    <?php else: ?>
        <div class="suman-mob-drawer-btn-row">
            <a href="<?php echo route('login') ?>" class="suman-mob-drawer-btn suman-mob-drawer-btn-secondary"><?php ee('Login') ?></a>
            <?php if(config("user") && !config("private") && !config("maintenance")): ?>
                <a href="<?php echo route('register') ?>" class="suman-mob-drawer-btn suman-mob-drawer-btn-primary"><?php ee('Get Started') ?></a>
            <?php endif ?>
        </div>
    <?php endif ?>
</div>