<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientApiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $items = Client::query()
            ->when($q, fn($qq) => $qq->where('name','like',"%$q%")->orWhere('email','like',"%$q%"))
            ->orderBy($request->get('sort','name'), $request->get('dir','asc'))
            ->paginate(15);
        return response()->json($items);
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::create($request->validated());
        return response()->json($client, 201);
    }

    public function show(Client $client)
    {
        $client->load(['leads','activities']);
        return response()->json($client);
    }

    public function update(StoreClientRequest $request, Client $client)
    {
        $client->update($request->validated());
        return response()->json($client);
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return response()->json([], 204);
    }
}
