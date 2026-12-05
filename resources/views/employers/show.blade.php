@extends('layouts.app')

@section('title', $employer->name)

@section('content')
    <x-page-header :title="$employer->name" subtitle="جهة عمل الموظفين المتدربين">
        <a class="btn btn-ghost" href="{{ route('employers.index') }}">
            <i class="fa-solid fa-arrow-right"></i> رجوع لجهات العمل
        </a>
        @can('EMPLOYERS_MANAGE')
            <a class="btn" href="{{ route('employers.edit', $employer) }}">
                <i class="fa-solid fa-pen"></i> تعديل
            </a>
            <form method="POST" action="{{ route('employers.destroy', $employer) }}"
                  data-confirm="هل تريد حذف جهة العمل «{{ $employer->name }}»؟">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit"><i class="fa-solid fa-trash"></i> حذف</button>
            </form>
        @endcan
    </x-page-header>

    <div class="grid grid-3" style="margin-block-end:18px">
        <x-stat label="الموظفون المتدربون" :value="$employer->employees_count" icon="fa-users" tone="ok" />
        <x-stat label="الحالة" :value="$employer->is_active ? 'نشطة' : 'غير نشطة'" icon="fa-circle-check" />
        <x-stat label="على الخريطة" :value="$employer->latitude !== null && $employer->longitude !== null ? 'نعم' : 'لا'" icon="fa-map-location-dot" />
    </div>

    <div class="grid grid-2">
        <x-card title="بيانات جهة العمل">
            <dl class="details">
                <div><dt>الاسم</dt><dd><strong>{{ $employer->name }}</strong></dd></div>
                <div><dt>الهاتف</dt><dd class="num">{{ $employer->phone ?: '—' }}</dd></div>
                <div><dt>العنوان</dt><dd>{{ $employer->address ?: '—' }}</dd></div>
                <div><dt>تاريخ الإضافة</dt><dd class="num">{{ $employer->created_at?->format('Y-m-d') ?? '—' }}</dd></div>
            </dl>
        </x-card>

        <x-card title="الموقع على الخريطة">
            <dl class="details">
                <div><dt>خط العرض</dt><dd class="num">{{ $employer->latitude !== null ? number_format($employer->latitude, 6) : '—' }}</dd></div>
                <div><dt>خط الطول</dt><dd class="num">{{ $employer->longitude !== null ? number_format($employer->longitude, 6) : '—' }}</dd></div>
            </dl>

            <p class="muted" style="margin-block-end:0">
                تُستخدم هذه الإحداثيات في خريطة الإحصائيات التي تعرض عدد الموظفين المتدربين لكل جهة عمل.
            </p>
        </x-card>
    </div>

    <div style="margin-block-start:18px">
        <x-card title="الموظفون المتدربون في هذه الجهة" :flush="true">
            @if ($employer->employees->isEmpty())
                <x-empty text="لا يوجد موظفون متدربون مرتبطون بهذه الجهة بعد." />
            @else
                <x-table>
                    <thead>
                        <tr>
                            <th>الموظف المتدرب</th>
                            <th>المسمى الوظيفي</th>
                            <th>الدرجة الوظيفية</th>
                            <th>التواصل</th>
                            <th>تاريخ التعيين</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employer->employees as $employee)
                            <tr>
                                <td>
                                    <a href="{{ route('trainees.show', $employee) }}"><strong>{{ $employee->full_name }}</strong></a>
                                    <div class="muted num" style="font-size:.8rem">{{ $employee->national_id }}</div>
                                </td>
                                <td>{{ $employee->job_title ?: '—' }}</td>
                                <td>{{ $employee->jobGrade?->name ?? '—' }}</td>
                                <td>
                                    <div class="num">{{ $employee->phone ?: '—' }}</div>
                                    <div class="muted" style="font-size:.8rem">{{ $employee->email ?: 'بدون بريد' }}</div>
                                </td>
                                <td class="num">{{ $employee->hire_date?->format('Y-m-d') ?? '—' }}</td>
                                <td>
                                    @if ($employee->is_active)
                                        <x-badge tone="ok">نشط</x-badge>
                                    @else
                                        <x-badge>غير نشط</x-badge>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>
            @endif
        </x-card>
    </div>
@endsection
