<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use Illuminate\Http\Request;

class DisasterController extends Controller
{
  public function home()
{
    $db = \Illuminate\Support\Facades\DB::class;
    $donasi = $db::table('donations')->where('status', 'Berhasil')->sum('amount');

    return view('home', [
        'disasters' => $this->verified()->take(3)->get(),
        'stats' => [
            ['Informasi Bencana', $this->verified()->count(), 'blu'],
            ['Total Donasi', 'Rp'.number_format($donasi, 0, ',', '.'), 'red'],
            ['Relawan Terdaftar', $db::table('volunteers')->count(), 'org'],
            ['Bantuan Disalurkan', number_format($db::table('aid_distributions')->sum('quantity'), 0, ',', '.'), 'pur'],
        ],
    ]);
}

    public function index()
    {
        return view('info', ['disasters' => $this->verified()->get()]);
    }

    public function create()
    {
        if (auth()->user()?->roleName() === 'Admin') {
            return redirect('/dashboard');
        }

        return view('lapor');
    }

    public function store(Request $request)
    {
        if (auth()->user()?->roleName() === 'Admin') {
            return redirect('/dashboard');
        }

        $data = $request->validate([
            'reporter_name' => 'required|max:100',
            'reporter_phone' => 'required|max:20',
            'type' => 'required|max:60',
            'location' => 'required|max:150',
            'event_date' => 'required|date|before_or_equal:today',
            'victim_count' => 'nullable|integer|min:0',
            'description' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['name'] = substr($data['type'].' '.$data['location'], 0, 150);
        $data['victim_count'] = $data['victim_count'] ?? 0;
        $data['photo'] = $request->file('photo')?->store('disasters', 'public');

        Disaster::create($data);

        return back()->with('ok', 'Laporan terkirim, menunggu verifikasi admin.');
    }

    public function dashboard()
    {
        return view('dashboard', ['disasters' => Disaster::latest()->get()]);
    }

    public function verify(Disaster $disaster)
    {
        $disaster->update(['is_verified' => true, 'status' => 'Aktif']);

        return back()->with('ok', 'Laporan diverifikasi.');
    }

    private function verified()
    {
        return Disaster::where('is_verified', true)->latest('event_date');
    }
}
