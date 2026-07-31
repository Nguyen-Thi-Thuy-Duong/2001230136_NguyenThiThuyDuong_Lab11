<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TinTucRequest;
use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinTucAdminController extends Controller
{
    private function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $original = $slug;
        $i = 2;
        while (
            TinTuc::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }
        return $slug;
    }

    public function index(Request $request)
    {
        $q = TinTuc::query()->with('danhMuc');

        if ($kw = trim($request->get('kw', ''))) {
            $q->where('tieude', 'like', "%{$kw}%");
        }

        if ($request->filled('danh_muc_id')) {
            $q->where('danh_muc_id', $request->get('danh_muc_id'));
        }

        if ($request->filled('trang_thai')) {
            $q->where('trang_thai', $request->get('trang_thai'));
        }

        if ($request->filled('ngay_bat_dau')) {
            $q->whereDate('ngaydang', '>=', $request->get('ngay_bat_dau'));
        }

        if ($request->filled('ngay_ket_thuc')) {
            $q->whereDate('ngaydang', '<=', $request->get('ngay_ket_thuc'));
        }

        if ($request->boolean('trash')) {
            $q->onlyTrashed();
        }

        $rows = $q->orderByDesc('id')->paginate(10)->withQueryString();
        $dm = DanhMuc::orderBy('ten_danh_muc')->get();

        return view('admin.tin.index', compact('rows', 'kw', 'dm'));
    }

    public function create()
    {
        $dm = DanhMuc::orderBy('ten_danh_muc')->get();
        return view('admin.tin.create', compact('dm'));
    }

    public function store(TinTucRequest $request)
    {
        $data = $request->validated();

        $data['trang_thai'] = $data['trang_thai'] ?? 'draft';

        if ($data['trang_thai'] === 'published' && empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        $base = !empty($data['slug']) ? $data['slug'] : $data['tieude'];
        $data['slug'] = $this->makeUniqueSlug($base);

        $data['danh_muc_id'] = $data['danhmuc_id'] ?? $data['danh_muc_id'] ?? null;
        unset($data['danhmuc_id']);

        if ($request->hasFile('hinhanh_up')) {
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        TinTuc::create($data);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã thêm bài viết');
    }

    public function edit(TinTuc $tin)
    {
        $dm = DanhMuc::orderBy('ten_danh_muc')->get();
        return view('admin.tin.edit', compact('tin', 'dm'));
    }

    public function update(TinTucRequest $request, TinTuc $tin)
    {
        $data = $request->validated();

        $data['trang_thai'] = $data['trang_thai'] ?? 'draft';

        if ($data['trang_thai'] === 'published' && empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        $base = !empty($data['slug']) ? $data['slug'] : $data['tieude'];
        $data['slug'] = $this->makeUniqueSlug($base, $tin->id);

        $data['danh_muc_id'] = $data['danhmuc_id'] ?? $data['danh_muc_id'] ?? null;
        unset($data['danhmuc_id']);

        if ($request->hasFile('hinhanh_up')) {
            if ($tin->hinhanh_path) {
                Storage::disk('public')->delete($tin->hinhanh_path);
            }
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        $tin->update($data);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã cập nhật bài viết');
    }

    public function destroy(TinTuc $tin)
    {
        $tin->delete();
        return back()->with('ok', 'Đã đưa bài viết vào thùng rác');
    }

    public function restore($id)
    {
        $tin = TinTuc::withTrashed()->findOrFail($id);
        $tin->restore();
        return back()->with('ok', 'Đã khôi phục bài viết');
    }

    public function forceDelete($id)
    {
        $tin = TinTuc::withTrashed()->findOrFail($id);
        if ($tin->hinhanh_path) {
            Storage::disk('public')->delete($tin->hinhanh_path);
        }
        $tin->forceDelete();
        return back()->with('ok', 'Đã xóa vĩnh viễn bài viết');
    }
}
