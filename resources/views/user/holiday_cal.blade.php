@extends('user.layout.app')

@section('title', 'Holiday Calendar | IT Management System')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div class="calendar-card">
    <div class="calendar-header-flex">
        <div class="header-titles">
            <h1 class="main-title">Holiday Calendar</h1>
            <p class="sub-title">2026 Company Schedule</p>
        </div>

        <div class="header-actions">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" id="monthSearch" placeholder="Type month..." class="custom-input">
            </div>
            
            <div class="legend-container">
                <span class="legend-pill public">
                    <span class="dot red"></span> Public
                </span>
                <span class="legend-pill company">
                    <span class="dot blue"></span> Company
                </span>
            </div>
        </div>
    </div>

    <div class="dark-nav-bar">
        <div class="dropdown-wrapper">
            <button id="viewBtn" class="btn-dark">
                <i class="fa-solid fa-layer-group"></i> View <i class="fa-solid fa-chevron-down chevron"></i>
            </button>
            <div id="viewMenu" class="dropdown-content hidden">
                <button onclick="changeCalendarView('dayGridMonth')">Month Grid</button>
                <button onclick="changeCalendarView('multiMonthYear')">Year Grid</button>
                <button onclick="changeCalendarView('listMonth')">Month List</button>
                <button onclick="changeCalendarView('listYear')">Yearly List</button>
            </div>
        </div>

        <div class="center-controls">
            <button id="prevBtn" class="nav-arrow">‹</button>
            
            <div class="dropdown-wrapper">
                <button id="titleBtn" class="title-selector">
                    <span id="calendarTitle">January 2026</span>
                    <i class="fa-solid fa-chevron-down chevron"></i>
                </button>
                <div id="monthMenu" class="month-grid-dropdown hidden">
                    @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $i => $m)
                        <button onclick="jumpToMonth({{ $i }})">{{ $m }}</button>
                    @endforeach
                </div>
            </div>

            <button id="nextBtn" class="nav-arrow">›</button>
        </div>

        <button id="todayBtn" class="btn-primary">TODAY</button>
    </div>

    <div id="calendar"></div>
</div>

