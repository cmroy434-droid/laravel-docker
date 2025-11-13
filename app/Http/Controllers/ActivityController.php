<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required','exists:clients,id'],
            'activity_type' => ['required','string','max:50'],
            'note' => ['nullable','string'],
            'date' => ['required','date'],
        ]);
        $data['user_id'] = $request->user()->id;
        Activity::create($data);
        return back()->with('status','Activity logged');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return back()->with('status','Activity removed');
    }
}
