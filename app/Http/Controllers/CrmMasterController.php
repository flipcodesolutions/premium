<?php

namespace App\Http\Controllers;

use App\Models\CrmMaster;

class CrmMasterController extends Controller
{
    /**
     * Display an active CRM Master record on the public frontend.
     */
    public function show(string $slug)
    {
        $record = CrmMaster::where('slug', $slug)->firstOrFail();

        if (!$record->status && !auth()->check()) {
            abort(404);
        }

        $otherRecords = CrmMaster::where('status', true)
            ->where('id', '!=', $record->id)
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderBy('id', 'asc')
            ->take(8)
            ->get();

        return view('crm-masters.show', compact('record', 'otherRecords'));
    }
}
