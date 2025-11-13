<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Client;
use App\Models\Lead;
use App\Models\User;
use App\Services\LeadService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function __construct(private LeadService $service) { $this->middleware(['auth','audit']); }

    public function index()
    {
        $leads = Lead::with(['client','assignee'])->latest()->paginate(15);
        return view('leads.index', compact('leads'));
    }

    public function create()
    {
        return view('leads.create', [
            'clients' => Client::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(StoreLeadRequest $request)
    {
        $lead = $this->service->create($request->validated());
        return redirect()->route('leads.index')->with('status', 'Lead created');
    }

    public function edit(Lead $lead)
    {
        $this->authorize('update', $lead);
        return view('leads.edit', [
            'lead' => $lead,
            'clients' => Client::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(StoreLeadRequest $request, Lead $lead)
    {
        $this->authorize('update', $lead);
        $lead->update($request->validated());
        return redirect()->route('leads.index')->with('status','Lead updated');
    }

    public function destroy(Lead $lead)
    {
        $this->authorize('delete', $lead);
        $lead->delete();
        return back()->with('status','Lead deleted');
    }

    public function kanban()
    {
        $stages = ['new','contacted','won','lost'];
        $columns = [];
        foreach ($stages as $stage) {
            $columns[$stage] = Lead::with(['client','assignee'])->where('stage',$stage)->get();
        }
        return view('leads.kanban', compact('columns','stages'));
    }

    public function move(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);
        $request->validate(['stage' => 'required|in:new,contacted,won,lost']);
        $lead->update(['stage' => $request->stage]);
        return response()->json(['ok' => true]);
    }
}