<style>
    /* 1. Container Styles */
    .calendar-card {
        max-width: 1100px;
        margin: 30px auto;
        padding: 20px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', Roboto, sans-serif;
    }

    /* 2. Header Layout */
    .calendar-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .main-title { font-size: 24px; font-weight: 700; color: #1e293b; margin: 0; }
    .sub-title { font-size: 12px; color: #64748b; font-style: italic; margin-top: 4px; }

    .header-actions { display: flex; align-items: center; gap: 15px; }
    .search-box { position: relative; }
    .search-icon { position: absolute; left: 12px; top: 11px; color: #94a3b8; font-size: 12px; }
    .custom-input {
        padding: 8px 12px 8px 35px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        width: 180px;
        outline: none;
        background: #f8fafc;
    }

    /* 3. Dark Nav Bar */
    .dark-nav-bar {
        background: #0f172a;
        padding: 12px 20px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        color: white;
    }

    .btn-dark {
        background: #1e293b;
        color: white;
        border: 1px solid #334155;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-primary {
        background: #4f46e5;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 11px;
        cursor: pointer;
    }

    .center-controls { display: flex; align-items: center; gap: 20px; }
    .nav-arrow {
        background: none;
        border: none;
        color: #94a3b8;
        font-size: 28px;
        cursor: pointer;
        transition: 0.2s;
    }
    .nav-arrow:hover { color: white; }
    .title-selector {
        background: none;
        border: none;
        color: white;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        text-transform: uppercase;
    }

    /* 4. Dropdowns */
    .dropdown-wrapper { position: relative; }
    .hidden { display: none !important; }
    
    .dropdown-content {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        min-width: 160px;
        box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        border-radius: 8px;
        z-index: 100;
        margin-top: 10px;
        overflow: hidden;
    }
    .dropdown-content button {
        width: 100%;
        text-align: left;
        padding: 10px 15px;
        border: none;
        background: none;
        font-size: 12px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
    }
    .dropdown-content button:hover { background: #f5f3ff; }

    .month-grid-dropdown {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 5px;
        padding: 10px;
        box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        border-radius: 8px;
        z-index: 100;
        margin-top: 10px;
        width: 220px;
    }
    .month-grid-dropdown button {
        padding: 10px;
        border: none;
        background: #f8fafc;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
        cursor: pointer;
    }
    .month-grid-dropdown button:hover { background: #4f46e5; color: white; }

    /* 5. Legend */
    .legend-container { display: flex; gap: 10px; }
    .legend-pill {
        display: flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }
    .legend-pill.public { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
    .legend-pill.company { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .dot { width: 6px; height: 6px; border-radius: 50%; margin-right: 6px; }
    .dot.red { background: #ef4444; }
    .dot.blue { background: #3b82f6; }

    /* 6. FullCalendar Overrides */
    .fc-theme-standard td, .fc-theme-standard th { border-color: #f1f5f9 !important; }
    .fc-col-header-cell { background: #f8fafc; padding: 10px 0 !important; font-size: 11px; color: #64748b; }
    .holiday-event { font-weight: bold !important; font-size: 10px !important; text-align: center; }


    /* List View Styling */
.fc-list-event {
    cursor: pointer;
    transition: background 0.2s;
}

/* Make the list event title stand out */
.fc-list-event-title {
    font-weight: 700 !important;
    padding: 12px !important;
}

/* Remove the default small colored dot in list view if you want a cleaner look */
.fc-list-event-graphic {
    display: none; 
}

/* Adjust the date header in list view */
.fc-list-day-cushion {
    background: #f1f5f9 !important;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 800;
    color: #475569;
}

/* Ensure the text color follows our logic in list view */
.fc-list-event-title a {
    color: inherit !important;
    text-decoration: none;
}
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>

    // Search Functionality
const monthList = ["january", "february", "march", "april", "may", "june", "july", "august", "september", "october", "november", "december"];

document.getElementById('monthSearch').addEventListener('input', function() {
    const val = this.value.toLowerCase().trim();
    
    // Trigger search after 3 characters to avoid jumping too early
    if (val.length >= 3) {
        const matchIndex = monthList.findIndex(m => m.startsWith(val));
        
        if (matchIndex !== -1 && window.calendar) {
            // Construct the date string: YYYY-MM-DD
            // String().padStart(2, '0') ensures 1 becomes 01, 2 becomes 02, etc.
            const targetMonth = String(matchIndex + 1).padStart(2, '0');
            const targetDate = `2026-${targetMonth}-01`;
            
            window.calendar.gotoDate(targetDate);
            
            // Optional: visual feedback by highlighting the input briefly
            this.style.borderColor = "#4f46e5";
        }
    } else {
        this.style.borderColor = "#e2e8f0";
    }
});

    const currentYear = {{ date('Y') }};

    function toggleMenu(id) {
        const menu = document.getElementById(id);
        const other = (id === 'viewMenu') ? 'monthMenu' : 'viewMenu';
        document.getElementById(other).classList.add('hidden');
        menu.classList.toggle('hidden');
    }

    function changeCalendarView(view) {
        if(window.calendar) {
            window.calendar.changeView(view);
            document.getElementById('viewMenu').classList.add('hidden');
        }
    }

    function jumpToMonth(monthIndex) {
        if(window.calendar) {
            window.calendar.gotoDate(`${currentYear}-${String(monthIndex + 1).padStart(2, '0')}-01`);
            document.getElementById('monthMenu').classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        
        const holidays = [
            @foreach($holidays as $holiday)
            {
                title: "{{ $holiday->title }}",
                start: "{{ $holiday->holiday_date }}",
                colorType: "{{ strtolower($holiday->type) }}",
                isPast: {{ \Carbon\Carbon::parse($holiday->holiday_date)->isPast() ? 'true' : 'false' }}
            },
            @endforeach
        ];

        window.calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: false,
    events: holidays.map(h => ({
        title: h.title,
        start: h.start,
        display: 'block',
        className: 'holiday-event',
        // Pass these as extendedProps so we can access them in eventDidMount
        extendedProps: {
            colorType: h.colorType,
            isPast: h.isPast
        },
        textColor: h.isPast ? '#94a3b8' : (h.colorType === 'public' ? '#dc2626' : '#2563eb'),
        backgroundColor: 'transparent',
        borderColor: 'transparent'
    })),
    // This part handles the List View colors
    eventDidMount: function(info) {
        if (info.view.type.includes('list')) {
            const props = info.event.extendedProps;
            let bgColor = '';
            
            if (props.isPast) {
                bgColor = '#f8fafc';
            } else {
                bgColor = (props.colorType === 'public') ? '#fff1f2' : '#eff6ff';
            }
            
            // Apply the background to the entire list row
            info.el.style.backgroundColor = bgColor;
        }
    },
            datesSet: function(info) {
                document.getElementById('calendarTitle').innerText = info.view.title;
            },
            dayCellDidMount: function(info) {
                const dateStr = info.date.toLocaleDateString('en-CA');
                const h = holidays.find(x => x.start === dateStr);
                if (h) {
                    info.el.style.backgroundColor = h.isPast ? '#f8fafc' : (h.colorType === 'public' ? '#fff1f2' : '#eff6ff');
                }
            }
        });

        window.calendar.render();

        // Control buttons
        document.getElementById('viewBtn').onclick = (e) => { e.stopPropagation(); toggleMenu('viewMenu'); };
        document.getElementById('titleBtn').onclick = (e) => { e.stopPropagation(); toggleMenu('monthMenu'); };
        document.getElementById('prevBtn').onclick = () => window.calendar.prev();
        document.getElementById('nextBtn').onclick = () => window.calendar.next();
        document.getElementById('todayBtn').onclick = () => window.calendar.today();

        window.onclick = () => {
            document.getElementById('viewMenu').classList.add('hidden');
            document.getElementById('monthMenu').classList.add('hidden');
        };
    });
</script>
@endsection