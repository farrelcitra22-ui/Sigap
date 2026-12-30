<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonasiController extends Controller
{
    public function index()
    {
        return view('donatur.donasi', [
            'disasters' => Disaster::where('is_verified', true)->where('status', '!=', 'Selesai')->get(),
            'methods' => DB::table('payment_methods')->where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'disaster_id' => 'required|exists:disasters,id',
            'donor_name' => 'nullable|max:100',
            'amount' => 'required|integer|min:10000|max:1000000000',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $disaster = Disaster::where('is_verified', true)->where('status', '!=', 'Selesai')
            ->findOrFail($data['disaster_id']);

        $campaign = DB::table('donation_campaigns')->where('disaster_id', $disaster->id)->first();
        abort_if($campaign && ! $campaign->is_open, 403, 'Donasi sudah ditutup.');

        $campaignId = $campaign->id ?? DB::table('donation_campaigns')->insertGetId([
            'disaster_id' => $disaster->id,
            'target_amount' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('donations')->insert([
            'campaign_id' => $campaignId,
            'user_id' => $request->user()?->id,
            'donor_name' => $data['donor_name'] ?? 'Hamba Allah',
            'amount' => $data['amount'],
            'payment_method_id' => $data['payment_method_id'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('ok', 'Donasi tercatat, menunggu verifikasi admin.');
    }
}