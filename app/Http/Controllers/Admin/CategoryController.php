<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('category')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'CatName' => 'required|max:255',
        ], [
            'CatName.required' => 'Vui lòng nhập tên thể loại.',
        ]);

        DB::table('category')->insert([
            'CatName'     => $request->CatName,
            'Description' => $request->Description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Thêm thể loại thành công!');
    }

    public function edit($id)
    {
        $category = DB::table('category')->where('catID', $id)->first();
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'CatName' => 'required|max:255',
        ], [
            'CatName.required' => 'Vui lòng nhập tên thể loại.',
        ]);

        DB::table('category')->where('catID', $id)->update([
            'CatName'     => $request->CatName,
            'Description' => $request->Description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Cập nhật thể loại thành công!');
    }

    public function destroy($id)
    {
        DB::table('category')->where('catID', $id)->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Xóa thể loại thành công!');
    }
}
