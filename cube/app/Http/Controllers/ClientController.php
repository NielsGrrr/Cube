<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Civilite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        $id = Auth::id();
        return view("client-list", ['clients' => Client::all()]);
    }
    // Afficher le tableau de bord d'un client
    public function dashboard()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view('client-dashboard', ['client' => $client]);
    }
    // Afficher le profil d'un client (le formulaire d'ajout pré-rempli)
    public function profile()
    {
        $id = Auth::id();
        $client = Client::findOrFail($id);
        return view('client-dashboard-profile', ['client' => $client], ['civilites' => Civilite::all()]);
    }
    // Recupérer les adresses d'un client
    public function addresslist()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view('client-dashboard-address-list', ['client' => $client]);
    }
    public function addressAdd()
    {
        $id = Auth::id();
        $client = Client::with('adresses')->findOrFail($id);
        return view("client-dashboard-address-add", ['client' => $client]);
    }
}
