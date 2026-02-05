<?php

namespace App\Http\Controllers;

use App\Models\DesaProfile;
use Illuminate\Http\Request;

class DesaProfileController extends Controller
{
    public function show()
    {
        $desa = DesaProfile::first();
        return view('desa.show', compact('desa'));
    }

    public function edit()
    {
        $desa = DesaProfile::first();
        return view('desa.edit', compact('desa'));
    }

    public function update(Request $request)
    {
        $desa = DesaProfile::first();

        if (!$desa) {
            DesaProfile::create($request->all());
        } else {
            $desa->update($request->all());
        }

        return redirect('/desa');
    }
}
