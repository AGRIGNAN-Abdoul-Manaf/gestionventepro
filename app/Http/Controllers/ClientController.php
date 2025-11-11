<?php
namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(){ $clients = Client::paginate(20); return view('clients.index', compact('clients')); }
    public function create(){ return view('clients.create'); }
    public function store(Request $r){ $r->validate(['name'=>'required']); Client::create($r->only('name','email','phone','loyaltyPoints')); return redirect()->route('clients.index')->with('success','Client ajouté'); }
    public function edit(Client $client){ return view('clients.edit', compact('client')); }
    public function update(Request $r, Client $client){ $r->validate(['name'=>'required']); $client->update($r->only('name','email','phone','loyaltyPoints')); return redirect()->route('clients.index')->with('success','Client modifié'); }
    public function destroy(Client $client){ $client->delete(); return back()->with('success','Client supprimé'); }
}
