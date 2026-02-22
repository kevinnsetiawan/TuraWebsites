<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Karya;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $karyas = Karya::with('user')->latest()->paginate(20);
        return view('admin.dashboard', compact('karyas'));
    }

    public function approve(Karya $karya)
    {
        $karya->update(['status' => 'approved']);
        return back()->with('success', 'Karya berhasil disetujui!');
    }

    public function reject(Karya $karya)
    {
        $karya->update(['status' => 'rejected']);
        return back()->with('success', 'Karya telah ditolak.');
    }
}
