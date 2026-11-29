<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rename all "Produk" / "Katalog" labels to "Layanan" in the settings table.
 * ⚠️  SAFE: does NOT touch testimonials table.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        // --- helper: update single setting key ---------------------------------
        $set = function (string $key, string $value): void {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now()]);
        };

        // --- helper: get current setting value ---------------------------------
        $get = function (string $key, string $default = ''): string {
            $row = DB::table('settings')->where('key', $key)->first();
            return $row ? (string) $row->value : $default;
        };

        // 1. Hero badge label on /product page
        $set('page_product_hero_label', 'LAYANAN KAMI');

        // 2. Hero title on /product page
        $heroTitle = $get('page_product_hero_title', '');
        if (empty($heroTitle) || stripos($heroTitle, 'produk') !== false || stripos($heroTitle, 'katalog') !== false) {
            $set('page_product_hero_title', "Layanan Maintenance & Rekayasa Kelistrikan");
        }

        // 3. Product section title on homepage
        $sectionTitle = $get('product_section_title', '');
        if (empty($sectionTitle) || stripos($sectionTitle, 'produk') !== false || stripos($sectionTitle, 'katalog') !== false) {
            $set('product_section_title', 'Layanan Kami');
        }

        // 4. CTA button text on homepage product section
        $ctaText = $get('product_cta1_text', '');
        if (empty($ctaText) || stripos($ctaText, 'produk') !== false || stripos($ctaText, 'katalog') !== false) {
            $set('product_cta1_text', 'Lihat Semua Layanan');
        }

        // 5. Meta title for services page
        $metaTitle = $get('meta_title_services', '');
        if (empty($metaTitle) || stripos($metaTitle, 'daftar produk') !== false || stripos($metaTitle, 'katalog') !== false) {
            $comp = $get('company_name', 'PT. Mardika Sarana Engineering');
            $set('meta_title_services', "Layanan Maintenance & Rekayasa Trafo | {$comp}");
        }

        // 6. Meta description for services page
        $metaDesc = $get('meta_desc_services', '');
        if (empty($metaDesc) || stripos($metaDesc, 'produk dan layanan') !== false) {
            $set('meta_desc_services', 'Layanan pemeliharaan transformator, filtrasi oli trafo online, pengujian gardu induk & switchgear oleh tenaga ahli bersertifikasi SNI & IEC di seluruh Indonesia.');
        }

        // 7. Header menus JSON — replace any "Produk" / "Katalog" label with "Layanan"
        $rawMenus = $get('header_menus', '');
        if (!empty($rawMenus)) {
            $menus = json_decode($rawMenus, true);
            if (is_array($menus)) {
                $changed = false;
                foreach ($menus as &$item) {
                    $lbl = strtolower($item['label'] ?? '');
                    if ($lbl === 'produk' || $lbl === 'katalog' || str_contains($lbl, 'produk') || str_contains($lbl, 'katalog')) {
                        $item['label'] = 'Layanan';
                        $changed = true;
                    }
                }
                unset($item);
                if ($changed) {
                    $set('header_menus', json_encode($menus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                }
            }
        }

        // 8. Footer col 1 links — replace "/produk" path with "/product"
        $footerLinks = $get('footer_col_1_links', '');
        if (!empty($footerLinks) && (stripos($footerLinks, 'produk') !== false || stripos($footerLinks, 'katalog') !== false)) {
            $lines = explode("\n", $footerLinks);
            $newLines = array_map(function (string $line): string {
                // Replace label part that says Produk/Katalog
                $line = preg_replace('/Produk\s*\|/i', 'Layanan |', $line);
                $line = preg_replace('/Katalog\s*\|/i', 'Layanan |', $line);
                // Update URL path
                $line = str_replace('| /produk', '| /product', $line);
                return $line;
            }, $lines);
            $set('footer_col_1_links', implode("\n", $newLines));
        }
    }

    public function down(): void
    {
        // No rollback — labels are cosmetic; revert manually via admin if needed.
    }
};
