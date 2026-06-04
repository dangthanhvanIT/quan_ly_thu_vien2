<?php
namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $choDuyet  = DB::table('borrowings')->where('status', 'Chờ duyệt')->count();
        $dangMuon  = DB::table('borrowings')->where('status', 'Đang mượn')->count();
        $daTraHom  = DB::table('borrowings')->where('status', 'Đã trả')->count();

        return view('librarian.dashboard', compact('choDuyet', 'dangMuon', 'daTraHom'));
    }
}
