<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribution;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah kontribusi Pending berdasarkan jenisnya.
        $pendingCounts = Contribution::query()
            ->where('current_status', 'PENDING')
            ->selectRaw('contribution_type, COUNT(*) as total')
            ->groupBy('contribution_type')
            ->pluck('total', 'contribution_type');

        // Ambil maksimal lima pengajuan terlama untuk setiap antrean.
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
                'title' => 'Theory Submissions',
                'description' => 'Theories proposed for existing cases.',
                'type' => 'THEORY_CREATE',
                'count' => (int) $pendingCounts->get('THEORY_CREATE', 0),
                'items' => $getPending(
                    'THEORY_CREATE',
                    ['submitter', 'targetCase', 'theoryData']
                ),
            ],
            [
                'number' => '03',
                'title' => 'Explanation Submissions',
                'description' => 'Proposed explanations for existing cases.',
                'type' => 'EXPLANATION_CREATE',
                'count' => (int) $pendingCounts->get('EXPLANATION_CREATE', 0),
                'items' => $getPending(
                    'EXPLANATION_CREATE',
                    ['submitter', 'targetCase']
                ),
            ],
            [
                'number' => '04',
                'title' => 'Information Contributions',
                'description' => 'Additional information submitted for existing cases.',
                'type' => 'INFORMATION_CONTRIBUTION',
                'count' => (int) $pendingCounts->get('INFORMATION_CONTRIBUTION', 0),
                'items' => $getPending(
                    'INFORMATION_CONTRIBUTION',
                    ['submitter', 'targetCase']
                ),
            ],
        ];

        $pendingTotal = (int) $pendingCounts->sum();

        return view('admin.dashboard', compact(
            'queues',
            'pendingTotal'
        ));
    }
}