@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <x-page-header :title="'مرحبًا، ' . ($user->full_name ?: $user->username)" subtitle="نظرة سريعة على نشاط المركز" />

    @if ($beneficiaries)
        <x-card title="إجمالي المستفيدين" class="beneficiaries-card">
            <x-slot name="actions">
                <span class="muted">
                    إجمالي <span class="num">{{ number_format($beneficiaries['total']) }}</span> مستفيد
                </span>
            </x-slot>

            <div class="beneficiary-breakdown">
                <article class="beneficiary-breakdown__item beneficiary-breakdown__item--employee">
                    <span class="beneficiary-breakdown__icon" aria-hidden="true">
                        <i class="fa-solid fa-user-tie"></i>
                    </span>
                    <div class="beneficiary-breakdown__content">
                        <span class="beneficiary-breakdown__label">التدريب الاداري</span>
                        <span class="beneficiary-breakdown__count"> عدد المستفيدين = 
                            <span class="num">{{ number_format($beneficiaries['employees']) }}</span> موظف
                        </span>
                        <span class="beneficiary-breakdown__programs">
                            عدد البرامج  <strong class="num">{{ number_format($beneficiaries['employeePrograms']) }}</strong> برنامج تدريبي
                        </span>
                    </div>
                </article>

                <article class="beneficiary-breakdown__item beneficiary-breakdown__item--citizen">
                    <span class="beneficiary-breakdown__icon" aria-hidden="true">
                        <i class="fa-solid fa-id-card"></i>
                    </span>
                    <div class="beneficiary-breakdown__content">
                        <span class="beneficiary-breakdown__label">المواطنون</span>
                        <span class="beneficiary-breakdown__count"> عدد المستفيدين =
                            <span class="num">{{ number_format($beneficiaries['citizens']) }}</span> مواطن
                        </span>
                        <span class="beneficiary-breakdown__programs">
                            عدد البرامج  <strong class="num">{{ number_format($beneficiaries['citizenPrograms']) }}</strong> برنامج تدريبي
                        </span>
                    </div>
                </article>
            </div>
        </x-card>
    @endif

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

    @canany(['EMPLOYERS_MANAGE', 'TRAINEES_MANAGE', 'REPORTS_VIEW'])
        <x-card title="خريطة كثافة المتدربين حسب جهة العمل" :flush="true" class="density-map-card">
            <x-slot name="actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('employers.index') }}">
                    <i class="fa-solid fa-building" aria-hidden="true"></i> جهات العمل
                </a>
            </x-slot>

            <div id="trainee-density" class="density-map"
                 data-url="{{ route('employers.map-data') }}"
                 data-base-url="{{ url('employers') }}">
                <div id="trainee-density-toolbar" class="density-map__toolbar" hidden>
                    <div class="density-map__summary">
                        <span><strong id="trainee-density-centers">—</strong> جهة عمل على الخريطة</span>
                        <span><strong id="trainee-density-trainees">—</strong> متدرب</span>
                    </div>
                    <ul class="density-map__legend" aria-label="دليل كثافة المتدربين">
                        <li><span class="density-dot density-dot--high" aria-hidden="true"></span> كثافة عالية</li>
                        <li><span class="density-dot density-dot--mid" aria-hidden="true"></span> كثافة متوسطة</li>
                        <li><span class="density-dot density-dot--low" aria-hidden="true"></span> كثافة منخفضة</li>
                    </ul>
                </div>

                <div class="density-map__body">
                    <div id="trainee-density-map" class="density-map__canvas"
                         role="application"
                         aria-label="خريطة توزيع المتدربين حسب جهة العمل"></div>

                    <div id="trainee-density-loading" class="density-map__state">
                        <i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i>
                        <p>جارٍ تحميل بيانات الخريطة…</p>
                    </div>

                    <div id="trainee-density-empty" class="density-map__state" hidden>
                        <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                        <p>لا توجد جهات عمل لديها متدربون وإحداثيات لعرضها على الخريطة بعد.</p>
                        @can('EMPLOYERS_MANAGE')
                            <a class="btn btn-outline btn-sm" href="{{ route('employers.index') }}">إضافة إحداثيات جهة عمل</a>
                        @endcan
                    </div>

                    <div id="trainee-density-error" class="density-map__state" hidden>
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        <p>تعذّر تحميل الخريطة. تحقق من اتصال الإنترنت ثم أعد تحميل الصفحة.</p>
                    </div>
                </div>
            </div>
        </x-card>
    @endcanany

    <x-card title="ابدأ من هنا">
        <p class="muted" style="margin:0">استخدم القائمة الجانبية للوصول إلى وحدات النظام. الوحدات المعلّمة "قريبًا" سيتم تفعيلها تباعًا.</p>
    </x-card>
