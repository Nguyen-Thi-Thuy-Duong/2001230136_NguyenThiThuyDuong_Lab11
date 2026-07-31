<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $query = TinTuc::with('danhMuc')
            ->orderByDesc('ngaydang')
            ->orderByDesc('id');

        $keyword = trim($request->input('keyword', $request->input('q', '')));
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tieude', 'like', "%{$keyword}%")
                  ->orWhere('tomtat', 'like', "%{$keyword}%");
            });
        }

        $selectedCategory = null;
        if ($request->has('danh_muc') && !empty($request->input('danh_muc'))) {
            $catId = $request->input('danh_muc');
            $query->where('danh_muc_id', $catId);
            $selectedCategory = DanhMuc::find($catId);
        }

        $dsTin = $query->paginate(6)->withQueryString();
        $dsDanhMuc = DanhMuc::withCount('tinTucs')->get();
        $tinMoiNhat = TinTuc::orderByDesc('ngaydang')->limit(5)->get();

        return view('tintuc.index', compact('dsTin', 'dsDanhMuc', 'selectedCategory', 'keyword', 'tinMoiNhat'));
    }

    public function show($slug)
    {
        $tin = TinTuc::with('danhMuc')->where('slug', $slug)->firstOrFail();

        $tinLienQuan = TinTuc::where('id', '!=', $tin->id)
            ->where(function ($q) use ($tin) {
                if ($tin->danh_muc_id) {
                    $q->where('danh_muc_id', $tin->danh_muc_id);
                }
            })
            ->orderByDesc('ngaydang')
            ->limit(4)
            ->get();

        if ($tinLienQuan->isEmpty()) {
            $tinLienQuan = TinTuc::where('id', '!=', $tin->id)
                ->orderByDesc('ngaydang')
                ->limit(4)
                ->get();
        }

        $dsDanhMuc = DanhMuc::withCount('tinTucs')->get();

        return view('tintuc.chitiet', compact('tin', 'tinLienQuan', 'dsDanhMuc'));
    }

    public function danhMuc($slug)
    {
        $dm = DanhMuc::where('slug', $slug)->firstOrFail();
        return redirect()->route('tin.index', ['danh_muc' => $dm->id]);
    }
}
