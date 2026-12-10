<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $query = Blog::latest();

        if (in_array($statusFilter, ['published', 'draft', 'archived'], true)) {
            $query->where('status', $statusFilter);
        }

        $blogs = $query->paginate(10)->withQueryString();
        $totalCount = Blog::count();
        $publishedCount = Blog::where('status', 'published')->count();
        $draftCount = Blog::where('status', 'draft')->count();
        $archivedCount = Blog::where('status', 'archived')->count();

        return view('admin.blog.index', compact(
            'blogs',
            'statusFilter',
            'totalCount',
            'publishedCount',
            'draftCount',
            'archivedCount'
        ));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateBlog($request);
        $data = $this->prepareBlogData($request, $validated);

        if (empty($data['slug'])) {
            $baseSlug = Str::slug($request->title);
            $slug = $baseSlug;
            $counter = 1;
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $data['slug'] = $slug;
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = ImageService::uploadAndConvert($request->file('image'), 'blogs');
        }

        Blog::create($this->filterExistingColumns($data));

        return redirect()->route('admin.blog.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $this->validateBlog($request, $blog->id);
        $data = $this->prepareBlogData($request, $validated);

        if (!empty($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        } else {
            unset($data['slug']);
        }

        if ($request->hasFile('image')) {
            ImageService::delete($blog->image);
            $data['image'] = ImageService::uploadAndConvert($request->file('image'), 'blogs');
        }

        $blog->update($this->filterExistingColumns($data));

        return redirect()->route('admin.blog.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Blog $blog)
    {
        ImageService::delete($blog->image);
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function validateBlog(Request $request, ?int $blogId = null): array
    {
        $slugRule = $blogId
            ? 'nullable|unique:blogs,slug,' . $blogId . '|max:255'
            : 'nullable|unique:blogs,slug|max:255';

        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => $slugRule,
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'image_alt' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft,archived',
            'published_at' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:500',
            'aeo_direct_answer' => 'nullable|string|max:2000',
            'aeo_key_takeaways' => 'nullable|string|max:3000',
            'aeo_faqs' => 'nullable|array',
            'aeo_faqs.*.question' => 'nullable|string|max:500',
            'aeo_faqs.*.answer' => 'nullable|string|max:2000',
            'geo_target_area' => 'nullable|string|max:255',
            'geo_entities' => 'nullable|string|max:500',
        ]);
    }

    private function prepareBlogData(Request $request, array $validated): array
    {
        $faqs = collect($request->input('aeo_faqs', []))
            ->map(function ($item) {
                return [
                    'question' => trim((string) ($item['question'] ?? '')),
                    'answer' => trim((string) ($item['answer'] ?? '')),
                ];
            })
            ->filter(fn ($item) => $item['question'] !== '' && $item['answer'] !== '')
            ->values()
            ->all();

        $validated['aeo_faqs'] = !empty($faqs) ? $faqs : null;
        $validated['published_at'] = $request->filled('published_at') ? $request->input('published_at') : null;
        $validated['image_alt'] = $request->filled('image_alt') ? trim((string) $request->input('image_alt')) : null;
        $validated['geo_target_area'] = $request->filled('geo_target_area') ? trim((string) $request->input('geo_target_area')) : null;
        $validated['geo_entities'] = $request->filled('geo_entities') ? trim((string) $request->input('geo_entities')) : null;
        $validated['aeo_direct_answer'] = $request->filled('aeo_direct_answer') ? trim((string) $request->input('aeo_direct_answer')) : null;
        $validated['aeo_key_takeaways'] = $request->filled('aeo_key_takeaways') ? trim((string) $request->input('aeo_key_takeaways')) : null;

        unset($validated['image']);

        return $validated;
    }

    private function filterExistingColumns(array $data): array
    {
        static $columns = null;
        if ($columns === null) {
            $columns = array_flip(Schema::getColumnListing('blogs'));
        }

        return array_intersect_key($data, $columns);
    }
}
