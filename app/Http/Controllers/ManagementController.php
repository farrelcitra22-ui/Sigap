<?php
namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagementController extends Controller
{
    public function dashboard(){
        return view('management.dashboard', [
            'disasters'=>auth()->user()->roleName()==='Admin' ? Disaster::where('is_verified',false)->latest()->get() : collect(),
            'donations'=>DB::table('donations')->join('donation_campaigns','donations.campaign_id','=','donation_campaigns.id')->join('disasters','donation_campaigns.disaster_id','=','disasters.id')->join('payment_methods','donations.payment_method_id','=','payment_methods.id')->select('donations.*','disasters.name as disaster_name','payment_methods.name as method_name')->latest('donations.created_at')->get(),
            'inventory'=>DB::table('aid_inventory')->select('aid_inventory.*')->get(),
            'distributions'=>DB::table('aid_distributions')->join('disasters','aid_distributions.disaster_id','=','disasters.id')->join('aid_inventory','aid_distributions.inventory_id','=','aid_inventory.id')->select('aid_distributions.*','disasters.name as disaster_name','aid_inventory.item_name')->latest('aid_distributions.created_at')->get(),
            'disasterOptions'=>Disaster::where('is_verified',true)->get(),
        ]);
    }
    public function volunteers(){
        return view('management.volunteers', ['volunteers'=>Volunteer::latest()->get()]);
    }
    public function verifyDonation(Request $r, int $id){
        $data=$r->validate(['status'=>'required|in:Berhasil,Gagal']);
        DB::table('donations')->where('id',$id)->update(['status'=>$data['status'],'verified_by'=>$r->user()->id,'updated_at'=>now()]);
        return back()->with('ok','Status donasi diperbarui.');
    }
    public function volunteerStatus(Request $r,int $id){
        $data=$r->validate(['status'=>'required|in:Disetujui,Ditolak']);
        Volunteer::findOrFail($id)->update($data);
        return back()->with('ok','Status relawan diperbarui.');
    }
    public function inventoryStore(Request $r){
        $data=$r->validate(['item_name'=>'required|max:100','unit'=>'nullable|max:20','quantity_in'=>'required|integer|min:1','source'=>'nullable|max:100','received_at'=>'nullable|date']);
        DB::table('aid_inventory')->insert($data+['created_at'=>now(),'updated_at'=>now()]);
        return back()->with('ok','Stok bantuan ditambahkan.');
    }
    public function distributionStore(Request $r){
        $data=$r->validate(['disaster_id'=>'required|exists:disasters,id','inventory_id'=>'required|exists:aid_inventory,id','quantity'=>'required|integer|min:1','fund_used'=>'nullable|numeric|min:0','distributed_at'=>'required|date','status'=>'required|in:Dikirim,Diterima']);
        $stock=DB::table('aid_inventory')->where('id',$data['inventory_id'])->first();
        $used=(int)DB::table('aid_distributions')->where('inventory_id',$stock->id)->sum('quantity');
        abort_if($used+$data['quantity']>$stock->quantity_in,422,'Stok bantuan tidak mencukupi.');
        DB::table('aid_distributions')->insert($data+['officer_id'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('ok','Penyaluran bantuan dicatat.');
    }
}
