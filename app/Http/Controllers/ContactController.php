<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\WaSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllAsArray();
        $wa       = WaSetting::primary();

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_contact'] ?? ('Hubungi Kami | ' . $comp),
            'description' => $settings['meta_desc_contact'] ?? ($tagline ?: ('Hubungi ' . $comp . ' untuk konsultasi dan informasi lebih lanjut.')),
            'keywords'    => $settings['meta_keywords_contact'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('contact'),
        ];

        $defaultFaqs = [
            [
                'q' => 'Apakah PT. Mardika Sarana Engineering melayani filtrasi minyak trafo tanpa pemadaman listrik?',
                'a' => 'Ya, kami melayani purifikasi dan degasifikasi minyak transformator secara online (live transformer) menggunakan unit High Vacuum Oil Purifier modern, sehingga operasional pabrik atau fasilitas Anda tetap berjalan lancar tanpa downtime.'
            ],
            [
                'q' => 'Layanan apa saja yang disediakan untuk pemeliharaan gardu induk dan trafo?',
                'a' => 'Kami melayani konstruksi gardu induk GIS/AIS, testing & commissioning relai proteksi, pengujian tegangan tembus minyak isolasi (breakdown voltage), uji DGA, pengujian tahanan isolasi/winding, pengujian gas SF6, dan overhaul transformator tenaga.'
            ],
            [
                'q' => 'Apakah PT. Mardika Sarana Engineering memiliki sertifikasi resmi?',
                'a' => 'Ya, perusahaan kami beroperasi dengan sistem manajemen mutu dan keselamatan kerja bersertifikat ISO, serta didukung oleh tenaga engineer dan teknisi berpengalaman di bidang tegangan tinggi dan bersertifikat keahlian.'
            ],
            [
                'q' => 'Apakah melayani proyek atau panggilan darurat di luar wilayah Jawa Timur?',
                'a' => 'Tentu. Kami melayani proyek di seluruh wilayah Indonesia dari Sabang sampai Merauke, dan tim kami siap dimobilisasi dengan cepat untuk kebutuhan penanganan darurat maupun pemeliharaan preventif berkala.'
            ],
            [
                'q' => 'Bagaimana prosedur konsultasi teknis dan permintaan penawaran harga?',
                'a' => 'Untuk konsultasi teknis, survei lapangan, dan permintaan penawaran harga resmi (RAB), silakan klik tombol WhatsApp di pojok kanan bawah layar untuk terhubung langsung dengan tim engineer kami, atau kunjungi langsung <a href="/kontak" style="color:#DC2626;font-weight:700;text-decoration:underline;">Halaman Kontak</a> kami.'
            ]
        ];

        $rawContactFaqs = $settings['contact_faq_json'] ?? null;
        $faq = [];
        if (!empty($rawContactFaqs)) {
            $parsed = is_string($rawContactFaqs) ? json_decode($rawContactFaqs, true) : $rawContactFaqs;
            if (is_array($parsed) && count($parsed) > 0) {
                foreach (array_slice($parsed, 0, 5) as $item) {
                    $q = $item['q'] ?? ($item['question'] ?? '');
                    $a = $item['a'] ?? ($item['answer'] ?? '');
                    $show = $item['show'] ?? '1';
                    if (!empty($q) && !empty($a) && ($show == '1' || $show === true || $show === 'on')) {
                        $faq[] = ['q' => $q, 'a' => $a];
                    }
                }
            }
        }

        if (empty($faq)) {
            $faq = $defaultFaqs;
        }

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'FAQPage',
            'mainEntity' => collect($faq)->map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->toArray(),
        ]);

        return view('contact.index', compact('settings', 'wa', 'seo', 'faq', 'schema'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|min:2|max:100',
            'company'   => 'nullable|max:100',
            'email'     => 'required|email|max:100',
            'phone'     => 'required|min:8|max:20',
            'product'   => 'nullable|max:100',
            'message'   => 'required|min:10|max:2000',
        ]);

        // Log to database (analytics)
        \App\Models\AnalyticsEvent::record('contact_form', route('contact'), [
            'page_title' => 'Contact Form - ' . $validated['name'],
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera. Atau langsung chat via WhatsApp untuk respon lebih cepat.');
    }
}
