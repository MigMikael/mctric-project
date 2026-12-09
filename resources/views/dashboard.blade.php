@php
    /*
     * Menu configuration belongs to this view.
     * No additional controller variables are required.
     */
    $dashboardMenus = [
        'overview' => [
            'label' => 'ภาพรวม',
            'icon' => 'fas fa-chart-pie',
        ],
        'businesses' => [
            'label' => 'โครงการ',
            'icon' => 'fas fa-building',
            'description' => 'จัดการข้อมูลโครงการและสถานะการแสดงผล',
        ],
        'careers' => [
            'label' => 'ตำแหน่งงาน',
            'icon' => 'fas fa-briefcase',
            'description' => 'จัดการข้อมูลตำแหน่งงานที่เปิดรับสมัคร',
        ],
        'clients' => [
            'label' => 'ลูกค้า',
            'icon' => 'fas fa-handshake',
            'description' => 'จัดการข้อมูลลูกค้าและองค์กรที่ร่วมงาน',
        ],
        'awards' => [
            'label' => 'รางวัล',
            'icon' => 'fas fa-award',
            'description' => 'จัดการข้อมูลรางวัลและความสำเร็จ',
        ],
        'board-directors' => [
            'label' => 'คณะกรรมการบริษัท',
            'icon' => 'fas fa-users',
            'description' => 'จัดการข้อมูลและลำดับการแสดงคณะกรรมการบริษัท',
        ],
        'executive-committees' => [
            'label' => 'คณะกรรมการบริหาร',
            'icon' => 'fas fa-user-friends',
            'description' => 'จัดการข้อมูลและลำดับการแสดงคณะกรรมการบริหาร',
        ],
        'managements' => [
            'label' => 'คณะผู้บริหาร',
            'icon' => 'fas fa-user-tie',
            'description' => 'จัดการข้อมูลและลำดับการแสดงคณะผู้บริหาร',
        ],
        'news' => [
            'label' => 'ข่าวสาร',
            'icon' => 'fas fa-newspaper',
            'description' => 'จัดการข่าวสารและเนื้อหาประชาสัมพันธ์',
        ],
        'users' => [
            'label' => 'ผู้ดูแลระบบ',
            'icon' => 'fas fa-user-shield',
            'description' => 'จัดการบัญชีผู้ดูแลในระบบ',
        ],
    ];

    /*
     * Resolve the current section from the existing backend value,
     * then fall back to the current URL.
     */
    if (($activeTab ?? null) === 'boardDirectors') {
        $activeTab = 'board-directors';
    }

    $dashboardSection =
        isset($activeTab) && is_string($activeTab) && array_key_exists($activeTab, $dashboardMenus) ? $activeTab : null;

    if ($dashboardSection === null) {
        foreach ($dashboardMenus as $key => $menu) {
            if (
                request()->is('dashboard/' . $key) ||
                request()->is('dashboard/' . $key . '/*') ||
                ($key !== 'overview' && request()->is($key . '/search'))
            ) {
                $dashboardSection = $key;
                break;
            }
        }
    }

    $dashboardSection = $dashboardSection ?? 'overview';
    $dashboardCurrent = $dashboardMenus[$dashboardSection];

    /*
     * Only read the data for the selected section.
     * Missing variables safely produce an empty list.
     */
    $dashboardRows = [];

    $dashboardImageFields = [
        'businesses' => 'cover_image',
        'careers' => 'image_id',
        'clients' => 'image_id',
        'awards' => 'image_id',
        'managements' => 'image_id',
        'board-directors' => 'image_id',
        'executive-committees' => 'image_id',
        'news' => 'cover_image_id',
    ];
    $dashboardImageField = $dashboardImageFields[$dashboardSection] ?? null;

    switch ($dashboardSection) {
        case 'businesses':
            $dashboardRows = $businesses ?? [];
            break;
        case 'careers':
            $dashboardRows = $careers ?? [];
            break;
        case 'clients':
            $dashboardRows = $clients ?? [];
            break;
        case 'awards':
            $dashboardRows = $awards ?? [];
            break;
        case 'managements':
            $dashboardRows = $managements ?? [];
            break;
        case 'board-directors':
            $dashboardRows = $boardDirectors ?? [];
            break;
        case 'executive-committees':
            $dashboardRows = $executiveCommittees ?? [];
            break;
        case 'news':
            $dashboardRows = $news ?? [];
            break;
        case 'users':
            $dashboardRows = $users ?? [];
            break;
    }

    $dashboardUser = auth()->user();
    $dashboardUserName = $dashboardUser ? $dashboardUser->name : 'ผู้ใช้งาน';
    $dashboardIsAdmin = $dashboardUser && $dashboardUser->email === 'admin@gmail.com';

    $dashboardSearch = $search ?? request()->query('query', '');
    $dashboardSearch = is_scalar($dashboardSearch) ? (string) $dashboardSearch : '';

    $dashboardCanSort = in_array($dashboardSection, ['managements', 'board-directors', 'executive-committees'], true);

    $dashboardHasPagination =
        is_object($dashboardRows) &&
        method_exists($dashboardRows, 'links') &&
        method_exists($dashboardRows, 'hasPages');

    $dashboardTotal =
        is_object($dashboardRows) && method_exists($dashboardRows, 'total')
            ? $dashboardRows->total()
            : count($dashboardRows);
