<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects' => Project::query()->count(),
            'skills' => Skill::query()->count(),
            'certifications' => Certification::query()->count(),
            'messages' => ContactMessage::query()->count(),
            'unread_messages' => ContactMessage::query()->unread()->count(),
        ];

        $recentMessages = ContactMessage::query()
            ->latest()
            ->limit(5)
            ->get();

        $recentProjects = Project::query()
            ->with('skills')
            ->latest()
            ->limit(5)
            ->get();

        $profile = Profile::query()->first();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentProjects', 'profile'));
    }
}
