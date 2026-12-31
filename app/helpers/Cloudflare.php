<?php

namespace Helpers;

use Core\Http;

final class Cloudflare {

    private static function settings(){
        $cfg = config('cloudflare_saas');
        if(is_string($cfg)){
            $cfg = json_decode($cfg);
        }
        return is_object($cfg) ? $cfg : (object) [];
    }

    public static function zoneId(){
        $cfg = self::settings();
        if(!empty($cfg->zone_id)){
            return trim($cfg->zone_id);
        }
        return trim((string) getenv('CF_ZONE_ID'));
    }

    public static function apiToken(){
        $cfg = self::settings();
        if(!empty($cfg->api_token)){
            return trim($cfg->api_token);
        }
        return trim((string) getenv('CF_API_TOKEN'));
    }

    public static function isEnabled(){
        $cfg = self::settings();
        $enabled = !empty($cfg->enabled);
        return ($enabled || (self::zoneId() !== '' && self::apiToken() !== ''))
            && self::zoneId() !== ''
            && self::apiToken() !== '';
    }

    public static function extractHostname($domain){
        $domain = trim((string) $domain);
        if($domain === '') return '';
        if(!preg_match('#^https?://#i', $domain)){
            $domain = 'https://' . $domain;
        }
        $host = parse_url($domain, PHP_URL_HOST);
        if(!$host) return '';
        $ascii = function_exists('idn_to_ascii') ? idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) : $host;
        return strtolower(trim($ascii ?: $host, '.'));
    }

    public static function addCustomHostname($domain){
        if(!self::isEnabled()) return false;

        $hostname = self::extractHostname($domain);
        if($hostname === '') return false;

        $url = 'https://api.cloudflare.com/client/v4/zones/' . rawurlencode(self::zoneId()) . '/custom_hostnames';

        $response = Http::url($url)
            ->withHeaders([
                'Authorization' => 'Bearer ' . self::apiToken(),
                'Content-Type' => 'application/json'
            ])
            ->body([
                'hostname' => $hostname,
                'ssl' => [
                    'method' => 'http',
                    'type' => 'dv',
                    'settings' => [
                        'min_tls_version' => '1.2'
                    ]
                ]
            ])
            ->post(['timeout' => 15]);

        $body = $response->bodyObject();
        if(!$body || empty($body->success)){
            $err = isset($body->errors[0]->message) ? $body->errors[0]->message : $response->getBody();
            \GemError::log('Cloudflare addCustomHostname (' . $hostname . '): ' . (string) $err);
            return false;
        }

        return true;
    }

    public static function deleteCustomHostname($domain){
        if(!self::isEnabled()) return false;

        $hostname = self::extractHostname($domain);
        if($hostname === '') return false;

        $baseUrl = 'https://api.cloudflare.com/client/v4/zones/' . rawurlencode(self::zoneId()) . '/custom_hostnames';

        $lookup = Http::url($baseUrl . '?hostname=' . urlencode($hostname))
            ->withHeaders([
                'Authorization' => 'Bearer ' . self::apiToken(),
                'Content-Type' => 'application/json'
            ])
            ->get(['timeout' => 15]);

        $body = $lookup->bodyObject();
        if(!$body || empty($body->success) || empty($body->result) || !is_array($body->result)){
            return false;
        }

        foreach($body->result as $item){
            if(isset($item->id) && isset($item->hostname) && strtolower($item->hostname) === $hostname){
                Http::url($baseUrl . '/' . rawurlencode($item->id))
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . self::apiToken(),
                        'Content-Type' => 'application/json'
                    ])
                    ->delete(['timeout' => 15]);
            }
        }

        return true;
    }
}
