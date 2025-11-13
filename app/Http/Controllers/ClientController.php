<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Models\Client;
use App\Repositories\ClientRepository;

class ClientController extends Controller
{
    private ClientRepository $clients;

public function __construct(ClientRepository $clients)
{
    $this->clients = $clients;
    $this->middleware(['auth', 'audit']);
}



  public function index()
    {
        $items = $this->clients->search(request()->all());
        return view('clients.index', compact('items'));
    }

    public function create() { return view('clients.create'); }

    public function store(StoreClientRequest $request)
    {
        Client::create($request->validated());
        return redirect()->route('clients.index')->with('status', 'Client created');
    }

    public function show(Client $client)
    {
        $client->load(['leads.assignee', 'activities.user']);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client) { return view('clients.edit', compact('client')); }

    public function update(StoreClientRequest $request, Client $client)
    {
        $client->update($request->validated());
        return redirect()->route('clients.index')->with('status', 'Client updated');
    }

    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);
        $client->delete();
        return back()->with('status','Client deleted');
    }
}
