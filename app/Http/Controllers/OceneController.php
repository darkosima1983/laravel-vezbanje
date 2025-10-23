<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ocena;
class OceneController extends Controller
{
    public function getAllOcene(){
        $ocene = Ocena::all();
        return view ("ocene", compact("ocene"));
    }
     public function index(){
        return view("admin/add-ocene");
    }
    public function sendOcene(Request $request){
        $request->validate([
            "predmet"=>"required|string|min:3",
            "ocena"=>"required|integer|min:1|max:5",
            "profesor"=>"required|string"
        ]);

        Ocena::create([
             "predmet"=>$request->get("predmet"),
            "ocena"=>$request->get("ocena"),
            "profesor"=>$request->get("profesor")
        ]);
        return redirect ("/ocene");
    }
}
