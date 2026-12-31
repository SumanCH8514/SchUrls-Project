<?php

namespace Helpers;

use Core\Http;

final class Captcha {
    private $captcha = null;
    private $error = false;

    public static function systems($system = null){

        $list = [
            1 => [
                'name' => 'reCaptcha v3',
                'display' => [Captcha::class, 'reCaptchaV3Display'],
                'validate' => [Captcha::class, 'reCaptchaValidate']
            ],
            3 => [
                'name' => 'reCaptcha v2',
                'display' => [Captcha::class, 'reCaptchaV2Display'],
                'validate' => [Captcha::class, 'reCaptchaValidate']
            ],
            4 => [
                'name' => 'hCaptcha',
                'display' => [Captcha::class, 'hCaptchaDisplay'],
                'validate' => [Captcha::class, 'hCaptchaValidate']
            ],
            5 => [
                'name' => 'Turnstile',
                'display' => [Captcha::class, 'turnstileDisplay'],
                'validate' => [Captcha::class, 'turnstileValidate']
            ]
        ];

        if($extended = \Core\Plugin::dispatch('captcha.extend')){
            foreach($extended as $fn){
                $list = array_merge($list, $fn);
            }
        }

        if(isset($list[$system])) return $list[$system];

        return $list;
    }

    public function __construct(){

        $systems = self::systems();

        if(isset($systems[config('captcha')])) {
            $this->captcha = $systems[config('captcha')];
        } else {
            $this->error = true;
        }
    }

    public static function display($action = null){

        if(config('captcha') == 0) return false;

        $captcha = new self();

        if($captcha->error) return false;

        return \call_user_func($captcha->captcha['display'], $action);
    }

    public function validate($request){

        if(config('captcha') == 0 || $this->error) return true;

        return \call_user_func($this->captcha['validate'], $request);
    }

    public static function reCaptchaValidate($request){

        $response = $request->get("g-recaptcha-response");

        if(empty($response)) throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");

        $validation = Http::url('https://www.google.com/recaptcha/api/siteverify')->body([
            'secret' => config('captcha_private'),
            'remoteip' => $request->server('remote_addr'),
            'response' => $response
        ])->post();

        $body = $validation->bodyObject();

        if(!$body || empty($body->success)) {
            throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");
        }

        return true;
    }

    public static function reCaptchaV2Display($action = null){

        return '<div class="g-recaptcha mb-3 mt-2" data-sitekey="'.config('captcha_public').'"'.(\Helpers\App::isDark() ? ' data-theme="dark"' : '').''.($action ? ' data-action="'.$action.'"' : '').'></div>
                <script src="https://www.google.com/recaptcha/api.js?hl='.\Core\Localization::locale().'" async defer></script>
                <script>
                    var recaptcha = () => {
                        if (typeof grecaptcha !== "undefined") {
                            return grecaptcha.reset();
                        }
                    }
                </script>';
    }

    public static function reCaptchaV3Display($action = null){

        $rand = \Core\Helper::rand(15);
        $key = config('captcha_public');
        $safeAction = $action ? preg_replace('/[^a-zA-Z0-9_\/]/', '', $action) : 'login';

        return "<div data-id=\"{$rand}\" class=\"mb-3\"></div><script id=\"grecaptcha-script-{$rand}\" src=\"https://www.google.com/recaptcha/api.js?hl=".\Core\Localization::locale()."&render={$key}\" async defer></script>
                <script>
                    (function () {
                        var container = document.querySelector('[data-id=\"{$rand}\"]');
                        var tokenTimestamp = 0;
                        var setToken = function (token) {
                            if (container) {
                                container.innerHTML = '<input type=\"hidden\" name=\"g-recaptcha-response\" value=\"' + token + '\" />';
                                tokenTimestamp = Date.now();
                            }
                        };
                        window.recaptcha = function (cb) {
                            if (typeof grecaptcha === 'undefined') {
                                if (typeof cb === 'function') cb();
                                return;
                            }
                            grecaptcha.execute('{$key}', {action: '{$safeAction}'}).then(function(token) {
                                setToken(token);
                                if (typeof cb === 'function') cb();
                            });
                        };
                        var initRecaptcha = function () {
                            if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.ready === 'function') {
                                grecaptcha.ready(function () { window.recaptcha(); });
                            }
                        };
                        var scriptEl = document.getElementById('grecaptcha-script-{$rand}');
                        if (typeof grecaptcha !== 'undefined') {
                            initRecaptcha();
                        } else if (scriptEl) {
                            scriptEl.addEventListener('load', initRecaptcha);
                        }
                        if (container) {
                            var form = container.closest('form');
                            if (form) {
                                form.addEventListener('submit', function (e) {
                                    var input = container.querySelector('input[name=\"g-recaptcha-response\"]');
                                    var isStale = !input || !input.value || (Date.now() - tokenTimestamp > 90000);
                                    if (isStale && typeof grecaptcha !== 'undefined' && typeof grecaptcha.execute === 'function') {
                                        e.preventDefault();
                                        grecaptcha.ready(function () {
                                            window.recaptcha(function () {
                                                form.submit();
                                            });
                                        });
                                    }
                                });
                            }
                        }
                    })();
                </script>";
    }

    public static function hCaptchaDisplay($action = null){
        return '<div class="h-captcha mb-3 mt-2" data-sitekey="'.config('captcha_public').'"'.(\Helpers\App::isDark() ? ' data-theme="dark"' : '').''.($action ? ' data-action="'.$action.'"' : '').'></div>
                <script src="https://js.hcaptcha.com/1/api.js?hl='.\Core\Localization::locale().'" async defer></script>
                <script>
                    var recaptcha = () => {
                        if (typeof hcaptcha !== "undefined") {
                            return hcaptcha.reset();
                        }
                    }
                </script>';
    }

    public static function hCaptchaValidate($request){

        $response = $request->get('h-captcha-response') ?: $request->get('g-recaptcha-response');

        if(empty($response)) throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");

        $validation = Http::url('https://api.hcaptcha.com/siteverify')->body([
            'secret' => config('captcha_private'),
            'remoteip' => $request->server('remote_addr'),
            'response' => $response
        ])->post();

        $body = $validation->bodyObject();

        if(!$body || empty($body->success)) {
            throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");
        }

        return true;
    }

    public static function turnstileDisplay($action = null){
        return '<div class="cf-turnstile mb-3 mt-2" data-sitekey="'.config('captcha_public').'" data-language="'.\Core\Localization::locale().'"'.(\Helpers\App::isDark() ? ' data-theme="dark"' : '').''.($action ? ' data-action="'.$action.'"' : '').'></div>
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                <script>
                    var recaptcha = () => {
                        if (typeof turnstile !== "undefined") {
                            return turnstile.reset();
                        }
                    }
                </script>';
    }

    public static function turnstileValidate($request){

        $response = $request->get("cf-turnstile-response");

        if(empty($response)) throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");

        $validation = Http::url('https://challenges.cloudflare.com/turnstile/v0/siteverify')->body([
            'secret' => config('captcha_private'),
            'remoteip' => $request->server('remote_addr'),
            'response' => $response
        ])->post();

        $body = $validation->bodyObject();

        if(!$body || empty($body->success)) {
            throw new \Exception(e("The captcha did not validate. Please try again.")."<script>recaptcha()</script>");
        }

        return true;
    }
}
