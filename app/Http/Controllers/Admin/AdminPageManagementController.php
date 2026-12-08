<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\HeroSlide;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPageManagementController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $settings = Setting::getAllAsArray();
        $heroSlides = HeroSlide::ordered()->get();
        $clients = Client::ordered()->get();
        $allServices = Service::active()->orderBy('name')->get();
        $activeTab = $request->query('tab', session('active_tab', 'sect-hero'));
        return view('admin.page_management.index', compact('settings', 'heroSlides', 'clients', 'allServices', 'activeTab'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'active_tab']);
        $activeTab = $request->input('active_tab', 'sect-hero');

        // Handle product_manual_ids specifically (in case no checkboxes checked)
        if ($request->has('product_display_type')) {
            $manualIds = $request->input('product_manual_ids', []);
            Setting::set('product_manual_ids', json_encode(array_values(array_filter((array)$manualIds))), 'text', 'page_management');
            unset($data['product_manual_ids']);
        }

        // Ensure header_menus saves even if all items were removed
        if ($request->has('header_menus_present') && !$request->has('header_menus')) {
            Setting::set('header_menus', json_encode([]), 'text', 'page_management');
        }
        unset($data['header_menus_present']);

        // Save normal input fields & JSON arrays
        foreach ($data as $key => $value) {
            if ($key === 'header_menus') {
                $cleanMenus = [];
                foreach ((array) $value as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $label = trim((string) ($item['label'] ?? ''));
                    $url   = trim((string) ($item['url'] ?? '#'));
                    if ($label === '') {
                        continue;
                    }

                    $children = [];
                    if (!empty($item['children']) && is_array($item['children'])) {
                        foreach ($item['children'] as $child) {
                            if (!is_array($child)) {
                                continue;
                            }
                            $cLabel = trim((string) ($child['label'] ?? ''));
                            $cUrl   = trim((string) ($child['url'] ?? '#'));
                            if ($cLabel === '') {
                                continue;
                            }
                            $children[] = [
                                'label' => $cLabel,
                                'url'   => $cUrl !== '' ? $cUrl : '#',
                            ];
                        }
                    }

                    $cleanMenus[] = [
                        'label'    => $label,
                        'url'      => $url !== '' ? $url : '#',
                        'show'     => isset($item['show']) ? (string) $item['show'] : '1',
                        'children' => $children,
                    ];
                }
                Setting::set('header_menus', json_encode($cleanMenus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'text', 'page_management');
                continue;
            }

            if ($key === 'contact_faq' || $key === 'contact_faq_json') {
                $cleanFaqs = [];
                foreach ((array)$value as $item) {
                    if (is_array($item) && (!empty($item['q']) || !empty($item['question']))) {
                        $cleanFaqs[] = [
                            'q'    => $item['q'] ?? ($item['question'] ?? ''),
                            'a'    => $item['a'] ?? ($item['answer'] ?? ''),
                            'show' => isset($item['show']) ? (string)$item['show'] : '1'
                        ];
                    }
                }
                Setting::set('contact_faq_json', json_encode($cleanFaqs), 'text', 'page_management');
                continue;
            }

            if (is_array($value)) {
                // Encode array inputs (cards/items) to JSON string
                $value = json_encode(array_values(array_filter($value)));
            }

            $existing = Setting::where('key', $key)->first();
            $type     = $existing?->type ?? 'text';
            if ($type !== 'image') {
                Setting::set($key, $value ?? '', $type, 'page_management');
            }
        }

        // Sync footer copyright & description aliases
        if ($request->has('footer_copyright')) {
            $cpVal = $request->input('footer_copyright');
            Setting::set('footer_copyright', $cpVal, 'text', 'page_management');
            Setting::set('copyright', $cpVal, 'text', 'page_management');
            Setting::set('copyright_text', $cpVal, 'text', 'page_management');
        }
        if ($request->has('footer_desc')) {
            $fDescVal = $request->input('footer_desc');
            Setting::set('footer_desc', $fDescVal, 'text', 'page_management');
            Setting::set('site_description', $fDescVal, 'text', 'page_management');
        }

        // Handle deletion of breadcrumb background image
        if ($request->has('delete_page_hero_global_bg_image') && $request->input('delete_page_hero_global_bg_image') == '1') {
            Setting::set('page_hero_global_bg_image', '', 'image', 'page_management');
            Setting::set('breadcrumb_bg', '', 'image', 'page_management');
        }

        // Save image file uploads
        foreach ($request->allFiles() as $key => $file) {
            if (!$file->isValid()) continue;
            $path = $this->storeWebP($file, 'pages', 1920, 1080, 85);
            Setting::set($key, $path, 'image', 'page_management');
            if ($key === 'page_hero_global_bg_image') {
                Setting::set('breadcrumb_bg', $path, 'image', 'page_management');
            }
        }

        Setting::clearCache();
        return redirect()->route('admin.page_management', ['tab' => $activeTab])->with('success', 'Halaman berhasil diperbarui!')->with('active_tab', $activeTab);
    }
}

