<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = DB::table('news')->orderByDesc('created_at')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'tag'     => 'required|string',
            'summary' => 'required|string',
            'icon'    => 'nullable|string|max:10',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news', 'public');
        }

        DB::table('news')->insert([
            'title'      => $request->title,
            'tag'        => $request->tag,
            'summary'    => $request->summary,
            'icon'       => $request->icon ?: '📢',
            'image'      => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Thêm tin tức thành công!');
    }

    public function edit($id)
    {
        $item = DB::table('news')->where('id', $id)->first();
        if (!$item) abort(404);
        return view('admin.news.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'tag'     => 'required|string',
            'summary' => 'required|string',
            'icon'    => 'nullable|string|max:10',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $item = DB::table('news')->where('id', $id)->first();
        $imagePath = $item->image;

        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('news', 'public');
        }

        DB::table('news')->where('id', $id)->update([
            'title'      => $request->title,
            'tag'        => $request->tag,
            'summary'    => $request->summary,
            'icon'       => $request->icon ?: '📢',
            'image'      => $imagePath,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Cập nhật tin tức thành công!');
    }

    public function destroy($id)
    {
        $item = DB::table('news')->where('id', $id)->first();
        if ($item && $item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        DB::table('news')->where('id', $id)->delete();
        return redirect()->route('admin.news.index')
            ->with('success', 'Xóa tin tức thành công!');
    }
}
