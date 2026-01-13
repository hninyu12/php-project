<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>University Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="University Management" />
    <meta name="author" content="Your Name" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJdZ5p0kU6S9Yx5A13B44kQWlRjWlB6fNl5D5S5tV4qNqFpBfQ2nZqI4fNl5WlQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Main Pink Color: #ec407a (Material Pink 400) */

        /* Light Pink Background: #fce4ec (Material Pink 50) */

        /* Darker Pink Hover: #d81b60 (Material Pink 600) */

        .bg-pink-main {

            background-color: #ec407a !important;

            color: white;
            /* ဖြူသောစာသား */

        }

        .bg-pink-light {

            background-color: #fce4ec !important;
            /* ဖြူဖျော့ရောင် */

        }

        .text-pink-main {

            color: #ec407a !important;

        }

        .app-sidebar.bg-body-secondary {

            /* Sidebar ကို Dark Mode ထားမည့်အစား Light Pink Group ထားပါမည် */

            background-color: #f8f9fa !important;
            /* Light background */

            border-right: 1px solid #f06292;

        }

        /* Sidebar Menu Links */

        .app-sidebar .sidebar-wrapper .nav-link {

            color: #343a40;
            /* Dark text for clarity */

        }

        .app-sidebar .sidebar-wrapper .nav-link.active,

        .app-sidebar .sidebar-wrapper .nav-link:hover {

            background-color: #fce4ec;
            /* Light pink on hover/active */

            color: #ec407a !important;
            /* Pink text on hover/active */

            border-left: 3px solid #ec407a;

        }

        .sidebar-brand .brand-text {

            color: #ec407a !important;

        }

        .navbar-nav .nav-item .nav-link:hover,

        .navbar-nav .nav-item .nav-link:focus {

            color: #ec407a !important;

        }

        /* Optional: Change AdminLTE primary color to the pink hue for charts/other components */

        /* Unfortunately, changing the main CSS variables requires recompilation or direct style overrides, 

         so we'll stick to class overrides for simplicity. */

    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-pink-light">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list text-pink-main"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen text-pink-main"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit text-pink-main" style="display: none"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown user-menu">
                        <a href="" class="nav-link">
                            <img src="{{ asset('dist/assets/img/Image (2).jpg') }}" class="user-image rounded-circle shadow" alt="User Image" />
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle text-pink-main" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>

                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">
            <div class="sidebar-brand">
                <a href="#" class="brand-link">
                    <i class="bi bi-bank2 text-pink-main"></i>
                    <span class="brand-text fw-light">University Management</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        {{-- <li class="nav-item">
<a href="{{ route('admin.users.index') }}" class="nav-link

                        {{ request()->routeIs('admin.users.*') ? 'active fw-bold' : '' }}">
                        <i class="bi bi-person"></i>
                        <p>User Information</p>
                        </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.departments.index') }}" class="nav-link

                  {{ request()->routeIs('admin.departments.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-building"></i>
                                <p>Department Information</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.academic_years.index') }}" class="nav-link

                  {{ request()->routeIs('admin.academic_years.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-mortarboard"></i>
                                <p>Academic_Year Information</p>
                            </a>
                        </li> --}}
                        <li class="nav-item">
                            <a href="{{ route('student.timetables.index') }}" class="nav-link

                  {{ request()->routeIs('student.timetables.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-calendar-week"></i>
                                <p>Timetable</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.notices.index') }}" class="nav-link

                  {{ request()->routeIs('student.notices.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-bell"></i>
                                <p>Notice Board</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.assignments.index') }}" class="nav-link

                  {{ request()->routeIs('student.assignments.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-file-earmark"></i>
                                <p>Assignment Information</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.blogs.index') }}" class="nav-link

                  {{ request()->routeIs('student.blogs.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-threads"></i>
                                <p>Blog</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('student.dashboard') }}" class="nav-link

                  {{ request()->routeIs('student.dashboard.*') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-speedometer2 "></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main">
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">

                        @yield ('content')
                        @stack('scripts')
                    </div>
                </div>
            </div>
        </main>
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <strong>

                Copyright &copy; 2014-2024&nbsp;
                <a href="https://adminlte.io" class="text-decoration-none text-pink-main">AdminLTE.io</a>.
            </strong>

            All rights reserved.
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js" integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script src=" {{ asset('dist/js/adminlte.js') }}"></script>
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

        const Default = {

            scrollbarTheme: 'os-theme-light',

            scrollbarAutoHide: 'leave',

            scrollbarClickScroll: true,

        };

        document.addEventListener('DOMContentLoaded', function() {

            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

            if (sidebarWrapper && typeof OverlayScrollbarsGlobal ? .OverlayScrollbars !== 'undefined') {

                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {

                    scrollbars: {

                        theme: Default.scrollbarTheme,

                        autoHide: Default.scrollbarAutoHide,

                        clickScroll: Default.scrollbarClickScroll,

                    },

                });

            }

        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>
    <script>
        const connectedSortables = document.querySelectorAll('.connectedSortable');

        connectedSortables.forEach((connectedSortable) => {

            let sortable = new Sortable(connectedSortable, {

                group: 'shared',

                handle: '.card-header',

            });

        });

        const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');

        cardHeaders.forEach((cardHeader) => {

            cardHeader.style.cursor = 'move';

        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js" integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
    <script>
        // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT

        // IT'S ALL JUST JUNK FOR DEMO

        // ++++++++++++++++++++++++++++++++++++++++++

        const sales_chart_options = {

            series: [

                {

                    name: 'Digital Goods',

                    data: [28, 48, 40, 19, 86, 27, 90],

                },

                {

                    name: 'Electronics',

                    data: [65, 59, 80, 81, 56, 55, 40],

                },

            ],

            chart: {

                height: 300,

                type: 'area',

                toolbar: {

                    show: false,

                },

            },

            legend: {

                show: false,

            },

            // Chart Colors ကို Pink နဲ့ Green (Secondary) သို့ ပြောင်းထားသည်

            colors: ['#ec407a', '#20c997'],

            dataLabels: {

                enabled: false,

            },

            stroke: {

                curve: 'smooth',

            },

            xaxis: {

                type: 'datetime',

                categories: [

                    '2023-01-01',

                    '2023-02-01',

                    '2023-03-01',

                    '2023-04-01',

                    '2023-05-01',

                    '2023-06-01',

                    '2023-07-01',

                ],

            },

            tooltip: {

                x: {

                    format: 'MMMM yyyy',

                },

            },

        };

        const sales_chart = new ApexCharts(

            document.querySelector('#revenue-chart'),

            sales_chart_options,

        );

        sales_chart.render();

    </script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js" integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js" integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
    <script>
        const visitorsData = {

            US: 398, // USA

            SA: 400, // Saudi Arabia

            CA: 1000, // Canada

            DE: 500, // Germany

            FR: 760, // France

            CN: 300, // China

            AU: 700, // Australia

            BR: 600, // Brazil

            IN: 800, // India

            GB: 320, // Great Britain

            RU: 3000, // Russia

        };

        // World map by jsVectorMap

        const map = new jsVectorMap({

            selector: '#world-map',

            map: 'world',

        });

        // Sparkline charts

        // Chart colors are kept neutral to match AdminLTE default style, 

        // but can be changed to pink if preferred.

        const option_sparkline1 = {

            series: [

                {

                    data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],

                },

            ],

            chart: {

                type: 'area',

                height: 50,

                sparkline: {

                    enabled: true,

                },

            },

            stroke: {

                curve: 'straight',

            },

            fill: {

                opacity: 0.3,

            },

            yaxis: {

                min: 0,

            },

            // Chart Color ကို Pink ဖျော့ဖျော့ပြောင်းထားသည်

            colors: ['#F8BBDA'],

        };

        const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);

        sparkline1.render();

        const option_sparkline2 = {

            series: [

                {

                    data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],

                },

            ],

            chart: {

                type: 'area',

                height: 50,

                sparkline: {

                    enabled: true,

                },

            },

            stroke: {

                curve: 'straight',

            },

            fill: {

                opacity: 0.3,

            },

            yaxis: {

                min: 0,

            },

            colors: ['#F8BBDA'],

        };

        const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);

        sparkline2.render();

        const option_sparkline3 = {

            series: [

                {

                    data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],

                },

            ],

            chart: {

                type: 'area',

                height: 50,

                sparkline: {

                    enabled: true,

                },

            },

            stroke: {

                curve: 'straight',

            },

            fill: {

                opacity: 0.3,

            },

            yaxis: {

                min: 0,

            },

            colors: ['#F8BBDA'],

        };

        const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);

        sparkline3.render();

    </script>
</body>
</html>
