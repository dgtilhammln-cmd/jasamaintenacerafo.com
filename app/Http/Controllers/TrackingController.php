<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    private array $allowedTypes = ['wa_click', 'phone_click', 'email_click', 'contact_form', 'ai_visit', 'gps_location'];

    public function track(Request $request, string $type)
    {
        if (!in_array($type, $this->allowedTypes)) {
            return response()->json(['ok' => false], 400);
        }

        if ($type === 'gps_location') {
            $city        = trim((string) $request->input('city', ''));
            $countryCode = strtoupper(trim((string) $request->input('country_code', 'ID')));
            $label       = $city !== '' ? ($city . ', ' . ($countryCode ?: 'ID')) : trim((string) $request->input('location', ''));

            if ($label !== '') {
                AnalyticsEvent::updateGpsLocation($label);
            }

            return response()->json(['ok' => true, 'location' => $label]);
        }

        if ($type === 'ai_visit') {
            $url      = $request->input('url', $request->header('referer'));
            $referrer = $request->input('referrer', $request->header('referer'));
            $aiSource = AnalyticsEvent::detectAiSource($url, $referrer);

            if (!$aiSource) {
                return response()->json(['ok' => true, 'ai_source' => null]);
            }

            $ip = AnalyticsEvent::resolveVisitorIp();
            $alreadyRecorded = AnalyticsEvent::ofType('pageview')
                ->where('ip_address', $ip)
                ->where('ai_source', $aiSource)
                ->where('created_at', '>=', now()->subSeconds(30))
                ->exists();

            if (!$alreadyRecorded) {
                AnalyticsEvent::record('pageview', $url, [
                    'referrer'  => $referrer,
                    'ai_source' => $aiSource,
                ]);
            }

            return response()->json(['ok' => true, 'ai_source' => $aiSource]);
        }

        if (AnalyticsEvent::isBotUserAgent($request->userAgent())) {
            return response()->json(['ok' => true, 'skipped' => 'bot']);
        }

        AnalyticsEvent::record($type, $request->input('url', $request->header('referer')));

        return response()->json(['ok' => true]);
    }
}
