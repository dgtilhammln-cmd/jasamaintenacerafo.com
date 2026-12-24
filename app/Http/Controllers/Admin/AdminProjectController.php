<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $search   = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $year     = trim((string) $request->query('year', ''));
        $status   = trim((string) $request->query('status', ''));

        $query = Project::query();

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('title', 'like', $like)
                    ->orWhere('client', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('slug', 'like', $like);
            });
        }
        if ($category !== '') {
            $query->where('category', $category);
        }
        if ($year !== '' && is_numeric($year)) {
            $query->where('year', (int) $year);
        }
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'archived') {
            $query->where('is_active', false);
        }

        $items      = $query->ordered()->paginate(25)->withQueryString();
        $categories = Project::select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $years      = Project::select('year')->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');

        $stats = [
            'total'    => Project::count(),
            'active'   => Project::where('is_active', true)->count(),
            'archived' => Project::where('is_active', false)->count(),
            'featured' => Project::where('is_featured', true)->count(),
            'latest'   => Project::max('year') ?? date('Y'),
        ];

        return view('admin.projects.index', compact('items', 'categories', 'years', 'search', 'category', 'year', 'status', 'stats'));
    }

    public function create()
    {
        $categories = Project::select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        if ($categories->isEmpty()) {
            $categories = collect(['Maintenance', 'Testing & Commissioning', 'Construction', 'Electrical', 'Civil', 'Pengadaan', 'Sewa Alat', 'Uji Lab']);
        }
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $v = $this->validateProject($request);

        $slug = !empty($v['slug']) ? Str::slug($v['slug']) : Str::slug($v['title']);
        $base = $slug ?: ('project-' . time());
        $slug = $base;
        $i = 1;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        $v['slug'] = $slug;

        if ($request->hasFile('image')) {
            $v['image'] = $this->storeWebP($request->file('image'), 'projects', 1280, 720);
        }

        Project::create($v);

        return redirect()->route('admin.projects.index')->with('success', 'Proyek baru berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        $categories = Project::select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        if ($categories->isEmpty()) {
            $categories = collect(['Maintenance', 'Testing & Commissioning', 'Construction', 'Electrical', 'Civil', 'Pengadaan', 'Sewa Alat', 'Uji Lab']);
        }
        return view('admin.projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project)
    {
        $v = $this->validateProject($request, $project->id);

        if (!empty($v['slug'])) {
            $base = Str::slug($v['slug']) ?: ('project-' . $project->id);
            $slug = $base;
            $i = 1;
            while (Project::where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $v['slug'] = $slug;
        } else {
            unset($v['slug']);
        }

        if ($request->hasFile('image')) {
            $this->deleteStorageFile($project->image);
            $v['image'] = $this->storeWebP($request->file('image'), 'projects', 1280, 720);
        }

        $project->update($v);

        return redirect()->route('admin.projects.index')->with('success', 'Data proyek berhasil diperbarui.');
    }

    public function toggleActive(Project $project)
    {
        $project->update(['is_active' => !$project->is_active]);
        return back()->with('success', $project->is_active ? 'Proyek diaktifkan ke halaman publik.' : 'Proyek diarsipkan dari halaman publik.');
    }

    public function destroy(Project $project)
    {
        $this->deleteStorageFile($project->image);
        $project->delete();
        return back()->with('success', 'Proyek berhasil dihapus.');
    }

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        $v = $request->validate([
            'title'           => 'required|string|max:255',
            'slug'            => 'nullable|string|max:255|regex:/^[a-z0-9\-]*$/',
            'category'        => 'required|string|max:120',
            'year'            => 'nullable|integer|min:1970|max:2100',
            'client'          => 'nullable|string|max:255',
            'location'        => 'nullable|string|max:255',
            'period'          => 'nullable|string|max:160',
            'status'          => 'nullable|string|max:80',
            'summary'         => 'nullable|string|max:2000',
            'description'     => 'nullable|string|max:20000',
            'highlights_text' => 'nullable|string|max:5000',
            'meta_title'      => 'nullable|string|max:255',
            'meta_desc'       => 'nullable|string|max:1000',
            'meta_keywords'   => 'nullable|string|max:255',
            'order'           => 'nullable|integer|min:0',
            'is_featured'     => 'boolean',
            'is_active'       => 'boolean',
            'image'           => 'nullable|image|max:5120',
        ]);

        $highlights = [];
        if (!empty($request->highlights_text)) {
            foreach (preg_split('/\r\n|\r|\n/', $request->highlights_text) as $line) {
                $clean = trim(preg_replace('/^[\-\*\•\s]+/u', '', trim($line)));
                if ($clean !== '') {
                    $highlights[] = $clean;
                }
            }
        }

        $v['highlights']  = $highlights;
        $v['is_active']   = $request->boolean('is_active', true);
        $v['is_featured'] = $request->boolean('is_featured', false);
        $v['status']      = $v['status'] ?: 'Selesai';
        $v['order']       = (int) ($v['order'] ?? 0);
        unset($v['highlights_text']);

        return $v;
    }
}
