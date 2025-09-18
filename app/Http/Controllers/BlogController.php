<?php

namespace App\Http\Controllers;

use App\Helpers\DiskHelper;
use App\Models\Category;
use App\Models\PostMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        if ($request->is('artikel')) {
            $queries = $request->only(['search', 'tag', 'category']);
        } else {
            $queries = [];
        }

        $data = PostMetadata::query()
            ->with(['post', 'category'])
            ->when($queries['search'] ?? null, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('post', function ($postQuery) use ($search) {
                        $postQuery->where('title', 'like', '%' . $search . '%')
                            ->orWhere('slug', 'like', '%' . $search . '%');
                    })
                        ->orWhereHas('post.tags', function ($tagQuery) use ($search) {
                            $tagQuery->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($queries['tag'] ?? null, function ($query, $tag) {
                return $query->whereHas('post.tags', function ($q) use ($tag) {
                    $q->where('name', $tag);
                });
            })
            ->when($queries['category'] ?? null, function ($query, $category) {
                return $query->whereHas('category', function ($q) use ($category) {
                    $q->where('name', $category);
                });
            })
            ->orderBy('published_at', 'desc')
            ->when(empty($queries), function ($query) {
                return $query;
            }, function ($query) {
                return $query->take(12);
            })
            ->get();

        $data->transform(function ($item) {
            if ($item->post && $item->post->image) {
                $item->post->image = DiskHelper::getPublicDisk()->url($item->post->image);
            }
            return $item;
        });

        if ($data->isEmpty()) {
            return Inertia::render('Home', [
                'blogPosts' => [],
                'categories' => [],
                'popularPosts' => [],
                'queries' => $queries,
            ]);
        }

        $popularPosts = PostMetadata::query()
            ->with(['post', 'category'])
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        $popularPosts->transform(function ($item) {
            if ($item->post && $item->post->image) {
                $item->post->image = DiskHelper::getPublicDisk()->url($item->post->image);
            }
            return $item;
        });

        $categories = Category::query()
            ->inRandomOrder()
            ->take(5)
            ->pluck('name');

        return Inertia::render('Home', [
            'blogPosts' => $data,
            'categories' => $categories,
            'popularPosts' => $popularPosts,
            'queries' => $queries,
        ]);
    }

    public function show($slug): Response
    {
        $data = PostMetadata::query()
            ->with(['post', 'post.tags', 'category'])
            ->whereHas('post', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->firstOrFail();

        if ($data->post && $data->post->image) {
            $data->post->image = DiskHelper::getPublicDisk()->url($data->post->image);
        }

        $tags = $data->post->tags->pluck('name')->toArray();

        $relatedPosts = PostMetadata::query()
            ->with(['post', 'category'])
            ->whereHas('post.tags', function ($query) use ($tags) {
                $query->whereIn('name', $tags);
            })
            ->where('id', '!=', $data->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        $relatedPosts->transform(function ($item) {
            if ($item->post && $item->post->image) {
                $item->post->image = DiskHelper::getPublicDisk()->url($item->post->image);
            }
            return $item;
        });

        $popularPosts = PostMetadata::query()
            ->with(['post', 'category'])
            ->orderBy('view_count', 'desc')
            ->take(5)
            ->get();

        $popularPosts->transform(function ($item) {
            if ($item->post && $item->post->image) {
                $item->post->image = DiskHelper::getPublicDisk()->url($item->post->image);
            }
            return $item;
        });

        $categories = Category::query()
            ->inRandomOrder()
            ->take(5)
            ->pluck('name');

        $data->increment('view_count');

        return Inertia::render('Blog', [
            'blogPost' => $data,
            'tags' => $tags,
            'categories' => $categories,
            'popularPosts' => $popularPosts,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function kunjungan(Request $request): Response
    {
        $queries = $request->only(['search', 'sort', 'direction', 'status']);

        $queries['sort'] = $queries['sort'] ?? 'view_count';
        $queries['direction'] = $queries['direction'] ?? 'desc';

        $perPage = 25;
        $data = PostMetadata::query()
            ->with(['post'])
            ->when($queries['search'] ?? null, function ($query, $search) {
                return $query->whereHas('post', function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            })
            ->when($queries['status'] ?? null, function ($query, $status) {
                if ($status === 'published') {
                    return $query->published();
                } elseif ($status === 'draft') {
                    return $query->draft();
                }
                return $query;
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

        return Inertia::render('Kunjungan', [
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
        ]);
    }
}
