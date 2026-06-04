<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = DB::table('publisher')->paginate(10);
        return view('admin.publishers.index', compact('publishers'));
    }

    public function create()
    {
        return view('admin.publishers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'PublisherName' => 'required|max:255',
        ], ['PublisherName.required' => 'Vui lòng nhập tên nhà xuất bản.']);

        DB::table('publisher')->insert([
            'PublisherName' => $request->PublisherName,
            'Address'       => $request->Address,
            'Email'         => $request->Email,
            'Phone'         => $request->Phone,
        ]);

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Thêm nhà xuất bản thành công!');
    }

    public function edit($id)
    {
        $publisher = DB::table('publisher')->where('PublisherID', $id)->first();
        return view('admin.publishers.edit', compact('publisher'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'PublisherName' => 'required|max:255',
        ], ['PublisherName.required' => 'Vui lòng nhập tên nhà xuất bản.']);

        DB::table('publisher')->where('PublisherID', $id)->update([
            'PublisherName' => $request->PublisherName,
            'Address'       => $request->Address,
            'Email'         => $request->Email,
            'Phone'         => $request->Phone,
        ]);

        return redirect()->route('admin.publishers.index')
            ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        DB::table('publisher')->where('PublisherID', $id)->delete();
        return redirect()->route('admin.publishers.index')
            ->with('success', 'Xóa thành công!');
    }
}
