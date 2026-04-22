<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    public function index(Request $request)
    {
        session(['specializations_url' => $request->fullUrl()]);
        $query = Specialization::query();
        if ($search = $request->search) {
            $query->where('name', 'like', "%$search%");
        }
        $specializations = $query->paginate(10)->withQueryString();
        return view('admin.specializations.index', compact('specializations'));
    }

    public function create()
    {
        return view('admin.specializations.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:80|unique:specializations,name']);
        Specialization::create($request->only('name'));
        return redirect(session('specializations_url', route('admin.specializations.index')))
            ->with('success', 'Spesialisasi berhasil ditambahkan.');
    }

    public function edit(Specialization $specialization)
    {
        return view('admin.specializations.edit', compact('specialization'));
    }

    public function update(Request $request, Specialization $specialization)
    {
        $request->validate(['name' => 'required|string|max:80|unique:specializations,name,' . $specialization->id]);
        $specialization->update($request->only('name'));
        return redirect(session('specializations_url', route('admin.specializations.index')))
            ->with('success', 'Spesialisasi berhasil diperbarui.');
    }

    public function destroy(Specialization $specialization)
    {
        $specialization->delete();
        return back()->with('success', 'Spesialisasi berhasil dihapus.');
    }

    public function forceDelete($id)
    {
        $specialization = Specialization::withTrashed()->findOrFail($id);
        $specialization->forceDelete();
        return back()->with('success', 'Spesialisasi dihapus permanen.');
    }
}