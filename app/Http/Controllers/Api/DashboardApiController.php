<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class DashboardApiController extends Controller
{
    public function metrics()
    {
        $totalClients = Client::count();
        $totalLeads = Lead::count();
        $won = Lead::where('stage','won')->count();
        $lost = Lead::where('stage','lost')->count();
        $conversionRate = $totalLeads ? round(($won / $totalLeads) * 100, 2) : 0;

        $leadsByStage = Lead::select('stage', DB::raw('COUNT(*) as cnt'))
            ->groupBy('stage')->pluck('cnt','stage');

        $leadsOverTime = Lead::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('date')->orderBy('date')->get();

        return response()->json(compact(
            'totalClients','totalLeads','won','lost','conversionRate','leadsByStage','leadsOverTime'
        ));
    }
}
