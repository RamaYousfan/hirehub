<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\ProposalService;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function store(\App\Http\Requests\Proposal\StoreProposalRequest $request, ProposalService $service)
    {
        return response()->json(
            $service->create([
                'project_id' => $request->project_id,
                'freelancer_id' => Auth::id(),
                'proposed_amount' => $request->proposed_amount,
                'cover_letter' => $request->cover_letter,
                'delivery_days' => $request->delivery_days,
                'status' => 'pending'
            ])
        );
    }

    public function show(Proposal $proposal)
    {
        return $proposal->load([
            'project.client',
            'freelancer.profile'
        ]);
    }
}