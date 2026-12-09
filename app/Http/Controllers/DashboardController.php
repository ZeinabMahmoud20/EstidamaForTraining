<?php

namespace App\Http\Controllers;

use App\Enums\TraineeType;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Nomination;
use App\Models\Trainee;
use App\Models\Trainer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $stats = [];
        $beneficiaries = null;

        if ($user->can('COURSES_VIEW')) {
            $stats[] = ['label' => 'إجمالي البرامج التدريبية', 'value' => Course::count(), 'icon' => 'fa-book-open', 'tone' => ''];
        }
        if ($user->can('SESSIONS_MANAGE')) {
            $stats[] = ['label' => 'الجلسات المجدولة', 'value' => CourseSession::count(), 'icon' => 'fa-calendar-days', 'tone' => ''];
        }
        if ($user->can('TRAINEES_MANAGE')) {
            $beneficiaries = [
                'total' => Trainee::count(),
                'employees' => Trainee::where('trainee_type', TraineeType::Employee->value)->count(),
                'employeePrograms' => $this->programsForType(TraineeType::Employee),
                'citizens' => Trainee::where('trainee_type', TraineeType::Citizen->value)->count(),
                'citizenPrograms' => $this->programsForType(TraineeType::Citizen),
            ];
        }
        if ($user->can('TRAINERS_MANAGE')) {
            $stats[] = ['label' => 'المدربون', 'value' => Trainer::count(), 'icon' => 'fa-chalkboard-user', 'tone' => ''];
        }
        if ($user->can('REVIEW_NOMINATION')) {
            $stats[] = ['label' => 'ترشيحات بانتظار المراجعة', 'value' => Nomination::where('status', 'submitted')->count(), 'icon' => 'fa-user-check', 'tone' => 'accent'];
        }

        return view('dashboard', compact('user', 'stats', 'beneficiaries'));
    }

    /**
     * Count the distinct training programs trainees of the given type are enrolled in.
     */
    private function programsForType(TraineeType $type): int
    {
        return Course::whereHas('courseSessions.enrollments.trainee', fn ($query) => $query
            ->where('trainee_type', $type->value))
            ->count();
    }
}
