@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <x-page-header :title="'مرحبًا، ' . ($user->full_name ?: $user->username)" subtitle="نظرة سريعة على نشاط المركز" />

    @if (count($stats))
        @php($palette = ['brand', 'accent', 'sky', 'gold', 'deep'])
        <div class="grid dashboard-stats">
            @foreach ($stats as $s)
                <x-stat
                    :label="$s['label']"
                    :value="$s['value']"
                    :icon="$s['icon']"
                    :tone="$palette[$loop->index % count($palette)]"
                    animate
                    :style="'--stat-i:' . $loop->index"
                />
            @endforeach
        </div>
    @endif

    <x-card title="ابدأ من هنا">
        <p class="muted" style="margin:0">استخدم القائمة الجانبية للوصول إلى وحدات النظام. الوحدات المعلّمة "قريبًا" سيتم تفعيلها تباعًا.</p>
    </x-card>
@endsection

@push('scripts')
    <script>
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            document.querySelectorAll('.stat--animated [data-count]').forEach(function (el) {
                var target = parseInt(el.dataset.count, 10);
                if (!Number.isFinite(target)) return;

                var duration = 900;
                var start = null;

                function step(now) {
                    if (start === null) start = now;
                    var progress = Math.min((now - start) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(target * eased).toLocaleString('en-US');
                    if (progress < 1) requestAnimationFrame(step);
                }

                requestAnimationFrame(step);
            });
        })();
    </script>
@endpush
