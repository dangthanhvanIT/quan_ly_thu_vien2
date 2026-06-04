<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassController extends Controller
{
    public function index()
    {
        $classes = DB::table('class')
            ->leftJoin('major', 'class.MajorID', '=', 'major.MajorID')
            ->leftJoin('school_year', 'class.School_year_id', '=', 'school_year.School_year_id')
            ->select(
                'class.*',
                'major.MajorName',
                'school_year.year_start',
                'school_year.year_end'
            )
            ->paginate(10);

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $majors = DB::table('major')->get();
        $schoolYears = DB::table('school_year')->get();
        return view('admin.classes.create', compact('majors', 'schoolYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'className'      => 'required|max:255',
            'Course'         => 'required|max:255',
            'MajorID'        => 'required',
            'School_year_id' => 'required',
        ]);

        DB::table('class')->insert([
            'className'      => $request->className,
            'Course'         => $request->Course,
            'MajorID'        => $request->MajorID,
            'School_year_id' => $request->School_year_id,
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Thêm lớp thành công!');
    }

    public function edit($id)
    {
        $class = DB::table('class')->where('classID', $id)->first();
        $majors = DB::table('major')->get();
        $schoolYears = DB::table('school_year')->get();
        return view('admin.classes.edit', compact('class', 'majors', 'schoolYears'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'className'      => 'required|max:255',
            'Course'         => 'required|max:255',
            'MajorID'        => 'required',
            'School_year_id' => 'required',
        ]);

        DB::table('class')->where('classID', $id)->update([
            'className'      => $request->className,
            'Course'         => $request->Course,
            'MajorID'        => $request->MajorID,
            'School_year_id' => $request->School_year_id,
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Cập nhật lớp thành công!');
    }

    public function destroy($id)
    {
        $hasReaders = DB::table('readers')->where('classID', $id)->exists();

        if ($hasReaders) {
            return redirect()->back()->with('error', 'Không thể xóa lớp! Vẫn còn độc giả thuộc lớp học này.');
        }

        DB::table('class')->where('classID', $id)->delete();
        return redirect()->back()->with('success', 'Đã xóa lớp học thành công!');
    }
}