@endphp

<!doctype html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $dashboardCurrent['label'] }} | Backoffice</title>
    <link href="https://fonts.googleapis.com/css?family=Prompt" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL::asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Start Dashboard CSS -->
    <link href="{{ URL::asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}"
        rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css"
        integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
</head>

<body>
    <button class="bo-overlay" type="button" aria-label="ปิดเมนู" tabindex="-1" data-close-menu></button>

    <aside class="bo-sidebar" id="dashboard-sidebar" aria-label="เมนูหลัก">
        <a class="bo-brand" href="{{ url('/dashboard/overview') }}">
            <img class="bo-brand-logo" src="{{ asset('image/logo.png') }}" alt="McTRIC">
            <span>
                <strong>McTRIC</strong>
                <small>BACKOFFICE</small>
            </span>
        </a>

        <nav class="bo-navigation">
            <div class="bo-navigation-label">WORKSPACE</div>

            @foreach ($dashboardMenus as $key => $menu)
                <a class="bo-menu {{ $dashboardSection === $key ? 'is-active' : '' }}"
                    href="{{ url('/dashboard/' . $key) }}" @if ($dashboardSection === $key) aria-current="page" @endif>
                    <span class="bo-menu-icon" aria-hidden="true">
                        <i class="{{ $menu['icon'] }}"></i>
                    </span>
                    <span>{{ $menu['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="bo-sidebar-footer">
            <a class="bo-menu" href="{{ url('/') }}" target="_blank" rel="noopener">
                <span class="bo-menu-icon" aria-hidden="true"><i class="fas fa-external-link-alt"></i></span>
                <span>ดูเว็บไซต์</span>
            </a>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf

                <button class="bo-menu" type="submit">
                    <span class="bo-menu-icon" aria-hidden="true"><i class="fas fa-sign-out-alt"></i></span>
                    <span>ออกจากระบบ</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="bo-main" id="dashboard-main">
        <header class="bo-topbar">
            <div class="bo-topbar-left">
                <button class="bo-mobile-toggle" id="dashboard-menu-toggle" type="button"
                    aria-controls="dashboard-sidebar" aria-expanded="false" aria-label="เปิดเมนู"><i class="fas fa-bars"
                        aria-hidden="true"></i></button>

                <div>
                    <div class="bo-topbar-title">ระบบจัดการเว็บไซต์ McTRIC</div>
                </div>
            </div>

            <div class="bo-account">
                <div class="bo-avatar" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr(trim($dashboardUserName), 0, 1, 'UTF-8'), 'UTF-8') }}
                </div>
                <div class="bo-account-name">{{ $dashboardUserName }}</div>
            </div>
        </header>

        <main class="bo-content">
            <div class="bo-breadcrumb">
                Backoffice / {{ $dashboardCurrent['label'] }}
            </div>

            <div class="bo-page-heading">
                <div>
                    <h1>{{ $dashboardCurrent['label'] }}</h1>
                    <p>
                        {{ $dashboardCurrent['description'] ?? 'ภาพรวมโครงการและการจัดการเว็บไซต์' }}
                    </p>
                </div>

                @if ($dashboardSection !== 'overview')
                    <div class="bo-actions">
                        @if ($dashboardCanSort)
                            <a class="bo-button" href="{{ url('/' . $dashboardSection . '/sort') }}">
                                <i class="fas fa-sort" aria-hidden="true"></i> เรียงลำดับ
                            </a>
                        @endif

                        <a class="bo-button bo-button-primary" href="{{ url('/' . $dashboardSection . '/create') }}">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                            เพิ่มข้อมูล
                        </a>
                    </div>
                @endif
            </div>

            @if (session('success'))
                <div class="bo-alert" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bo-alert bo-alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="bo-alert bo-alert-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if ($dashboardSection === 'overview')
                {{-- Only overview data is accessed in this branch. --}}
                <div class="bo-stats">
                    <a class="bo-stat" href="{{ url('/dashboard/businesses/status/work_in_process') }}">
                        <div class="bo-stat-label">
                            <span class="bo-status-dot bo-status-dot-progress" aria-hidden="true"></span>
                            โครงการที่กำลังดำเนินการ
                        </div>

                        <div class="bo-stat-number">
                            {{ isset($inProgressCount) ? number_format($inProgressCount) : '—' }}
                        </div>

                        <div class="bo-stat-link">ดูรายการโครงการ <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </div>
                    </a>

                    <a class="bo-stat" href="{{ url('/dashboard/businesses/status/complete') }}">
                        <div class="bo-stat-label">
                            <span class="bo-status-dot bo-status-dot-complete" aria-hidden="true"></span>
                            โครงการที่แล้วเสร็จ
                        </div>

                        <div class="bo-stat-number">
                            {{ isset($completeCount) ? number_format($completeCount) : '—' }}
                        </div>

                        <div class="bo-stat-link">ดูรายการโครงการ <i class="fas fa-arrow-right"
                                aria-hidden="true"></i></div>
                    </a>
                </div>

                @if (!isset($inProgressCount) || !isset($completeCount))
                    <p class="bo-record-meta">
                        ยังไม่มีข้อมูลสรุปสำหรับหน้านี้
                        <a href="{{ url('/dashboard/overview') }}">
                            เปิดหน้าภาพรวม
                        </a>
                    </p>
                @endif

                <section class="bo-panel" aria-labelledby="quick-links-heading">
                    <div class="bo-panel-heading">
                        <h2 id="quick-links-heading">จัดการข้อมูลเว็บไซต์</h2>
                    </div>

                    <div class="bo-quick-links">
                        @foreach ($dashboardMenus as $key => $menu)
                            @if ($key !== 'overview')
                                <a class="bo-quick-link" href="{{ url('/dashboard/' . $key) }}">
                                    <span class="bo-quick-icon" aria-hidden="true">
                                        <i class="{{ $menu['icon'] }}"></i>
                                    </span>
                                    {{ $menu['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </section>
            @else
                {{-- Only the selected section's collection is rendered. --}}
                <section class="bo-panel" aria-labelledby="records-heading">
                    <div class="bo-panel-heading">
                        <h2 id="records-heading">
                            รายการ{{ $dashboardCurrent['label'] }}
                            <span class="bo-count">
                                {{ number_format($dashboardTotal) }} รายการ
                            </span>
                        </h2>

                        <form class="bo-search" method="POST"
                            action="{{ url('/' . $dashboardSection . '/search') }}" role="search">
                            @csrf

                            <input type="search" name="query" value="{{ $dashboardSearch }}"
                                placeholder="ค้นหาข้อมูล..." aria-label="ค้นหา{{ $dashboardCurrent['label'] }}">

                            <button class="bo-button" type="submit">
                                ค้นหา
                            </button>

                            @if ($dashboardSearch !== '')
                                <a class="bo-button" href="{{ url('/dashboard/' . $dashboardSection) }}">
                                    ล้าง
                                </a>
                            @endif
                        </form>
                    </div>

                    @if (count($dashboardRows) > 0)
                        <div class="bo-table-scroll" tabindex="0" role="region"
                            aria-label="ตาราง{{ $dashboardCurrent['label'] }}">
                            <table class="bo-table">
                                <thead>
                                    <tr>
                                        <th scope="col">ข้อมูล</th>
                                        <th scope="col">
                                            {{ $dashboardSection === 'users' ? 'บัญชี' : 'การแสดงผล' }}
                                        </th>
                                        <th scope="col">วันที่สร้าง</th>
                                        <th scope="col" style="text-align: right;">
                                            จัดการ
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($dashboardRows as $dashboardRow)
                                        @php
                                            $recordId = data_get($dashboardRow, 'id');

                                            $recordTitle =
                                                data_get($dashboardRow, 'name') ?:
                                                data_get($dashboardRow, 'title') ?:
                                                data_get($dashboardRow, 'position') ?:
                                                'รายการ #' . $recordId;

                                            if (
                                                in_array(
                                                    $dashboardSection,
                                                    ['managements', 'board-directors', 'executive-committees'],
                                                    true,
                                                )
                                            ) {
                                                $useThaiName =
                                                    app()->getLocale() === 'th' &&
                                                    filled(data_get($dashboardRow, 'first_name_th')) &&
                                                    filled(data_get($dashboardRow, 'last_name_th'));
                                                $recordTitle = trim(
                                                    data_get(
                                                        $dashboardRow,
                                                        $useThaiName ? 'first_name_th' : 'first_name',
                                                        '',
                                                    ) .
                                                        ' ' .
                                                        data_get(
                                                            $dashboardRow,
                                                            $useThaiName ? 'last_name_th' : 'last_name',
                                                            '',
                                                        ),
                                                );
                                                $recordTitle =
                                                    $recordTitle !== '' ? $recordTitle : 'รายการ #' . $recordId;
                                            }

                                            $recordEmail = data_get($dashboardRow, 'email');
                                            $recordCover = $dashboardImageField
                                                ? data_get($dashboardRow, $dashboardImageField)
                                                : null;
                                            $recordDisplay = data_get($dashboardRow, 'display');
                                            $recordCreated = data_get($dashboardRow, 'created_at');

                                            $recordDate =
                                                $recordCreated instanceof \DateTimeInterface
                                                    ? $recordCreated->format('d/m/Y')
                                                    : '—';

                                            $recordIsUser = $dashboardSection === 'users';

                                            $recordCanEdit =
                                                !$recordIsUser ||
                                                $dashboardIsAdmin ||
                                                ($dashboardUser && (string) $dashboardUser->id === (string) $recordId);

                                            $recordCanDelete =
                                                !$recordIsUser ||
                                                ($dashboardIsAdmin &&
                                                    (string) $dashboardUser->id !== (string) $recordId);

                                            $recordViewUrl = null;
                                            $recordViewReason = 'ไม่มีหน้าดูข้อมูลสำหรับเมนูนี้';

                                            if (
                                                in_array(
                                                    $dashboardSection,
                                                    ['businesses', 'careers', 'clients', 'awards'],
                                                    true,
                                                )
                                            ) {
                                                $recordViewUrl = url('/' . $dashboardSection . '/' . $recordId);
                                            } elseif ($dashboardSection === 'news' && data_get($dashboardRow, 'slug')) {
                                                $recordViewUrl = url('/news/' . data_get($dashboardRow, 'slug'));
                                            } elseif ($dashboardSection === 'managements') {
                                                $recordViewUrl = url('/about') . '#management-heading';
                                            } elseif ($dashboardSection === 'board-directors') {
                                                $recordViewUrl = url('/about') . '#board-director-heading';
                                            } elseif ($dashboardSection === 'executive-committees') {
                                                $recordViewUrl = url('/about') . '#executive-committee-heading';
                                            }
                                        @endphp

                                        <tr>
                                            <td>
                                                <div class="bo-record">
                                                    @if ($recordCover && !$recordIsUser)
                                                        <img class="bo-thumbnail{{ in_array($dashboardSection, ['clients', 'awards'], true) ? ' bo-thumbnail-contain' : '' }}"
                                                            src="{{ url('/image/show/' . $recordCover) }}"
                                                            alt="" loading="lazy">
                                                    @else
                                                        <span class="bo-thumbnail-placeholder" aria-hidden="true">
                                                            <i class="{{ $dashboardCurrent['icon'] }}"></i>
                                                        </span>
                                                    @endif

                                                    <div>
                                                        <div class="bo-record-title">
                                                            {{ $recordTitle }}
                                                        </div>

                                                        <div class="bo-record-meta">
                                                            @if ($recordIsUser && $recordEmail)
                                                                {{ $recordEmail }}
                                                            @else
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if ($recordIsUser)
                                                    <span class="bo-badge bo-badge-muted">
                                                        บัญชีผู้ใช้งาน
                                                    </span>
                                                @elseif ($recordDisplay === null)
                                                    <span class="bo-record-meta">—</span>
                                                @elseif ($recordDisplay)
                                                    <span class="bo-badge">
                                                        แสดงผล
                                                    </span>
                                                @else
                                                    <span class="bo-badge bo-badge-muted">
                                                        ซ่อน
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                <span class="bo-record-meta">
                                                    {{ $recordDate }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="bo-row-actions">
                                                    @if ($recordId !== null)
                                                        @if (!in_array($dashboardSection, ['clients', 'users'], true))
                                                            @if ($recordViewUrl)
                                                                <a class="bo-button bo-button-small"
                                                                    href="{{ $recordViewUrl }}">
                                                                    ดูข้อมูล
                                                                </a>
                                                            @else
                                                                <button class="bo-button bo-button-small"
                                                                    type="button" disabled
                                                                    title="{{ $recordViewReason }}"
                                                                    aria-label="ดูข้อมูล: {{ $recordViewReason }}">
                                                                    ดูข้อมูล
                                                                </button>
                                                            @endif
                                                        @endif
                                                        @if ($recordCanEdit)
                                                            <a class="bo-button bo-button-small"
                                                                href="{{ url('/' . $dashboardSection . '/' . $recordId . '/edit') }}">
                                                                แก้ไข
                                                            </a>
                                                        @endif

                                                        @if ($recordCanDelete)
                                                            <form method="POST"
                                                                action="{{ url('/' . $dashboardSection . '/' . $recordId) }}"
                                                                data-delete-form>
                                                                @csrf
                                                                @method('DELETE')

                                                                <button
                                                                    class="bo-button bo-button-small bo-button-danger"
                                                                    type="submit">
                                                                    ลบ
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="bo-pagination">
                            <div class="bo-pagination-summary">
                                @if ($dashboardHasPagination)
                                    แสดง
                                    {{ number_format($dashboardRows->firstItem()) }}–{{ number_format($dashboardRows->lastItem()) }}
                                    จากทั้งหมด {{ number_format($dashboardTotal) }} รายการ
                                @else
                                    แสดงทั้งหมด {{ number_format($dashboardTotal) }} รายการ
                                @endif
                            </div>
                            @if ($dashboardHasPagination && $dashboardRows->hasPages())
                                <div class="bo-pagination-controls">
                                    {{ $dashboardRows->links() }}
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="bo-empty">
                            <div class="bo-empty-icon" aria-hidden="true"><i class="fas fa-inbox"></i></div>

                            <h3>
                                {{ $dashboardSearch !== '' ? 'ไม่พบข้อมูลที่ค้นหา' : 'ยังไม่มีข้อมูล' }}
                            </h3>

                            <p>
                                {{ $dashboardSearch !== ''
                                    ? 'ลองเปลี่ยนคำค้นหา หรือล้างการค้นหาเพื่อดูรายการทั้งหมด'
                                    : 'เริ่มต้นเพิ่มข้อมูลด้วยปุ่มด้านบนได้เลย' }}
                            </p>
                        </div>
                    @endif
                </section>
            @endif
        </main>
    </div>

    <script>
        (function() {
            'use strict';

            var toggle = document.getElementById('dashboard-menu-toggle');
            var sidebar = document.getElementById('dashboard-sidebar');
            var main = document.getElementById('dashboard-main');
            var overlay = document.querySelector('[data-close-menu]');
            var mobile = window.matchMedia('(max-width: 767px)');

            function isOpen() {
                return document.body.classList.contains('bo-menu-open');
            }

            function setMenu(open, returnFocus) {
                open = Boolean(open && mobile.matches);

                document.body.classList.toggle('bo-menu-open', open);

                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute(
                    'aria-label',
                    open ? 'ปิดเมนู' : 'เปิดเมนู'
                );

                /*
                 * Keep the hidden mobile sidebar out of keyboard navigation.
                 * Desktop navigation remains available.
                 */
                sidebar.inert = mobile.matches && !open;
                main.inert = open;

                if (mobile.matches && !open) {
                    sidebar.setAttribute('aria-hidden', 'true');
                } else {
                    sidebar.removeAttribute('aria-hidden');
                }

                if (open) {
                    var firstLink = sidebar.querySelector('a[href]');
                    if (firstLink) firstLink.focus();
                } else if (returnFocus) {
                    toggle.focus();
                }
            }

            toggle.addEventListener('click', function() {
                setMenu(!isOpen(), true);
            });

            overlay.addEventListener('click', function() {
                setMenu(false, true);
            });

            document.addEventListener('keydown', function(event) {
                if (!isOpen()) return;

                if (event.key === 'Escape') {
                    event.preventDefault();
                    setMenu(false, true);
                    return;
                }

                if (event.key !== 'Tab') return;

                var focusable = sidebar.querySelectorAll(
                    'a[href], button:not([disabled])'
                );

                if (!focusable.length) return;

                var first = focusable[0];
                var last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });

            function handleViewportChange() {
                setMenu(false, false);
            }

            if (mobile.addEventListener) {
                mobile.addEventListener('change', handleViewportChange);
            } else {
                mobile.addListener(handleViewportChange);
            }

            setMenu(false, false);

            document.querySelectorAll('[data-delete-form]').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    var confirmed = window.confirm(
                        'ยืนยันการลบข้อมูลนี้? เมื่อลบแล้วจะไม่สามารถกู้คืนได้'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }
                });
            });
        })();
    </script>
</body>

</html>
