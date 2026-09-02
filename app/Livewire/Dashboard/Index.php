<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Person;
use App\Models\Marriage;
use App\Models\Child;
use App\Models\Event;
use App\Models\ActivityLog;
use App\Models\SystemNotification;

class Index extends Component
{
    public function render()
    {
        $totalPersons = Person::count();
        $livingMembers = Person::where('status', 'alive')->count();
        $deceasedMembers = Person::where('status', 'dead')->count();
        $totalMarriages = Marriage::count();
        $totalChildren = Child::count();
        $upcomingEvents = Event::where('starts_at', '>=', now())->count();
        $notificationsCount = SystemNotification::where('status', 'unread')->count();

        // Chart Data
        $genderDistribution = [
            'male' => Person::where('gender', 'male')->count(),
            'female' => Person::where('gender', 'female')->count(),
            'other' => Person::where('gender', 'other')->count(),
        ];

        $marriageTypes = [
            'traditional' => Marriage::where('marriage_type', 'traditional')->count(),
            'court' => Marriage::where('marriage_type', 'court')->count(),
            'religious' => Marriage::where('marriage_type', 'religious')->count(),
            'customary' => Marriage::where('marriage_type', 'customary')->count(),
        ];

        $recentActivities = ActivityLog::with('user')->latest()->take(8)->get();

        $upcomingBirthdays = Person::whereNotNull('date_of_birth')
            ->where('status', 'alive')
            ->take(5)
            ->get();

        return view('livewire.dashboard.index', compact(
            'totalPersons',
            'livingMembers',
            'deceasedMembers',
            'totalMarriages',
            'totalChildren',
            'upcomingEvents',
            'notificationsCount',
            'genderDistribution',
            'marriageTypes',
            'recentActivities',
            'upcomingBirthdays'
        ))->layout('components.layouts.app', ['title' => 'Dashboard']);
    }
}
