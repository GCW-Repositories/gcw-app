<?php
/**
 * Calendar Page Template - Fixed Initialization
 */
include 'header.php';
?>

<!-- Calendar Assets -->
<script src="./assets/js/libs/fullcalendar.js?ver=3.3.0"></script>
<style>
    /* Spacing Adjustment */
    .nk-content.calendar-content {
        padding-top: 110px !important;
    }

    /* FullCalendar Overrides for ActiveCollab Aesthetic */
    .fc .fc-col-header-cell {
        background: #fff;
        font-weight: 700;
        color: #8094ae;
        padding: 10px 0;
    }

    .fc .fc-col-header-cell-cushion {
        display: block;
    }

    .fc .fc-col-header-cell-cushion .day-name {
        font-size: 11px;
        text-transform: uppercase;
        color: #8094ae;
        font-weight: 500;
    }

    .fc .fc-col-header-cell-cushion .day-number {
        font-size: 18px;
        color: #364a63;
        display: block;
        margin-top: 4px;
    }

    /* Current Day Highlight */
    .fc .fc-day-today {
        background: rgba(75, 82, 204, 0.05) !important;
    }

    .fc .fc-col-header-cell.fc-day-today .day-number {
        color: #fff;
        background: #4b52cc;
        width: 36px;
        height: 36px;
        line-height: 36px;
        border-radius: 8px;
        margin: 4px auto 0;
    }

    /* Weekend Stripes */
    .fc-day-sat,
    .fc-day-sun {
        background: repeating-linear-gradient(45deg, #f9fafc, #f9fafc 10px, #ffffff 10px, #ffffff 20px) !important;
    }

    /* Custom Toolbar */
    .calendar-toolbar {
        background: #fff;
        padding: 15px 25px;
        border: 1px solid #e5e9f2;
        border-radius: 8px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<div class="nk-content calendar-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Calendar</h3>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <!-- Toolbar -->
                    <div class="calendar-toolbar">
                        <div class="d-flex align-items-center">
                            <div class="btn-group me-3">
                                <button class="btn btn-icon btn-white border" id="cal-prev"><em
                                        class="icon ni ni-chevron-left"></em></button>
                                <div class="btn btn-white border font-weight-bold" id="cal-date-title"
                                    style="min-width: 150px;">...</div>
                                <button class="btn btn-icon btn-white border" id="cal-next"><em
                                        class="icon ni ni-chevron-right"></em></button>
                            </div>
                            <button class="btn btn-white border" id="cal-today">Today</button>
                        </div>
                        <div class="d-flex align-items-center g-2">
                            <div class="btn-group">
                                <button class="btn btn-white border btn-icon text-soft active" id="view-week"><em
                                        class="icon ni ni-view-col"></em></button>
                                <button class="btn btn-white border btn-icon text-soft" id="view-month"><em
                                        class="icon ni ni-grid-fill"></em></button>
                                <button class="btn btn-white border btn-icon text-soft" id="view-day"><em
                                        class="icon ni ni-calendar-check"></em></button>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="calendar-legend px-1 mb-3">
                        <ul class="d-flex flex-wrap" style="list-style: none; padding: 0; margin: 0;">
                            <li class="me-4 mb-2 d-flex align-items-center"><span
                                    class="dot dot-lg bg-danger me-2"></span> <span
                                    class="fs-13px fw-medium text-secondary">Regular Holiday</span></li>
                            <li class="me-4 mb-2 d-flex align-items-center"><span
                                    class="dot dot-lg bg-warning me-2"></span> <span
                                    class="fs-13px fw-medium text-secondary">Special Non-Working</span></li>
                            <li class="me-4 mb-2 d-flex align-items-center"><span
                                    class="dot dot-lg bg-info me-2"></span> <span
                                    class="fs-13px fw-medium text-secondary">Special Working Day</span></li>
                            <li class="me-4 mb-2 d-flex align-items-center"><span class="me-2"
                                    style="display:inline-block; width:12px; height:12px; background:rgba(32, 201, 151, 0.2); border: 1px solid rgba(32, 201, 151, 0.5); border-radius:2px;"></span>
                                <span class="fs-13px fw-medium text-secondary">Long Weekend</span></li>
                        </ul>
                    </div>

                    <!-- Calendar Card -->
                    <div class="card card-bordered bg-white">
                        <div class="card-inner">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        // V5 Initialization without separate plugins if they are bundled
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            headerToolbar: false, // Custom toolbar used
            firstDay: 1, // Monday start to match standard work week
            height: 'auto',
            nowIndicator: true,
            slotDuration: '01:00:00',
            allDaySlot: true,
            dayHeaderContent: function (arg) {
                const date = arg.date;
                const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                const d = date.getDate();
                const dayName = days[date.getDay()];

                if (arg.view.type === 'dayGridMonth') {
                    return { html: '<div class="day-name">' + dayName + '</div>' };
                }
                
                return {
                    html: '<div class="day-name">' + dayName + '</div><div class="day-number">' + (d < 10 ? '0' + d : d) + '</div>'
                };
            },
            events: [
                {
                    title: 'Analysis Phase',
                    start: new Date().toISOString().split('T')[0] + 'T10:00:00',
                    end: new Date().toISOString().split('T')[0] + 'T12:00:00',
                    className: 'fc-event-primary'
                },
                // Regular Holidays (2026)
                { title: "New Year's Day", start: '2026-01-01', className: 'fc-event-danger', allDay: true },
                { title: "Eid'l Fitr", start: '2026-03-20', className: 'fc-event-danger', allDay: true },
                { title: "Good Friday", start: '2026-04-03', className: 'fc-event-danger', allDay: true },
                { title: "Day of Valor", start: '2026-04-09', className: 'fc-event-danger', allDay: true },
                { title: "Labor Day", start: '2026-05-01', className: 'fc-event-danger', allDay: true },
                { title: "Independence Day", start: '2026-06-12', className: 'fc-event-danger', allDay: true },
                { title: "National Heroes Day", start: '2026-08-31', className: 'fc-event-danger', allDay: true },
                { title: "Bonifacio Day", start: '2026-11-30', className: 'fc-event-danger', allDay: true },
                { title: "Christmas Day", start: '2026-12-25', className: 'fc-event-danger', allDay: true },
                { title: "Rizal Day", start: '2026-12-30', className: 'fc-event-danger', allDay: true },

                // Special Non-Working Holidays (2026)
                { title: "Chinese New Year", start: '2026-02-17', className: 'fc-event-warning', allDay: true },
                { title: "Black Saturday", start: '2026-04-04', className: 'fc-event-warning', allDay: true },
                { title: "Ninoy Aquino Day", start: '2026-08-21', className: 'fc-event-warning', allDay: true },
                { title: "All Saints’ Day", start: '2026-11-01', className: 'fc-event-warning', allDay: true },
                { title: "All Souls’ Day", start: '2026-11-02', className: 'fc-event-warning', allDay: true },
                { title: "Immaculate Conception", start: '2026-12-08', className: 'fc-event-warning', allDay: true },
                { title: "Christmas Eve", start: '2026-12-24', className: 'fc-event-warning', allDay: true },
                { title: "Last Day of the Year", start: '2026-12-31', className: 'fc-event-warning', allDay: true },

                // Special Working Day (2026)
                { title: "EDSA Revolution Anniversary", start: '2026-02-25', className: 'fc-event-info', allDay: true },

                // Long Weekends (2026) - Background events
                { title: "Long Weekend", start: '2026-03-20', end: '2026-03-23', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-04-02', end: '2026-04-06', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-05-01', end: '2026-05-04', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-06-12', end: '2026-06-15', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-08-21', end: '2026-08-24', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-08-29', end: '2026-09-01', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-10-31', end: '2026-11-03', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-11-28', end: '2026-12-01', display: 'background', color: 'rgba(32, 201, 151, 0.2)' },
                { title: "Long Weekend", start: '2026-12-24', end: '2026-12-28', display: 'background', color: 'rgba(32, 201, 151, 0.2)' }
            ],
            datesSet: function (info) {
                document.getElementById('cal-date-title').innerText = info.view.title;
            }
        });

        calendar.render();

        // Toolbar Handlers
        document.getElementById('cal-prev').addEventListener('click', function () { calendar.prev(); });
        document.getElementById('cal-next').addEventListener('click', function () { calendar.next(); });
        document.getElementById('cal-today').addEventListener('click', function () { calendar.today(); });

        document.getElementById('view-week').addEventListener('click', function () { calendar.changeView('timeGridWeek'); });
        document.getElementById('view-month').addEventListener('click', function () { calendar.changeView('dayGridMonth'); });
        document.getElementById('view-day').addEventListener('click', function () { calendar.changeView('timeGridDay'); });
    });
</script>

<?php include 'footer.php'; ?>