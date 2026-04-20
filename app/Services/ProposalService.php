<?php

namespace App\Services;

use App\Models\Proposal;
use Illuminate\Support\Facades\DB;

class ProposalService
{
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            $proposal = Proposal::create($data);

            if ($data['status'] === 'accepted') {
                Proposal::where('project_id', $data['project_id'])
                    ->where('id', '!=', $proposal->id)
                    ->update(['status' => 'rejected']);
            }

            return $proposal;
        });
    }
}