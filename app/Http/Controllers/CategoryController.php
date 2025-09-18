<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $queries = $request->only(['search', 'sort', 'direction']);

        $queries['sort'] = $queries['sort'] ?? 'name';
        $queries['direction'] = $queries['direction'] ?? 'asc';

        $perPage = 10;
        $data = Category::query()
            ->withCount('postMetadatas')
            ->when($queries['search'] ?? null, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($queries['sort'], function ($query) use ($queries) {
                return $query->orderBy($queries['sort'], $queries['direction']);
            })
            ->paginate($perPage)
            ->appends($queries);

        return Inertia::render('semuaKategori/Index', [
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
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->input('name');
        $category->save();

        return redirect()->route('app.kategori')->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return redirect()->route('app.kategori')->with('error', 'Tidak ada kategori yang dipilih untuk dihapus.');
        }

        $deleted = Category::whereIn('id', $ids)->delete();

        if ($deleted) {
            return redirect()->route('app.kategori')->with('success', 'Kategori berhasil dihapus.');
        } else {
            return redirect()->route('app.kategori')->with('error', 'Kategori tidak ditemukan atau gagal dihapus.');
        }
    }
}
