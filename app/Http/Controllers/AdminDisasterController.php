<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminDisasterController extends Controller
{
    public function index()
    {
        return view('admin.disasters.index', [
            'disasters' => Disaster::where('is_verified', true)->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.disasters.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['photo'] = $request->file('photo')?->store('disasters', 'public');
        $data['victim_count'] = $data['victim_count'] ?? 0;
        $data['is_verified'] = true;
        $data['status'] = $data['status'] ?? 'Aktif';

        Disaster::create($data);

        return redirect()->route('admin.bencana.index')->with('ok', 'Data bencana berhasil ditambahkan.');
    }

    public function edit(Disaster $disaster)
    {
        return view('admin.disasters.edit', compact('disaster'));
    }

    public function update(Request $request, Disaster $disaster)
    {
        $data = $this->validatedData($request);
        $data['victim_count'] = $data['victim_count'] ?? 0;

        if ($request->hasFile('photo')) {
            if ($disaster->photo) {
                Storage::disk('public')->delete($disaster->photo);
            }
            $data['photo'] = $request->file('photo')->store('disasters', 'public');
        }

        $data['is_verified'] = true;
        $disaster->update($data);

        return redirect()->route('admin.bencana.index')->with('ok', 'Data bencana berhasil diperbarui.');
    }

    public function destroy(Disaster $disaster)
    {
        foreach (['victims', 'donation_campaigns', 'volunteer_tasks', 'aid_distributions', 'reports'] as $table) {
            if (DB::table($table)->where('disaster_id', $disaster->id)->exists()) {
                return back()->withErrors('Data bencana tidak dapat dihapus karena sudah digunakan pada data bantuan, donasi, relawan, korban, atau laporan.');
            }
        }

        if ($disaster->photo) {
            Storage::disk('public')->delete($disaster->photo);
        }

        $disaster->delete();

        return redirect()->route('admin.bencana.index')->with('ok', 'Data bencana berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|string|max:60',
            'location' => 'required|string|max:150',
            'event_date' => 'required|date',
            'victim_count' => 'nullable|integer|min:0',
            'damage_level' => 'required|in:Ringan,Sedang,Berat',
            'status' => 'required|in:Aktif,Siaga,Selesai',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
