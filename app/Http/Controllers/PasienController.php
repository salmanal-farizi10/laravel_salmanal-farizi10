<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller {
    public function index(Request $request) {
        $rumahsakit = RumahSakit::all();
        $query = Pasien::with('rumahSakit');

        if ($request->has('rumah_sakit_id') && $request->rumah_sakit_id != '') {
            $query->where('rumah_sakit_id',$request->rumah_sakit_id);
        }

        $pasien = $query->get();

        if($request->ajax()){
            return response()->json($pasien->load('rumahSakit'));
        }

        return view('pasien.index',compact('pasien','rumahsakit'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_pasien'=>'required',
            'alamat'=>'required',
            'no_telepon'=>'required',
            'rumah_sakit_id'=>'required',
        ]);
        Pasien::create($request->all());
        return redirect()->back()->with('success','Data berhasil ditambahkan');
    }

    public function edit($id) {
        $pasien = Pasien::findOrFail($id);
        $rumahsakit = RumahSakit::all();
        return view('pasien.edit',compact('pasien','rumahsakit'));
    }

    public function update(Request $request,$id) {
        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());
        return redirect()->route('pasien.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id) {
        Pasien::destroy($id);
        return response()->json(['success'=>true]);
    }
}
