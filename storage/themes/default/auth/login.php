<?php
$isDarkAuth = request()->cookie('darkmode') || \Helpers\App::themeConfig('homestyle', 'darkmode', true);
$authLogo = ($isDarkAuth && config('altlogo')) ? config('altlogo') : config('logo');
$shortHost = preg_replace('#^https?://#', '', rtrim((string) config('url'), '/'));
?>
<style>
.auth-split-page {
    min-height: 100vh;
    display: flex;
    flex-direction: row;
    background: <?php echo $isDarkAuth ? '#0b1120' : '#ffffff' ?>;
    color: <?php echo $isDarkAuth ? '#f1f5f9' : '#0f172a' ?>;
}
.auth-left-panel {
    flex: 1 1 50%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 2rem 1.5rem;
    min-height: 100vh;
    background: <?php echo $isDarkAuth ? '#0b1120' : '#ffffff' ?>;
}
.auth-left-inner {
    width: 100%;
    max-width: 460px;
    margin: auto;
    padding: 1.5rem 0;
}
.auth-topbar {
    width: 100%;
    max-width: 460px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.auth-brand-link img {
    height: auto;
    max-height: 36px;
    width: auto;
    max-width: 185px;
    object-fit: contain;
    display: block;
}
.auth-back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: <?php echo $isDarkAuth ? '#94a3b8' : '#64748b' ?>;
    padding: 0.4rem 0.75rem;
    border-radius: 999px;
    border: 1px solid <?php echo $isDarkAuth ? 'rgba(148, 163, 184, 0.2)' : '#e2e8f0' ?>;
    background: <?php echo $isDarkAuth ? 'rgba(30, 41, 59, 0.5)' : '#f8fafc' ?>;
    transition: all 0.2s ease;
    text-decoration: none !important;
}
.auth-back-link:hover {
    color: <?php echo $isDarkAuth ? '#f8fafc' : '#0f172a' ?>;
    border-color: <?php echo $isDarkAuth ? 'rgba(148, 163, 184, 0.4)' : '#cbd5e1' ?>;
    transform: translateX(-2px);
}
.auth-heading {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.025em;
    margin-bottom: 0.45rem;
    color: <?php echo $isDarkAuth ? '#f8fafc' : '#0f172a' ?>;
}
.auth-subheading {
    font-size: 0.95rem;
    color: <?php echo $isDarkAuth ? '#94a3b8' : '#64748b' ?>;
    margin-bottom: 1.75rem;
    line-height: 1.5;
}
.auth-label-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100%;
    margin-bottom: 0.45rem;
    min-height: 20px;
}
.auth-field-label {
    display: inline-block;
    font-size: 0.85rem;
    font-weight: 600;
    color: <?php echo $isDarkAuth ? '#cbd5e1' : '#334155' ?>;
    margin-bottom: 0.45rem;
}
.auth-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.auth-input-icon {
    position: absolute;
    left: 0.9rem;
    color: <?php echo $isDarkAuth ? '#64748b' : '#94a3b8' ?>;
    display: inline-flex;
    align-items: center;
    pointer-events: none;
    z-index: 3;
}
.auth-input-control {
    width: 100%;
    height: 46px;
    padding: 0.625rem 2.75rem 0.625rem 2.65rem;
    font-size: 0.9375rem;
    border-radius: 0.65rem;
    border: 1px solid <?php echo $isDarkAuth ? '#1e293b' : '#cbd5e1' ?>;
    background: <?php echo $isDarkAuth ? '#111827' : '#ffffff' ?>;
    color: <?php echo $isDarkAuth ? '#f8fafc' : '#0f172a' ?>;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
}
.auth-input-control::placeholder {
    color: <?php echo $isDarkAuth ? '#475569' : '#94a3b8' ?>;
}
.auth-input-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    background: <?php echo $isDarkAuth ? '#0f172a' : '#ffffff' ?>;
    color: <?php echo $isDarkAuth ? '#f8fafc' : '#0f172a' ?>;
}
.auth-pwd-toggle {
    position: absolute;
    right: 0.75rem;
    background: transparent;
    border: none;
    padding: 0.25rem;
    color: <?php echo $isDarkAuth ? '#64748b' : '#94a3b8' ?>;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: color 0.15s ease;
}
.auth-pwd-toggle:hover {
    color: <?php echo $isDarkAuth ? '#cbd5e1' : '#334155' ?>;
}
.auth-forgot-link {
    display: inline-block;
    font-size: 0.825rem;
    font-weight: 600;
    color: #2563eb !important;
    text-decoration: none;
    white-space: nowrap;
}
.auth-forgot-link:hover {
    text-decoration: underline;
    color: #1d4ed8;
}
.auth-submit-btn {
    width: 100%;
    height: 46px;
    border-radius: 0.65rem;
    font-weight: 600;
    font-size: 0.95rem;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border: none;
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
    transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
}
.auth-submit-btn:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(37, 99, 235, 0.32);
    color: #ffffff;
}
.auth-divider {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    margin: 1.35rem 0;
    color: <?php echo $isDarkAuth ? '#64748b' : '#94a3b8' ?>;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.auth-divider::before,
.auth-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: <?php echo $isDarkAuth ? '#1e293b' : '#e2e8f0' ?>;
}
.auth-social-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.65rem;
    width: 100%;
    height: 44px;
    border-radius: 0.65rem;
    font-size: 0.9rem;
    font-weight: 600;
    border: 1px solid <?php echo $isDarkAuth ? '#1e293b' : '#e2e8f0' ?>;
    background: <?php echo $isDarkAuth ? '#111827' : '#ffffff' ?>;
    color: <?php echo $isDarkAuth ? '#e2e8f0' : '#1e293b' ?>;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
    text-decoration: none !important;
}
.auth-social-btn:hover {
    background: <?php echo $isDarkAuth ? '#1e293b' : '#f8fafc' ?>;
    border-color: <?php echo $isDarkAuth ? '#334155' : '#cbd5e1' ?>;
    color: <?php echo $isDarkAuth ? '#ffffff' : '#0f172a' ?>;
    transform: translateY(-1px);
}
.auth-social-btn img {
    width: 18px;
    height: 18px;
    object-fit: contain;
}
.auth-register-prompt {
    margin-top: 1.5rem;
    text-align: center;
    font-size: 0.9rem;
    color: <?php echo $isDarkAuth ? '#94a3b8' : '#64748b' ?>;
}
.auth-register-prompt a {
    color: #2563eb;
    font-weight: 600;
    margin-left: 0.25rem;
}
.auth-footer-copy {
    width: 100%;
    max-width: 460px;
    margin: 0 auto;
    padding-top: 1.5rem;
    text-align: center;
    font-size: 0.825rem;
    color: <?php echo $isDarkAuth ? '#64748b' : '#94a3b8' ?>;
}
.auth-right-panel {
    flex: 1 1 50%;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 3.5rem;
    background: radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.28), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(56, 189, 248, 0.18), transparent 45%),
                linear-gradient(155deg, #0b1120 0%, #111c3a 52%, #0f172a 100%);
    color: #f8fafc;
}
.auth-right-grid {
    position: absolute;
    inset: 0;
    background-image: linear-gradient(rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
}
.auth-right-content {
    position: relative;
    z-index: 2;
    max-width: 480px;
    margin: 0 auto;
    width: 100%;
}
.auth-right-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.2);
    border: 1px solid rgba(96, 165, 250, 0.3);
    color: #93c5fd;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1.25rem;
}
.auth-right-title {
    font-size: 2.15rem;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin-bottom: 0.9rem;
}
.auth-right-desc {
    font-size: 1rem;
    line-height: 1.6;
    color: #94a3b8;
    margin-bottom: 2rem;
}
.auth-preview-card {
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(148, 163, 184, 0.16);
    border-radius: 1rem;
    padding: 1.35rem;
    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
    margin-bottom: 2rem;
}
.auth-preview-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.75rem 0.9rem;
    border-radius: 0.7rem;
    background: rgba(30, 41, 59, 0.75);
    border: 1px solid rgba(148, 163, 184, 0.12);
    margin-bottom: 1rem;
}
.auth-preview-url {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.875rem;
    color: #e2e8f0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.auth-preview-pill {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.16);
    color: #34d399;
    white-space: nowrap;
}
.auth-preview-metrics {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
}
.auth-metric-box {
    padding: 0.75rem;
    border-radius: 0.65rem;
    background: rgba(30, 41, 59, 0.45);
    border: 1px solid rgba(148, 163, 184, 0.08);
}
.auth-metric-val {
    font-size: 1.1rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
}
.auth-metric-lbl {
    font-size: 0.725rem;
    color: #94a3b8;
    margin-top: 0.2rem;
}
.auth-cta-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.1rem 1.25rem;
    border-radius: 0.85rem;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(148, 163, 184, 0.14);
}
.auth-cta-banner h6 {
    margin: 0 0 0.2rem;
    font-size: 0.95rem;
    font-weight: 600;
    color: #ffffff;
}
.auth-cta-banner p {
    margin: 0;
    font-size: 0.825rem;
    color: #94a3b8;
}
@media (max-width: 991.98px) {
    .auth-split-page {
        flex-direction: column;
    }
    .auth-left-panel {
        padding: 1.25rem 1.25rem 1.5rem;
    }
}
</style>
<section class="auth-split-page">
    <div class="auth-left-panel">
        <div class="auth-topbar">
            <a href="<?php echo route('home') ?>" class="auth-brand-link text-decoration-none">
                <?php if($authLogo): ?>
                    <img alt="<?php echo config('title') ?>" src="<?php echo uploads($authLogo) ?>">
                <?php else: ?>
                    <span class="h4 font-weight-bold mb-0 <?php echo $isDarkAuth ? 'text-white' : 'text-dark' ?>"><?php echo config('title') ?></span>
                <?php endif ?>
            </a>
            <a href="<?php echo route('home') ?>" class="auth-back-link">
                <i data-feather="arrow-left" style="width: 15px; height: 15px;"></i>
                <span><?php ee('Home') ?></span>
            </a>
        </div>

        <div class="auth-left-inner">
            <h1 class="auth-heading"><?php ee('Welcome back') ?></h1>
            <p class="auth-subheading"><?php ee('Sign in to your account to manage your links, QR codes, and analytics.') ?></p>

            <?php message() ?>

            <form method="post" action="<?php echo route('login.auth') ?>">
                <div class="form-group mb-3">
                    <label for="input-email" class="auth-field-label"><?php ee('Email or username') ?></label>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon"><i data-feather="user" style="width: 17px; height: 17px;"></i></span>
                        <input type="text" class="auth-input-control" id="input-email" name="email" autocomplete="username" placeholder="<?php ee('name@example.com') ?>" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <div class="auth-label-row">
                        <label for="input-password" class="auth-field-label mb-0"><?php ee('Password') ?></label>
                        <a href="<?php echo route('forgot') ?>" class="auth-forgot-link"><?php ee('Forgot Password?') ?></a>
                    </div>
                    <div class="auth-input-wrap">
                        <span class="auth-input-icon"><i data-feather="key" style="width: 17px; height: 17px;"></i></span>
                        <input type="password" class="auth-input-control" id="input-password" name="password" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" class="auth-pwd-toggle" id="toggle-login-password" aria-label="<?php ee('Show password') ?>">
                            <i data-feather="eye" style="width: 17px; height: 17px;"></i>
                        </button>
                    </div>
                </div>

                <div class="my-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="rememberme" name="rememberme">
                        <label class="custom-control-label font-weight-medium" for="rememberme"><?php ee('Remember me') ?></label>
                    </div>
                </div>

                <div class="mt-3">
                    <?php echo \Helpers\Captcha::display('login') ?>
                    <?php echo csrf() ?>
                    <button type="submit" class="btn auth-submit-btn"><?php ee('Login') ?></button>
                </div>
            </form>

            <?php if(config("user") && !config("private") && !config("maintenance")): ?>
                <?php if(config('fb_connect') || config('tw_connect') || config('gl_connect')): ?>
                    <div class="auth-divider"><?php ee('or') ?></div>
                    <div class="d-flex flex-column" style="gap: 0.65rem;">
                        <?php if(config('gl_connect')): ?>
                            <a href="<?php echo route('login.google') ?>" class="auth-social-btn">
                                <img src="<?php echo assets('images/google.svg') ?>" alt="<?php echo e("Sign in with") ?> Google">
                                <span><?php echo e("Sign in with") ?> Google</span>
                            </a>
                        <?php endif ?>
                        <?php if(config('fb_connect')): ?>
                            <a href="<?php echo route('login.facebook') ?>" class="auth-social-btn">
                                <img src="<?php echo assets('images/facebook.svg') ?>" alt="<?php echo e("Sign in with") ?> Facebook">
                                <span><?php echo e("Sign in with") ?> Facebook</span>
                            </a>
                        <?php endif ?>
                        <?php if(config('tw_connect')): ?>
                            <a href="<?php echo route('login.twitter') ?>" class="auth-social-btn">
                                <img src="<?php echo assets('images/x.svg') ?>" alt="<?php echo e("Sign in with") ?> Twitter">
                                <span><?php echo e("Sign in with") ?> Twitter</span>
                            </a>
                        <?php endif ?>
                    </div>
                <?php endif ?>

                <div class="auth-register-prompt">
                    <?php ee("Don't have an account?") ?>
                    <a href="<?php echo route('register') ?>"><?php ee('Register') ?></a>
                </div>
            <?php endif ?>
        </div>

        <div class="auth-footer-copy">
            &copy; <?php echo date("Y") ?> <a href="<?php echo config('url') ?>" class="font-weight-bold text-primary"><?php echo config('title') ?></a>. <?php ee('All Rights Reserved') ?>
        </div>
    </div>

    <div class="auth-right-panel d-none d-lg-flex">
        <div class="auth-right-grid"></div>
        <div class="auth-right-content">
            <div class="auth-right-badge">
                <i data-feather="zap" style="width: 14px; height: 14px;"></i>
                <span><?php ee('Smart Link Platform') ?></span>
            </div>
            <h2 class="auth-right-title"><?php ee('Shorten, track, and scale every link.') ?></h2>
            <p class="auth-right-desc"><?php ee('Start your marketing campaign now and reach your customers efficiently with branded links, dynamic QR codes, and real-time analytics.') ?></p>

            <div class="auth-preview-card">
                <div class="auth-preview-row">
                    <span class="auth-preview-url"><?php echo htmlspecialchars($shortHost ?: 'sumanurl.com', ENT_QUOTES, 'UTF-8') ?>/launch</span>
                    <span class="auth-preview-pill">+148% <?php ee('Clicks') ?></span>
                </div>
                <div class="auth-preview-metrics">
                    <div class="auth-metric-box">
                        <div class="auth-metric-val">99.9%</div>
                        <div class="auth-metric-lbl"><?php ee('Uptime') ?></div>
                    </div>
                    <div class="auth-metric-box">
                        <div class="auth-metric-val"><?php ee('Live') ?></div>
                        <div class="auth-metric-lbl"><?php ee('Analytics') ?></div>
                    </div>
                    <div class="auth-metric-box">
                        <div class="auth-metric-val">QR</div>
                        <div class="auth-metric-lbl"><?php ee('Dynamic') ?></div>
                    </div>
                </div>
            </div>

            <?php if(config("user") && !config("private") && !config("maintenance")): ?>
                <div class="auth-cta-banner">
                    <div>
                        <h6><?php ee("Don't have an account?") ?></h6>
                        <p><?php ee('Create your free account in seconds.') ?></p>
                    </div>
                    <a href="<?php echo route('register') ?>" class="btn btn-primary btn-sm px-3 font-weight-bold text-nowrap"><?php ee('Register') ?></a>
                </div>
            <?php endif ?>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var pwdInput = document.getElementById('input-password');
    var toggleBtn = document.getElementById('toggle-login-password');
    if (pwdInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            var isPassword = pwdInput.type === 'password';
            pwdInput.type = isPassword ? 'text' : 'password';
            toggleBtn.innerHTML = isPassword
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        });
    }
});
</script>