@endsection

@canany(['EMPLOYERS_MANAGE', 'TRAINEES_MANAGE', 'REPORTS_VIEW'])
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
        (function () {
            var root = document.getElementById('trainee-density');
            if (!root) return;

            var canvas = document.getElementById('trainee-density-map');
            var loading = document.getElementById('trainee-density-loading');
            var empty = document.getElementById('trainee-density-empty');
            var error = document.getElementById('trainee-density-error');
            var toolbar = document.getElementById('trainee-density-toolbar');
            var centersEl = document.getElementById('trainee-density-centers');
            var traineesEl = document.getElementById('trainee-density-trainees');

            function showError() {
                loading.hidden = true;
                error.hidden = false;
            }

            if (typeof L === 'undefined' || !root.dataset.url) {
                showError();
                return;
            }

            var palette = { low: '#1d5a9c', mid: '#e8a030', high: '#e8802f' };

            function densityTone(count, max, total) {
                if (total <= 1 || count >= max || max <= 0) return 'high';

                var ratio = count / max;
                if (ratio >= 0.67) return 'high';
                if (ratio >= 0.34) return 'mid';

                return 'low';
            }

            function popupContent(item, baseUrl) {
                var wrap = document.createElement('div');
                wrap.className = 'density-popup';
                wrap.dir = 'rtl';

                var title = document.createElement('strong');
                title.textContent = item.name;
                wrap.appendChild(title);

                if (item.address) {
                    var address = document.createElement('div');
                    address.className = 'density-popup__address muted';
                    address.textContent = item.address;
                    wrap.appendChild(address);
                }

                var count = document.createElement('div');
                count.className = 'density-popup__count';
                count.innerHTML = '<span class="num">' + Number(item.employees_count).toLocaleString('en-US') + '</span> متدرب';
                wrap.appendChild(count);

                if (baseUrl) {
                    var link = document.createElement('a');
                    link.href = baseUrl.replace(/\/$/, '') + '/' + encodeURIComponent(item.id);
                    link.textContent = 'عرض التفاصيل';
                    wrap.appendChild(link);
                }

                return wrap;
            }

            fetch(root.dataset.url, { headers: { 'Accept': 'application/json' } })
                .then(function (response) {
                    if (!response.ok) throw new Error('HTTP ' + response.status);

                    return response.json();
                })
                .then(function (payload) {
                    var items = (payload && Array.isArray(payload.data)) ? payload.data.filter(function (item) {
                        return Number.isFinite(Number(item.latitude)) && Number.isFinite(Number(item.longitude));
                    }) : [];

                    if (!items.length) {
                        loading.hidden = true;
                        empty.hidden = false;
                        return;
                    }

                    var total = items.reduce(function (sum, item) {
                        return sum + Number(item.employees_count || 0);
                    }, 0);
                    var max = items.reduce(function (top, item) {
                        return Math.max(top, Number(item.employees_count || 0));
                    }, 0);

                    centersEl.textContent = items.length.toLocaleString('en-US');
                    traineesEl.textContent = total.toLocaleString('en-US');
                    toolbar.hidden = false;
                    loading.hidden = true;

                    var map = L.map(canvas, {
                        scrollWheelZoom: false,
                        zoomControl: true,
                        attributionControl: true
                    });

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
                    }).addTo(map);

                    var bounds = [];

                    items.forEach(function (item) {
                        var count = Number(item.employees_count || 0);
                        var lat = Number(item.latitude);
                        var lng = Number(item.longitude);
                        var ratio = max > 0 ? count / max : 0;
                        var radius = Math.round(7 + Math.sqrt(ratio) * 23);
                        var tone = densityTone(count, max, items.length);

                        var marker = L.circleMarker([lat, lng], {
                            radius: radius,
                            color: palette[tone],
                            weight: 2,
                            fillColor: palette[tone],
                            fillOpacity: 0.55
                        });

                        marker.bindPopup(popupContent(item, root.dataset.baseUrl));
                        marker.bindTooltip(item.name + ' — ' + count.toLocaleString('en-US') + ' متدرب', {
                            direction: 'top',
                            offset: [0, -6]
                        });
                        marker.addTo(map);
                        bounds.push([lat, lng]);
                    });

                    if (bounds.length === 1) {
                        map.setView(bounds[0], 12);
                    } else {
                        map.fitBounds(bounds, { padding: [36, 36], maxZoom: 12 });
                    }

                    window.requestAnimationFrame(function () { map.invalidateSize(); });
                })
                .catch(showError);
        })();
        </script>
    @endpush
@endcanany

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
