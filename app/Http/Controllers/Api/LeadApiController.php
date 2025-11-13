<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadApiController extends Controller
{
    public function index(Request $request)
    {
        $items = Lead::with(['client','assignee'])
            ->when($request->get('stage'), fn($q,$s) => $q->where('stage',$s))
            ->when($request->get('assigned_to'), fn($q,$u) => $q->where('assigned_to',$u))
            ->orderBy($request->get('sort','created_at'), $request->get('dir','desc'))
            ->paginate(15);
        return response()->json($items);
    }

    public function store(StoreLeadRequest $request)
    {
        $lead = Lead::create($request->validated());
        return response()->json($lead, 201);
    }

    public function update(StoreLeadRequest $request, Lead $lead)
    {
        $lead->update($request->validated());
        return response()->json($lead);
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return response()->json([], 204);
    }
}
