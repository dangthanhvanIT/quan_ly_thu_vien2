<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MajorController extends Controller
{
    public function index()
    {
        $majors = DB::table('major')->paginate(10);
        return view('admin.majors.index', compact('majors'));
    }

    public function create()
    {
        return view('admin.majors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'MajorName' => 'required|max:255',
        ], ['MajorName.required' => 'Vui lòng nhập tên ngành.']);

        DB::table('major')->insert([
            'MajorName' => $request->MajorName,
        ]);

        return redirect()->route('admin.majors.index')
            ->with('success', 'Thêm ngành thành công!');
    }

    public function edit($id)
    {
        $major = DB::table('major')->where('MajorID', $id)->first();
        return view('admin.majors.edit', compact('major'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'MajorName' => 'required|max:255',
        ], ['MajorName.required' => 'Vui lòng nhập tên ngành.']);

        DB::table('major')->where('MajorID', $id)->update([
            'MajorName' => $request->MajorName,
        ]);

        return redirect()->route('admin.majors.index')
            ->with('success', 'Cập nhật ngành thành công!');
    }

    public function destroy($id)
    {
        DB::table('major')->where('MajorID', $id)->delete();
        return redirect()->route('admin.majors.index')
            ->with('success', 'Xóa ngành thành công!');
    }
}
