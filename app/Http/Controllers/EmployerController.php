<?php

namespace App\Http\Controllers;

use App\Enums\TraineeType;
use App\Http\Requests\StoreEmployerRequest;
use App\Http\Requests\UpdateEmployerRequest;
use App\Models\Employer;
use App\Models\Trainee;
use App\Services\EmployerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployerController extends Controller
{
    public function __construct(private readonly EmployerService $employers) {}

    public function index(Request $request): View
    {
        $term = trim((string) $request->input('q'));
        $sort = (string) $request->input('sort');

        $employers = Employer::query()
            ->withCount('employees')
            ->when($term !== '', function ($query) use ($term) {
                $like = '%'.$term.'%';
                $query->where(fn ($q) => $q
                    ->where('name', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhere('phone', 'like', $like));
            })
            ->when($request->filled('is_active'), fn ($q) => $q->where('is_active', $request->boolean('is_active')))
            ->when($sort === 'employees_asc', fn ($q) => $q->orderBy('employees_count')->orderBy('name'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when(! in_array($sort, ['employees_asc', 'name'], true), fn ($q) => $q->orderByDesc('employees_count')->orderBy('name'))
            ->paginate(15)
            ->withQueryString();

        return view('employers.index', [
            'employers' => $employers,
            'totalEmployers' => Employer::count(),
            'activeEmployers' => Employer::where('is_active', true)->count(),
            'employeesCount' => Trainee::where('trainee_type', TraineeType::Employee->value)->count(),
            'unassignedEmployeesCount' => Trainee::where('trainee_type', TraineeType::Employee->value)
                ->whereNull('employer_id')
                ->count(),
        ]);
    }

    public function create(): View
    {
        return view('employers.create');
    }

    public function store(StoreEmployerRequest $request): RedirectResponse
    {
        $employer = $this->employers->create($request->validated());

        return redirect()
            ->route('employers.show', $employer)
            ->with('success', 'تمت إضافة جهة العمل بنجاح.');
    }

    public function show(Employer $employer): View
    {
        $employer->load([
            'employees' => fn ($query) => $query
                ->with('jobGrade:id,name')
                ->orderBy('full_name'),
        ])->loadCount('employees');

        return view('employers.show', ['employer' => $employer]);
    }

    public function edit(Employer $employer): View
    {
        return view('employers.edit', ['employer' => $employer]);
    }

    public function update(UpdateEmployerRequest $request, Employer $employer): RedirectResponse
    {
        $this->employers->update($employer, $request->validated());

        return redirect()
            ->route('employers.show', $employer)
            ->with('success', 'تم تحديث بيانات جهة العمل بنجاح.');
    }

    public function destroy(Employer $employer): RedirectResponse
    {
        try {
            $this->employers->delete($employer);
        } catch (ValidationException $exception) {
            return redirect()
                ->route('employers.show', $employer)
                ->with('error', $exception->validator->errors()->first('employer'));
        }

        return redirect()
            ->route('employers.index')
            ->with('success', 'تم حذف جهة العمل بنجاح.');
    }

    /**
     * Data source for the dashboard density map: employers (training centres)
     * that have employee trainees and known coordinates, with their counts.
     */
    public function mapData(): JsonResponse
    {
        $employers = Employer::query()
            ->withCount('employees')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->has('employees')
            ->orderByDesc('employees_count')
            ->orderBy('name')
            ->get(['id', 'name', 'address', 'latitude', 'longitude'])
            ->map(fn (Employer $employer) => [
                'id' => $employer->id,
                'name' => $employer->name,
                'address' => $employer->address,
                'latitude' => $employer->latitude,
                'longitude' => $employer->longitude,
                'employees_count' => $employer->employees_count,
            ]);

        return response()->json(['data' => $employers]);
    }
}
