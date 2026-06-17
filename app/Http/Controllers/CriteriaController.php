<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criterias = Criteria::orderBy('code')->get();
        return view('criterias.index', compact('criterias'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'weight' => 'required|numeric|min:0|max:10',
        ]);

        $criteria->update([
            'weight' => $request->weight,
        ]);

        return redirect()->route('criterias.index')->with('success', "Bobot kriteria {$criteria->code} berhasil diperbarui.");
    }
}
