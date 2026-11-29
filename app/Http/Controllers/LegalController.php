<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class LegalController extends Controller
{
    public function terms()
    {
        $settings = Setting::getAllAsArray();
        $comp = $settings['company_name'] ?? 'PT. Mardika Sarana Engineering';

        $seo = [
            'title'       => 'Syarat & Ketentuan (Terms & Conditions) | ' . $comp,
            'description' => 'Syarat dan ketentuan layanan maintenance transformator, filtrasi oli trafo, dan rekayasa kelistrikan PT. Mardika Sarana Engineering.',
            'keywords'    => 'terms and conditions, syarat dan ketentuan, mse, mardika sarana engineering',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => url('/terms-and-conditions'),
        ];

        return view('legal.terms', compact('settings', 'seo', 'comp'));
    }

    public function privacy()
    {
        $settings = Setting::getAllAsArray();
        $comp = $settings['company_name'] ?? 'PT. Mardika Sarana Engineering';

        $seo = [
            'title'       => 'Kebijakan Privasi (Privacy Policy) | ' . $comp,
            'description' => 'Kebijakan privasi dan perlindungan data pelanggan serta mitra kerja PT. Mardika Sarana Engineering.',
            'keywords'    => 'privacy policy, kebijakan privasi, mse, perlindungan data',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => url('/privacy-policy'),
        ];

        return view('legal.privacy', compact('settings', 'seo', 'comp'));
    }
}
