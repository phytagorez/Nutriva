<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OverviewRequest;
use App\Queries\GetDashboardOverview;
use Inertia\Inertia;
use Inertia\Response;

class OverviewController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(OverviewRequest $request, GetDashboardOverview $overview): Response
    {
        return Inertia::render('admin/Overview', [
            'overview' => fn () => $overview(
                $request->string('range', '24h')->toString(),
                $request->string('metric', 'ph')->toString(),
            ),
        ]);
    }
}
