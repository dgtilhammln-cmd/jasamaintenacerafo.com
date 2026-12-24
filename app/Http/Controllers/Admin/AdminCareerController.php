<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCareerController extends Controller
{
    public function index()
    {
        $items = Career::ordered()->get();
        return view('admin.careers.index', compact('items'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $v = $this->validateCareer($request);
        $slug = !empty($v['slug']) ? Str::slug($v['slug']) : Str::slug($v['title']);
        $base = $slug ?: ('karir-' . time());
        $slug = $base;
        $i = 1;
        while (Career::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        $v['slug'] = $slug;

        Career::create($v);
        return redirect()->route('admin.careers.index')->with('success', 'Lowongan karir baru berhasil ditambahkan.');
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $v = $this->validateCareer($request);
        if (!empty($v['slug'])) {
            $base = Str::slug($v['slug']) ?: ('karir-' . $career->id);
            $slug = $base;
            $i = 1;
            while (Career::where('slug', $slug)->where('id', '!=', $career->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $v['slug'] = $slug;
        } else {
            unset($v['slug']);
        }

        $career->update($v);
        return redirect()->route('admin.careers.index')->with('success', 'Lowongan karir berhasil diperbarui.');
    }

    public function destroy(Career $career)
    {
        $career->delete();
        return back()->with('success', 'Lowongan karir dihapus.');
    }

    private function validateCareer(Request $request): array
    {
        $v = $request->validate([
            'title'                 => 'required|string|max:255',
            'slug'                  => 'nullable|string|max:255|regex:/^[a-z0-9\-]*$/',
            'division'              => 'nullable|string|max:120',
            'location'              => 'required|string|max:200',
            'employment_type'       => 'nullable|string|max:60',
            'summary'               => 'nullable|string|max:2000',
            'responsibilities_text' => 'nullable|string|max:5000',
            'requirements_text'     => 'nullable|string|max:5000',
            'closing_date'          => 'nullable|date',
            'closing_label'         => 'nullable|string|max:120',
            'apply_email'           => 'nullable|email|max:160',
            'meta_title'            => 'nullable|string|max:255',
            'meta_desc'             => 'nullable|string|max:1000',
            'meta_keywords'         => 'nullable|string|max:255',
            'order'                 => 'nullable|integer|min:0',
            'is_active'             => 'boolean',
        ]);

        $splitLines = fn (?string $text) => array_values(array_filter(array_map(
            fn ($line) => trim(preg_replace('/^[\-\*\•\s]+/u', '', trim($line))),
            preg_split('/\r\n|\r|\n/', (string) $text)
        )));

        $v['responsibilities'] = $splitLines($request->responsibilities_text);
        $v['requirements']     = $splitLines($request->requirements_text);
        $v['is_active']        = $request->boolean('is_active', true);
        $v['employment_type']  = $v['employment_type'] ?: 'FULL_TIME';
        $v['apply_email']      = $v['apply_email'] ?: 'office@mse.co.id';
        $v['order']            = (int) ($v['order'] ?? 0);
        unset($v['responsibilities_text'], $v['requirements_text']);

        return $v;
    }
}
