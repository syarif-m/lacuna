<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribution;

class DashboardController extends Controller
{
    public function index()
    {
        // Count pending contributions by type.
        $pendingCounts = Contribution::query()
            ->where('current_status', 'PENDING')
            ->selectRaw('contribution_type, COUNT(*) as total')
            ->groupBy('contribution_type')
            ->pluck('total', 'contribution_type');

        // Retrieve up to five oldest pending submissions.
        $getPending = function (string $type, array $relations = []) {
            return Contribution::query()
                ->with($relations)
                ->where('contribution_type', $type)
                ->where('current_status', 'PENDING')
                ->orderBy('submitted_at')
                ->orderBy('id')
                ->limit(5)
                ->get();
        };

        $queues = [
            [
                'number' => '01',
                'title' => 'Case Submissions',
                'description' => 'New cases submitted by members.',
                'type' => 'CASE_CREATE',
                'count' => (int) $pendingCounts->get('CASE_CREATE', 0),
                'items' => $getPending(
                    'CASE_CREATE',
                    ['submitter', 'caseData']
                ),
            ],
            [
                'number' => '02',
                'title' => 'Explanation Submissions',
                'description' => 'Proposed explanations for existing cases.',
                'type' => 'EXPLANATION_CREATE',
                'count' => (int) $pendingCounts->get('EXPLANATION_CREATE', 0),
                'items' => $getPending(
                    'EXPLANATION_CREATE',
                    [
                        'submitter',
                        'targetCase',
                        'explanationData',
                        'sources',
                    ]
                ),
            ],
            [
                'number' => '03',
                'title' => 'Information Contributions',
                'description' => 'Additional information submitted for existing cases.',
                'type' => 'INFORMATION_CONTRIBUTION',
                'count' => (int) $pendingCounts->get('INFORMATION_CONTRIBUTION', 0),
                'items' => $getPending(
                'INFORMATION_CONTRIBUTION',
                [
                    'submitter',
                    'targetCase',
                    'informationData',
                    'sources',
                    'images',
                ]
            ),
            ],
        ];

        // Count only queues currently handled by the Admin Dashboard.
        $pendingTotal = collect($queues)->sum('count');

        return view('admin.dashboard', compact(
            'queues',
            'pendingTotal'
        ));
    }
}
