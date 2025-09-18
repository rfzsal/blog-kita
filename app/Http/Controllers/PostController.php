<?php

namespace App\Http\Controllers;

use App\Helpers\DiskHelper;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostMetadata;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Inertia\Inertia;
use Inertia\Response;
use Intervention\Image\Encoders\WebpEncoder;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        $queries = $request->only(['search', 'sort', 'direction', 'status']);

        $queries['sort'] = $queries['sort'] ?? 'published_at';
        $queries['direction'] = $queries['direction'] ?? 'desc';

        $perPage = 10;
        $data = PostMetadata::query()
            ->with(['post', 'category'])
            ->when($queries['search'] ?? null, function ($query, $search) {
                return $query->whereHas('post', function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            })
            ->when($queries['status'] ?? null, function ($query, $status) {
                return $query->where('category_id', $status);
            })
            ->when($queries['sort'] === 'title', function ($query) use ($queries) {
                return $query->join('posts', 'post_metadata.post_id', '=', 'posts.id')
                    ->orderBy('posts.title', $queries['direction'])
                    ->select('post_metadata.*');
            }, function ($query) use ($queries) {
                return $query->orderBy($queries['sort'], $queries['direction']);
            })
            ->paginate($perPage)
            ->appends($queries);

        $data->getCollection()->transform(function ($meta) {
            if ($meta->post && $meta->post->image) {
                $meta->post->image = DiskHelper::getPublicDisk()->url($meta->post->image);
            }
            return $meta;
        });

        $categories = Category::orderBy('name')->get();

        return Inertia::render('semuaArtikel/Index', [
            'data' => $data->items(),
            'total' => $data->total(),
            'currentPage' => $data->currentPage(),
            'lastPage' => $data->lastPage(),
            'pagination' => array_values($data->getUrlRange(1, $data->lastPage())),
            'queries' => $queries,
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
            'categories' => $categories,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('buatArtikel/Index', [
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
        ]);
    }

    public function edit($slug): Response
    {
        $post = Post::with(['tags', 'metadata.category'])->where('slug', $slug)->firstOrFail();

        if ($post->image) {
            $post->image = DiskHelper::getPublicDisk()->url($post->image);
        }

        return Inertia::render('buatArtikel/Index', [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'content' => $post->content,
                'imageUrl' => $post->image,
                'category' => $post->metadata && $post->metadata->category ? [$post->metadata->category->name] : [],
                'tags' => $post->tags->pluck('name')->toArray(),
            ],
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'required|string|max:500',
            'image' => 'required|image|max:2048',
            'category' => 'nullable|array|max:1',
            'category.*' => 'string|max:50',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $categoryIds = [];
        if (!empty($validated['category'])) {
            foreach ($validated['category'] as $categoryName) {
                $categoryName = strtolower($categoryName);
                $category = Category::firstOrCreate(['name' => $categoryName]);
                $categoryIds[] = $category->id;
            }
        }

        $tagIds = [];
        if (!empty($validated['tags'])) {
            foreach ($validated['tags'] as $tagName) {
                $tagName = strtolower($tagName);
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
        }

        $originalSlug = $validated['slug'];
        $slug = $originalSlug;
        $counter = 2;
        while (Post::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        $image = Image::read($request->file('image'))
            ->encode(new WebpEncoder(quality: 95));

        $fileName = uniqid() . '.webp';
        $imagePath = "images/{$fileName}";

        Storage::disk('public')->put($imagePath, (string) $image, 'public');

        $post = new Post();
        $post->title = $validated['title'];
        $post->slug = $validated['slug'];
        $post->content = $validated['content'];
        $post->excerpt = $validated['excerpt'];
        $post->image = $imagePath;
        $post->user_id = Auth::user()->id;
        $post->save();

        if (!empty($tagIds)) {
            $post->tags()->sync($tagIds);
        }

        $postMetadata = new PostMetadata();
        $postMetadata->post_id = $post->id;
        $postMetadata->category_id = $categoryIds[0] ?? null;
        $postMetadata->view_count = 0;
        $postMetadata->status = 'published';
        $postMetadata->published_at = now();
        $postMetadata->save();

        return redirect()->route('app.artikel')->with('success', 'Artikel berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $post = Post::with('metadata')->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'required|string|max:500',
            'image' => 'nullable|image|max:2048',
            'category' => 'nullable|array|max:1',
            'category.*' => 'string|max:50',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $categoryIds = [];
        if (!empty($validated['category'])) {
            foreach ($validated['category'] as $categoryName) {
                $categoryName = strtolower($categoryName);
                $category = Category::firstOrCreate(['name' => $categoryName]);
                $categoryIds[] = $category->id;
            }
        }

        $tagIds = [];
        if (!empty($validated['tags'])) {
            foreach ($validated['tags'] as $tagName) {
                $tagName = strtolower($tagName);
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
        }

        if ($post->slug !== $validated['slug']) {
            $originalSlug = $validated['slug'];
            $slug = $originalSlug;
            $counter = 2;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = "{$originalSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        } else {
            unset($validated['slug']);
        }

        if ($request->hasFile('image')) {
            $image = Image::read($request->file('image'))
                ->encode(new WebpEncoder(quality: 95));

            $fileName = uniqid() . '.webp';
            $imagePath = "images/{$fileName}";

            Storage::disk('public')->put($imagePath, (string) $image, 'public');

            $post->image = $imagePath;
        }

        $post->title = $validated['title'];
        if (isset($validated['slug'])) {
            $post->slug = $validated['slug'];
        }
        $post->content = $validated['content'];
        $post->excerpt = $validated['excerpt'];
        $post->save();

        if (!empty($tagIds)) {
            $post->tags()->sync($tagIds);
        } else {
            $post->tags()->detach();
        }

        $post->metadata->category_id = $categoryIds[0] ?? null;
        $post->metadata->published_at = now();
        $post->metadata->save();

        return redirect()->route('app.artikel')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->route('app.artikel')->with('error', 'Tidak ada artikel yang dipilih untuk dihapus.');
        }

        $deleted = Post::whereIn('id', $ids)->delete();

        if ($deleted) {
            return redirect()->route('app.artikel')->with('success', 'Artikel berhasil dihapus.');
        } else {
            return redirect()->route('app.artikel')->with('error', 'Artikel tidak ditemukan atau gagal dihapus.');
        }
    }
}
