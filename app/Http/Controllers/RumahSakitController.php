<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller {
    public function index() {
        $data = RumahSakit::all();
        return view('rumahsakit.index',compact('data'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_rumah_sakit'=>'required',
            'alamat'=>'required',
            'email'=>'required|email',
            'telepon'=>'required',
        ]);
        RumahSakit::create($request->all());
        return redirect()->back()->with('success','Data berhasil ditambahkan');
    }

    public function edit($id) {
        $rs = RumahSakit::findOrFail($id);
        return view('rumahsakit.edit',compact('rs'));
    }

    public function update(Request $request,$id) {
        $rs = RumahSakit::findOrFail($id);
        $rs->update($request->all());
        return redirect()->route('rumahsakit.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id) {
        RumahSakit::destroy($id);
        return response()->json(['success'=>true]);
    }
}
