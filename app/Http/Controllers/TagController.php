<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function index(Request $request): Response
    {
        $queries = $request->only(['search', 'sort', 'direction']);

        $queries['sort'] = $queries['sort'] ?? 'name';
        $queries['direction'] = $queries['direction'] ?? 'asc';

        $perPage = 10;
        $data = Tag::query()
            ->withCount('posts')
            ->when($queries['search'] ?? null, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($queries['sort'], function ($query) use ($queries) {
                return $query->orderBy($queries['sort'], $queries['direction']);
            })
            ->paginate($perPage)
            ->appends($queries);

        return Inertia::render('semuaTag/Index', [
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

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $id,
        ], [
            'name.required' => 'Nama tag wajib diisi.',
            'name.unique' => 'Nama tag sudah digunakan.',
        ]);

        $tag = Tag::findOrFail($id);
        $tag->name = $request->input('name');
        $tag->save();

        return redirect()->route('app.tag')->with('success', 'Tag berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->route('app.tag')->with('error', 'Tidak ada tag yang dipilih untuk dihapus.');
        }

        $deleted = Tag::whereIn('id', $ids)->delete();

        if ($deleted) {
            return redirect()->route('app.tag')->with('success', 'Tag berhasil dihapus.');
        } else {
            return redirect()->route('app.tag')->with('error', 'Tag tidak ditemukan atau gagal dihapus.');
        }
    }
}
