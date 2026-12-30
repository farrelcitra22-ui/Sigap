<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Volunteer extends Model { protected $fillable = ["user_id","name","phone","domicile","aid_type","skill","status"]; public function user(){return $this->belongsTo(User::class);} }
