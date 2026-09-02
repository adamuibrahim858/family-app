<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Marriage;
use App\Models\Child;
use App\Models\Gallery;
use App\Models\Documentary;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function statistics(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_persons' => Person::count(),
                'alive_persons' => Person::where('status', 'alive')->count(),
                'deceased_persons' => Person::where('status', 'dead')->count(),
                'total_marriages' => Marriage::count(),
                'active_marriages' => Marriage::where('status', 'in_marriage')->count(),
                'total_children' => Child::count(),
                'total_galleries' => Gallery::count(),
                'total_documentaries' => Documentary::count(),
                'upcoming_events' => Event::where('starts_at', '>=', now())->count(),
            ]
        ]);
    }
}
