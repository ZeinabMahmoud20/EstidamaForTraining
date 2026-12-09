@extends('layouts.app')

@section('title', 'جهات العمل')

@section('content')
    <x-page-header title="جهات العمل" subtitle="جهات عمل الموظفين وإحصاءات المتدربين المنتسبين إليها">
        @can('EMPLOYERS_MANAGE')
            <a class="btn" href="{{ route('employers.create') }}">
                <i class="fa-solid fa-plus"></i> جهة عمل جديدة
            </a>
        @endcan
    </x-page-header>

    <div class="grid grid-4" style="margin-block-end:18px">
        <x-stat label="إجمالي جهات العمل" :value="$totalEmployers" icon="fa-building" />
        <x-stat label="الجهات النشطة" :value="$activeEmployers" icon="fa-circle-check" tone="ok" />
        <x-stat label="الموظفون المتدربون" :value="$employeesCount" icon="fa-users" />
        <x-stat label="موظفون بدون جهة عمل" :value="$unassignedEmployeesCount" icon="fa-triangle-exclamation" tone="warn" />
    </div>

    <x-card title="بحث وتصفية">
        <form method="GET" action="{{ route('employers.index') }}" class="filter-grid">
            <x-form.input name="q" label="بحث" :value="request('q')"
                          placeholder="الاسم أو العنوان أو الهاتف..." />

            <div class="field">
                <label for="is_active">الحالة</label>
                <select id="is_active" name="is_active" class="control">
                    <option value="">الكل</option>
                    <option value="1" @selected(request('is_active') === '1')>نشطة</option>
                    <option value="0" @selected(request('is_active') === '0')>غير نشطة</option>
                </select>
            </div>

            <x-form.select name="sort" label="ترتيب حسب" :options="[
                'employees_desc' => 'الأكثر متدربين',
                'employees_asc' => 'الأقل متدربين',
                'name' => 'الاسم (أبجدي)',
            ]" :placeholder="false" :selected="request('sort', 'employees_desc')" />

            <div class="actions full">
                <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> تطبيق</button>
                <a class="btn btn-ghost" href="{{ route('employers.index') }}">إعادة ضبط</a>
            </div>
        </form>
    </x-card>

    <div style="margin-block-start:18px">
        <x-card :flush="true">
            @if ($employers->isEmpty())
                <x-empty text="لا توجد جهات عمل مطابقة لبحثك." />
            @else
                <x-table>
                    <thead>
                        <tr>
                            <th>جهة العمل</th>
                            <th>التواصل</th>
                            <th>الموظفون المتدربون</th>
                            <th>الموقع</th>
                            <th>الحالة</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employers as $employer)
                            <tr>
                                <td>
                                    <a href="{{ route('employers.show', $employer) }}"><strong>{{ $employer->name }}</strong></a>
                                    @if ($employer->address)
                                        <div class="muted" style="font-size:.8rem">{{ $employer->address }}</div>
                                    @endif
                                </td>
                                <td class="num">{{ $employer->phone ?: '—' }}</td>
                                <td>
                                    <a href="{{ route('employers.show', $employer) }}">
                                        <x-badge :tone="$employer->employees_count > 0 ? 'brand' : 'neutral'">
                                            {{ $employer->employees_count }} موظف
                                        </x-badge>
                                    </a>
                                </td>
                                <td>
                                    @if ($employer->latitude !== null && $employer->longitude !== null)
                                        <x-badge tone="ok">على الخريطة</x-badge>
                                    @else
                                        <span class="muted">بدون إحداثيات</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($employer->is_active)
                                        <x-badge tone="ok">نشطة</x-badge>
                                    @else
                                        <x-badge>غير نشطة</x-badge>
                                    @endif
                                </td>
                                <td class="actions-cell">
                                    <div class="actions" style="justify-content:flex-end">
                                        <a class="btn btn-ghost btn-sm" href="{{ route('employers.show', $employer) }}">تفاصيل</a>
                                        @can('EMPLOYERS_MANAGE')
                                            <a class="btn btn-outline btn-sm" href="{{ route('employers.edit', $employer) }}">تعديل</a>
                                            <form method="POST" action="{{ route('employers.destroy', $employer) }}"
                                                  data-confirm="هل تريد حذف جهة العمل «{{ $employer->name }}»؟">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm" type="submit">حذف</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-table>

                <div style="padding:0 18px 14px">
                    {{ $employers->links() }}
                </div>
            @endif
        </x-card>
    </div>
@endsection
