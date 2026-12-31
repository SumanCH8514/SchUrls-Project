<?php

namespace Helpers;

use Core\DB;
use Core\Helper;
use Core\Email;
use Core\View;
use Core\Localization;

final class Emails {
    
    /**
     * Setup Email
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @return void
     */
    public static function setup(){

        if(config('smtp')){
            
            // Mailgun
            if(isset(config('smtp')->provider) && config('smtp')->provider =='mailgun'){

                $mailer = Email::factory('mailgun', [
                    'key' => config('smtp')->mailgunapi,
                    'domain' => config('smtp')->mailgundomain,
                ]);

            }
            else if(isset(config('smtp')->provider) && config('smtp')->provider =='sendgrid'){

                $mailer = Email::factory('sendgrid', [
                    'key' => config('smtp')->sendgridapi
                ]);

            }
            else if(isset(config('smtp')->provider) && config('smtp')->provider =='postmark'){

                $mailer = Email::factory('postmark', [
                    'key' => config('smtp')->postmarkapi
                ]);

            }
            else if(isset(config('smtp')->provider) && config('smtp')->provider =='mailchimp'){

                $mailer = Email::factory('mailchimp', [
                    'key' => config('smtp')->mailchimpapi
                ]);

            }
            else if(isset(config('smtp')->host)){
                $mailer = Email::factory('smtp', [
                    'username' => config('smtp')->user,
                    'password' => config('smtp')->pass,
                    'host' => config('smtp')->host,
                    'port' => config('smtp')->port
                ]);
            }
        } else {
            $mailer = Email::factory();
        }

        $mailer->from([config('email'), config('title')])
               ->template(View::$path.'/email.php');
        
        return $mailer;
    }
    /**
     * Approve url
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param [type] $link
     * @return void
     */
    public static function approveURL($link){

        $mailer = self::setup();

        $message = '<p>A url was shortened on your website but since you have enabled manual approval, you need to review it and approve it.</p>
                    <p><strong>Short URL</strong>: '.\Helpers\App::shortRoute($link->domain, $link->custom.$link->alias).'</p>
                    <p><strong>Long URL</strong>: '.$link->url.'</p>
                    ';

        $mailer->to(config('email'))
                ->send([
                    'subject' => '['.config("title").'] '.e('Please verify and approve this url'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Send an email to validate new email
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function renewEmail($user){       
    
        $mailer = self::setup();

        $activate = route('activate', [$user->uniquetoken]);

        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['activation']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  $activate, $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Please verify your email'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Send an email to new registered user
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function registered($user){
        
        $mailer = self::setup();

        $activate = route('activate', [$user->uniquetoken]);

        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['registration']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace("{user.activation}", "", $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  "", $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Registration has been successful'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Send a reset password email
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function reset($user){
        
        $mailer = self::setup();
    
        $code = $user->uniquetoken.'-'.md5(AuthToken.": Expires on".strtotime(date('Y-m-d')));

        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['passwordreset']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace("{user.activation}",  route('reset', [$code]) , $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  route('reset', [$code]), $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Password Reset Instructions'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Activate account
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function activate($user){
        
        $mailer = self::setup();
    
        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['success']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  "", $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Your email has been verified'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Change Password Email
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function passwordChanged($user){
        
        $mailer = self::setup();
    
        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Your password was changed.'),
                    'message' => function($template, $data) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => e('Your password was changed. If you did not change your password, please contact us as soon as possible.'), 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Send Payment Notification
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function affiliatePayment($user, $amount){
        
        $mailer = self::setup();

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('You just got paid!'),
                    'message' => function($template, $data) use ($amount) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => e('You just got paid {amount} via PayPal for being an awesome affiliate!', null, ['amount' => $amount]), 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Invite User
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function invite($user){
                
        $mailer = self::setup();
        
        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['teaminvitation']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace(["https://{user.invite}", "http://{user.invite}", "{user.invite}"],  route('invited', $user->uniquetoken), $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('You have been invited to join our team'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Canceled
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function canceled($user){
        
        $mailer = self::setup();

        $mailer->from([config('email'), config('title')])
               ->template(View::$path.'/email.php');

        $message = '<p>'.e('Your subscription has been canceled because we have not received any payments on the due date. This might be because your credit card was declined or there is an issue with your account.</p><p>If you would like to reactivate your subscription, please contact us.').'</p>';

        $mailer->to($user->email)
                ->send([
                    'subject' => e('Your subscription has been canceled'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => $title]);
                    }
                ]);         
    }
    /**
     * Remind user
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function remind($user){
        
        $mailer = self::setup();

        $mailer->from([config('email'), config('title')])
               ->template(View::$path.'/email.php');

        $message = '<p>Hey '.$user['username'].'</p>
                    <p>This is a simple reminder that your trial will end on '.date('d M Y', strtotime($user['expiration'])).'.</p>
                    <p>Please <a href="'.route('pricing', ['utm_source'=> 'email', 'utm_medium' => 'email', 'utm_campaign' => 'reminder']).'">renew</a> it if you wish to continue using all the amazing tools we provide you.</p>';

        $mailer->to($user['email'])
                ->send([
                    'subject' => e('Your trial will end soon!'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => $title]);
                    }
                ]);         
    }
    /**
     * Notify Admin
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param array $array
     * @return void
     */
    public static function notifyAdmin(array $array){

        $mailer = self::setup();

        $mailer->from([config('email'), config('title')])
               ->template(View::$path.'/email.php');
 
        $mailer->to(config('email'))
                ->send([
                    'subject' => $array['subject'] ?? e('Admin notification'),
                    'message' => function($template, $data) use ($array) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $array['message'], 'brand' => $title]);
                    }
                ]);
    }

    public static function domainAdded($user, $domain){

        $userName = htmlspecialchars((string) (!empty($user->name) ? $user->name : (!empty($user->username) ? $user->username : $user->email)), ENT_QUOTES, 'UTF-8');
        $userEmail = htmlspecialchars((string) ($user->email ?? ''), ENT_QUOTES, 'UTF-8');
        $domainName = htmlspecialchars((string) ($domain->domain ?? ''), ENT_QUOTES, 'UTF-8');

        $cfSaas = is_object(config('cloudflare_saas')) ? config('cloudflare_saas') : null;
        $dnsTarget = ($cfSaas && !empty($cfSaas->enabled) && !empty($cfSaas->cname)) ? $cfSaas->cname : (config('serverip') ?: 'domains.sumanonline.com');
        $dnsTargetEsc = htmlspecialchars((string) $dnsTarget, ENT_QUOTES, 'UTF-8');

        try {
            self::notifyAdmin([
                'subject' => e('New Branded Domain Added: ') . ($domain->domain ?? ''),
                'message' => '<p>' . e('A user has added a new branded domain to the platform:') . '</p>'
                    . '<p><strong>' . e('User:') . '</strong> ' . $userName . ' (' . $userEmail . ')<br>'
                    . '<strong>' . e('Domain:') . '</strong> ' . $domainName . '</p>'
                    . '<p>' . e('Please verify DNS and SSL status if needed.') . '</p>'
            ]);
        } catch(\Throwable $e) {
            \GemError::log('Domain admin email: ' . $e->getMessage());
        }

        if(empty($user->email)) return;

        try {
            $mailer = self::setup();
            $userMessage = '<p>' . e('Hi') . ' ' . $userName . ',</p>'
                . '<p>' . e('Your domain') . ' <strong>' . $domainName . '</strong> ' . e('has been successfully added as a branded domain on') . ' <strong>' . htmlspecialchars((string) config('title'), ENT_QUOTES, 'UTF-8') . '</strong>.</p>'
                . '<p>' . e('If you have already configured your DNS record pointing to') . ' <code>' . $dnsTargetEsc . '</code>, ' . e('your domain and SSL certificate will typically be activated within a few minutes (or up to 36 hours depending on DNS propagation).') . '</p>'
                . '<p><a href="' . route('domain') . '">' . e('Manage your Branded Domains') . '</a></p>';

            $mailer->to($user->email)
                ->send([
                    'subject' => e('Your branded domain has been added'),
                    'message' => function($template, $data) use ($userMessage) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $userMessage, 'brand' => $title]);
                    }
                ]);
        } catch(\Throwable $e) {
            \GemError::log('Domain user email: ' . $e->getMessage());
        }
    }

    public static function domainDeleted($user, $domain){

        $userName = htmlspecialchars((string) (!empty($user->name) ? $user->name : (!empty($user->username) ? $user->username : ($user->email ?? ''))), ENT_QUOTES, 'UTF-8');
        $userEmail = htmlspecialchars((string) ($user->email ?? ''), ENT_QUOTES, 'UTF-8');
        $domainName = htmlspecialchars((string) ($domain->domain ?? ''), ENT_QUOTES, 'UTF-8');

        try {
            self::notifyAdmin([
                'subject' => e('Branded Domain Deleted: ') . ($domain->domain ?? ''),
                'message' => '<p>' . e('A user has removed a branded domain from the platform:') . '</p>'
                    . '<p><strong>' . e('User:') . '</strong> ' . $userName . ' (' . $userEmail . ')<br>'
                    . '<strong>' . e('Domain:') . '</strong> ' . $domainName . '</p>'
            ]);
        } catch(\Throwable $e) {
            \GemError::log('Domain delete admin email: ' . $e->getMessage());
        }

        if(empty($user->email)) return;

        try {
            $mailer = self::setup();
            $userMessage = '<p>' . e('Hi') . ' ' . $userName . ',</p>'
                . '<p>' . e('Your branded domain') . ' <strong>' . $domainName . '</strong> ' . e('has been removed from your') . ' <strong>' . htmlspecialchars((string) config('title'), ENT_QUOTES, 'UTF-8') . '</strong> ' . e('account.') . '</p>'
                . '<p>' . e('Any short links previously using this domain have been unlinked from it.') . '</p>';

            $mailer->to($user->email)
                ->send([
                    'subject' => e('Your branded domain has been removed'),
                    'message' => function($template, $data) use ($userMessage) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $userMessage, 'brand' => $title]);
                    }
                ]);
        } catch(\Throwable $e) {
            \GemError::log('Domain delete user email: ' . $e->getMessage());
        }
    }
    /**
     * Reset 2FA
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.0
     * @param Models\User $user
     * @return void
     */
    public static function reset2FA($user){       
    
        $mailer = self::setup();

        $activate = route('reset2fa', [$user->uniquetoken]).'?token='.md5('2FA.Reset.'.AuthToken.'.'.$user->id);

        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $message = str_replace("{site.title}", config("title"), $strings['verify2fa']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  $activate, $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('Please verify your email to reset your 2FA'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
    /**
     * Send New IP Email
     *
     * @author GemPixel <https://gempixel.com> 
     * @version 7.4.3
     * @param [type] $user
     * @return void
     */
    public static function newip($user){       
    
        $mailer = self::setup();

        if(file_exists(LOCALE.'/'.Localization::locale().'/email.php')){
            $sample = include(LOCALE.'/'.Localization::locale().'/email.php');
        }else {
            $sample = include(LOCALE.'/email.php');
        }

        $strings = $sample['data'];

        $request = request();

        $message = str_replace("{site.title}", config("title"), $strings['newip']);
        $message = str_replace("{site.link}", config("url"), $message);
        $message = str_replace("{user.username}", $user->username ?? '', $message);
        $message = str_replace(["https://{user.activation}", "http://{user.activation}", "{user.activation}"],  '', $message);
        $message = str_replace("{user.email}", $user->email, $message);
        $message = str_replace("{user.date}", date("d-m-Y"), $message);	
        $message = str_replace("{ip}", $request->ip(), $message);	

        $location = $request->country();
        $message = str_replace("{location}", (isset($location['city']) ? $location['city'].', ' : '').''.($location['country'] ?? 'Unknown').'', $message);	
        $message = str_replace("{datetime}", date("d-m-Y H:i"), $message);	

        $mailer->to($user->email)
                ->send([
                    'subject' => '['.config("title").'] '.e('A new login has been made from a new device'),
                    'message' => function($template, $data) use ($message) {
                        if(config('logo')){
                            $title = '<img align="center" alt="'.config('title').'" border="0" class="center autowidth" src="'.uploads(config('logo')).'" style="text-decoration: none; -ms-interpolation-mode: bicubic; border: 0; height: auto; width: 100%; max-width: 166px; display: block;" title="'.config('title').'" width="166"/>';
                        } else {
                            $title = '<h3>'.config('title').'</h3>';
                        }
                        return Email::parse($template, ['content' => $message, 'brand' => '<a href="'.config('url').'">'.$title.'</a>']);
                    }
                ]);
    }
}