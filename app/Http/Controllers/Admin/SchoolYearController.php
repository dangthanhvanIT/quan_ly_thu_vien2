<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolYearController extends Controller
{
    public function index()
    {
        $schoolYears = DB::table('school_year')->get();
        return view('admin.school_years.index', compact('schoolYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year_start' => 'required|numeric',
            'year_end' => 'required|numeric',
        ]);

        DB::table('school_year')->insert([
            'year_start' => $request->year_start,
            'year_end' => $request->year_end,
        ]);

        return redirect()->back()->with('success', 'Đã thêm năm học mới!');
    }

    public function edit($id)
    {
        $year = DB::table('school_year')->where('School_year_id', $id)->first();
        return view('admin.school_years.edit', compact('year'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['year_start' => 'required|numeric', 'year_end' => 'required|numeric']);

        DB::table('school_year')->where('School_year_id', $id)->update([
            'year_start' => $request->year_start,
            'year_end' => $request->year_end,
        ]);

        return redirect()->route('admin.school_years.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        // Kiểm tra ràng buộc khóa ngoại trước khi xóa
        $hasClasses = DB::table('class')->where('School_year_id', $id)->exists();

        if ($hasClasses) {
            return redirect()->back()->with('error', 'Không thể xóa! Năm học này đang có lớp học sử dụng.');
        }

        DB::table('school_year')->where('School_year_id', $id)->delete();
        return redirect()->back()->with('success', 'Đã xóa dữ liệu rác thành công!');
    }
}
