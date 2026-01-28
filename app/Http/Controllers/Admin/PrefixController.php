<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KodePrefix;
use App\Models\Kategori;

class PrefixController extends Controller
{
    public function index() {
        $kategoris = Kategori::all();
        $prefixes  = KodePrefix::all();
        return view('admin.kategori.index', compact('kategoris','prefixes'));
    }

    public function create()
    {
        return view('admin.prefix.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'prefix' => 'required|string|max:10|unique:kode_prefix,prefix',
        ]);

        KodePrefix::create([
            'prefix' => $request->prefix,
        ]);

        return redirect()->route('admin.prefix.index')
                         ->with('success','Prefix berhasil ditambahkan!');
    }

    /** ================== Tambahan ================== **/

    // Form edit prefix
    public function edit($id)
    {
        $prefix = KodePrefix::findOrFail($id);
        return view('admin.prefix.edit', compact('prefix'));
    }

    // Update prefix
    public function update(Request $request, $id)
    {
        $prefix = KodePrefix::findOrFail($id);

        $request->validate([
            'prefix' => 'required|string|max:10|unique:kode_prefix,prefix,' . $prefix->id,
        ]);

        $prefix->update([
            'prefix' => $request->prefix,
        ]);

        return redirect()->route('admin.prefix.index')
                         ->with('success','Prefix berhasil diupdate!');
    }

    // Hapus prefix
    public function destroy($id)
    {
        $prefix = KodePrefix::findOrFail($id);
        $prefix->delete();

        return redirect()->route('admin.prefix.index')
                         ->with('success','Prefix berhasil dihapus!');
    }
}
