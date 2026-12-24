<?php

namespace App\Http\Controllers;

use App\Models\RewardGrant;
use App\Support\RewardSummary;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', RewardGrant::class);
        $student = $request->user();

        return response()->view('rewards.index', [
            'summary' => RewardSummary::forStudent($student),
            'badges' => $student->achievements()->orderByPivot('earned_at', 'desc')->get(),
            'grants' => $student->rewards()->latest('granted_at')->latest('id')->paginate(10)->fragment('riwayat'),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function leaderboard(): View
    {
        return view('rewards.leaderboard', ['leaders' => RewardSummary::leaders()]);
    }
}
