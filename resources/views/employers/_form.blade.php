@php($editing = isset($employer) && $employer && $employer->exists)

<form method="POST" action="{{ $editing ? route('employers.update', $employer) : route('employers.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid">
        <x-card title="بيانات جهة العمل">
            <div class="form-grid">
                <x-form.input name="name" label="اسم جهة العمل" :value="$editing ? $employer->name : null" required />
                <x-form.input name="phone" label="الهاتف" :value="$editing ? $employer->phone : null" />

                <x-form.textarea name="address" label="العنوان" wrapper="full"
                                 :value="$editing ? $employer->address : null" />

                <x-form.checkbox name="is_active" label="جهة العمل نشطة ومتاحة للاختيار"
                                 :checked="$editing ? $employer->is_active : true" />
            </div>
        </x-card>

        <x-card title="الموقع على الخريطة">
            <p class="muted" style="margin-block-start:0">
                الإحداثيات اختيارية، وتُستخدم لاحقًا لعرض إحصاءات المتدربين على الخريطة حسب جهة العمل.
            </p>

            <div class="form-grid">
                <x-form.input name="latitude" type="number" step="any" min="-90" max="90"
                              label="خط العرض (Latitude)"
                              :value="$editing ? $employer->latitude : null"
                              hint="مثال: 30.0444" />

                <x-form.input name="longitude" type="number" step="any" min="-180" max="180"
                              label="خط الطول (Longitude)"
                              :value="$editing ? $employer->longitude : null"
                              hint="مثال: 31.2357" />
            </div>
        </x-card>
    </div>

    <div class="actions" style="justify-content:flex-end;margin-block-start:18px">
        <a class="btn btn-ghost" href="{{ $editing ? route('employers.show', $employer) : route('employers.index') }}">إلغاء</a>
        <button type="submit" class="btn">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ $editing ? 'حفظ التعديلات' : 'إضافة جهة العمل' }}
        </button>
    </div>
</form>
