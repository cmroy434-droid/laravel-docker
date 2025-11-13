<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ImportExportController extends Controller
{
    public function export()
    {
        $rows = Client::all();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=clients.csv',
        ];
        $callback = function() use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['client_id','name','email','phone','company','address']);
            foreach ($rows as $c) {
                fputcsv($out, [$c->id,$c->name,$c->email,$c->phone,$c->company,$c->address]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required','file','mimes:csv,txt','max:5120']]);
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        while (($row = fgetcsv($handle)) !== false) {
            [$id,$name,$email,$phone,$company,$address] = $row;
            Client::updateOrCreate(['email' => $email], compact('name','email','phone','company','address'));
        }
        fclose($handle);
        return back()->with('status','Import completed');
    }
}
