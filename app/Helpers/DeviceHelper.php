<?php
namespace App\Helpers;

use Jenssegers\Agent\Agent;

class DeviceHelper
{
    public static function getDeviceArray($resolution = null)
    {
        $agent = new Agent();

        return [
            'device'   => $agent->device(),
            'browser'  => $agent->browser(),
            'browser_version' => $agent->version($agent->browser()),
            'platform' => $agent->platform(),
            'platform_version' => $agent->version($agent->platform()),
            'is_mobile' => $agent->isMobile(),
            'resolution' => $resolution
        ];
    }

    public static function deviceFingerprint(array $device)
    {
        // بصيغة نصية ثابتة للمقارنة — يمكنك تخصيص طريقة ال fingerprinting إن رغبت
        return strtolower(
            trim("{$device['device']}_{$device['browser']}_{$device['browser_version']}_{$device['platform']}_{$device['platform_version']}_{$device['resolution']}")
        );
    }
}
