<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\DashboardStats;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(DashboardStats $dashboardStats)
    {
        $tasks = Task::where('user_id', Auth::id());

        return view('dashboard', [
            'stats' => $dashboardStats->summary($tasks),
            'urgentTasks' => $dashboardStats->urgentTasks($tasks),
        ]);
    }
}
