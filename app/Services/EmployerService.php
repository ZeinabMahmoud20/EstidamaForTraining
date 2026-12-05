<?php

namespace App\Services;

use App\Models\Employer;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

/**
 * Creates/updates employers (workplaces) and prevents deleting ones
 * that still have employee trainees linked to them.
 */
class EmployerService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Employer
    {
        return Employer::create($this->attributes($data));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Employer $employer, array $data): Employer
    {
        $employer->update($this->attributes($data));

        return $employer;
    }

    public function delete(Employer $employer): void
    {
        if ($blockers = $this->deletionBlockers($employer)) {
            throw ValidationException::withMessages([
                'employer' => 'لا يمكن حذف جهة العمل لارتباطها بـ: '.implode('، ', $blockers).'.',
            ]);
        }

        $employer->delete();
    }

    /**
     * Reasons preventing deletion (empty array means the employer can be deleted).
     *
     * @return list<string>
     */
    public function deletionBlockers(Employer $employer): array
    {
        $blockers = [];

        if ($employer->employees()->exists()) {
            $blockers[] = 'موظفون متدربون';
        }

        return array_values(array_unique($blockers));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        Arr::forget($data, ['_token', '_method']);

        if (($data['is_active'] ?? null) === null) {
            $data['is_active'] = true;
        }

        return $data;
    }
}
