<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use Illuminate\Support\Facades\Auth;

class SuratController extends Controller
{
    public function create()
    {
        return view('surat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required',
            'keterangan' => 'nullable',
        ]);

        Surat::create([
            'user_id' => Auth::id(),
            'jenis_surat' => $request->jenis_surat,
            'keterangan' => $request->keterangan,
            'status' => 'diajukan',
        ]);

        return redirect('/dashboard')->with('success', 'Surat berhasil diajukan');
    }

    public function index()
    {
        $surats = Surat::where('user_id', Auth::id())->get();
        return view('surat.index', compact('surats'));
    }

    public function adminIndex()
    {
        $surats = Surat::with('user')->get();
        return view('surat.admin', compact('surats'));
    }

    public function updateStatus(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);
        $surat->status = $request->status;
        $surat->save();

        return redirect('/admin/surat');
    }

    public function download($id)
    {
        $surat = Surat::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->firstOrFail();

        return view('surat.download', compact('surat'));
    }
}
