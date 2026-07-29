<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class AdminTinTucController extends Controller
{
    public function index(Request $request)
    {
        $query = TinTuc::with('danhMuc')->orderByDesc('id');

        if ($request->filled('keyword')) {
            $kw = $request->input('keyword');
            $query->where('tieude', 'like', "%{$kw}%");
        }

        $dsTin = $query->paginate(10)->withQueryString();

        return view('admin.tintuc.index', compact('dsTin'));
    }

    public function create()
    {
        $dsDanhMuc = DanhMuc::all();
        return view('admin.tintuc.create', compact('dsDanhMuc'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tieude' => 'required|string|max:200',
            'danh_muc_id' => 'nullable|exists:danh_mucs,id',
            'tomtat' => 'nullable|string|max:300',
            'noidung' => 'required|string',
            'hinhanh_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hinhanh' => 'nullable|string|max:100',
        ], [
            'tieude.required' => 'Tiêu đề bài viết không được để trống.',
            'tieude.max' => 'Tiêu đề không được vượt quá 200 ký tự.',
            'noidung.required' => 'Nội dung bài viết không được để trống.',
            'hinhanh_file.image' => 'Tệp tải lên phải là hình ảnh.',
        ]);

        $imageName = $request->input('hinhanh');

        if ($request->hasFile('hinhanh_file')) {
            $file = $request->file('hinhanh_file');
            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/news'), $imageName);
        }

        TinTuc::create([
            'tieude' => $validated['tieude'],
            'danh_muc_id' => $validated['danh_muc_id'] ?? null,
            'tomtat' => $validated['tomtat'] ?? null,
            'noidung' => $validated['noidung'],
            'hinhanh' => $imageName ?? 'no-image.jpg',
            'ngaydang' => now(),
        ]);

        return redirect()->route('admin.tin.index')->with('success', 'Thêm bài viết mới thành công!');
    }

    public function edit($id)
    {
        $tin = TinTuc::findOrFail($id);
        $dsDanhMuc = DanhMuc::all();
        return view('admin.tintuc.edit', compact('tin', 'dsDanhMuc'));
    }

    public function update(Request $request, $id)
    {
        $tin = TinTuc::findOrFail($id);

        $validated = $request->validate([
            'tieude' => 'required|string|max:200',
            'danh_muc_id' => 'nullable|exists:danh_mucs,id',
            'tomtat' => 'nullable|string|max:300',
            'noidung' => 'required|string',
            'hinhanh_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hinhanh' => 'nullable|string|max:100',
        ], [
            'tieude.required' => 'Tiêu đề bài viết không được để trống.',
            'noidung.required' => 'Nội dung bài viết không được để trống.',
        ]);

        $imageName = $tin->hinhanh;

        if ($request->hasFile('hinhanh_file')) {
            $file = $request->file('hinhanh_file');
            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/news'), $imageName);
        } elseif ($request->filled('hinhanh')) {
            $imageName = $request->input('hinhanh');
        }

        $tin->update([
            'tieude' => $validated['tieude'],
            'danh_muc_id' => $validated['danh_muc_id'] ?? null,
            'tomtat' => $validated['tomtat'] ?? null,
            'noidung' => $validated['noidung'],
            'hinhanh' => $imageName,
        ]);

        return redirect()->route('admin.tin.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy($id)
    {
        $tin = TinTuc::findOrFail($id);
        $tin->delete();

        return redirect()->route('admin.tin.index')->with('success', 'Xóa bài viết thành công!');
    }
}
