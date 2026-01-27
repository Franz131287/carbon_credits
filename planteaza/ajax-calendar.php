<?php
/**
 * AJAX endpoint for calendar data
 * Returns calendar HTML for a given month and year
 */

header('Content-Type: application/json');

// Get parameters
$month = isset($_GET['month']) ? intval($_GET['month']) : null;
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Flag to track if we need to find first event month
$findFirstEventMonth = ($month === null);

// Month names in Romanian
$monthNames = [
    1 => 'Ianuarie', 2 => 'Februarie', 3 => 'Martie', 4 => 'Aprilie',
    5 => 'Mai', 6 => 'Iunie', 7 => 'Iulie', 8 => 'August',
    9 => 'Septembrie', 10 => 'Octombrie', 11 => 'Noiembrie', 12 => 'Decembrie'
];

// Get all actions from CRM API for calendar events
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=all_actions_details&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response_all_actions = json_decode(curl_exec($ch), true);
curl_close($ch);

// Fallback to active actions if all_actions is empty
if (empty($response_all_actions)) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "type=active_actions_details&pID=1");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response_all_actions = json_decode(curl_exec($ch), true);
    curl_close($ch);
}

if (empty($response_all_actions)) {
    $response_all_actions = [];
}

// If no month specified, find the first month with an event
if ($findFirstEventMonth && !empty($response_all_actions)) {
    $firstEventDate = null;
    foreach ($response_all_actions as $event) {
        if (isset($event['Date']) && !empty($event['Date'])) {
            $eventDate = strtotime($event['Date']);
            if ($eventDate !== false) {
                if ($firstEventDate === null || $eventDate < $firstEventDate) {
                    $firstEventDate = $eventDate;
                }
            }
        }
    }

    // Set calendar to the month of the first event
    if ($firstEventDate !== null) {
        $month = intval(date('n', $firstEventDate));
        $year = intval(date('Y', $firstEventDate));
    } else {
        $month = date('n');
    }
} elseif ($month === null) {
    $month = date('n');
}

// Validate month and year
if ($month < 1 || $month > 12) {
    $month = date('n');
}
if ($year < 2000 || $year > 2100) {
    $year = date('Y');
}

// Generate calendar function with events data
function generateCalendar($month, $year, $events) {
    $firstDay = mktime(0, 0, 0, $month, 1, $year);
    $daysInMonth = date('t', $firstDay);
    $dayOfWeek = date('N', $firstDay); // 1 (Monday) to 7 (Sunday)

    $calendar = [];

    // Add empty days before the first day of the month
    for ($i = 1; $i < $dayOfWeek; $i++) {
        $calendar[] = ['day' => '', 'hasEvent' => false, 'events' => []];
    }

    // Add all days of the month
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $currentDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $dayEvents = [];

        // Collect all events on this day
        foreach ($events as $event) {
            if (isset($event['Date']) && strpos($event['Date'], $currentDate) === 0) {
                // Number of seedlings is calculated as Number * 15 (same as main site)
                $seedlings_count = isset($event['Number']) ? ($event['Number'] * 15) : 0;
                $dayEvents[] = [
                    'id' => $event['ID'] ?? '',
                    'name' => $event['Name'] ?? '',
                    'location' => $event['LocationSimple'] ?? '',
                    'date' => $event['Date'] ?? '',
                    'seedlings' => $seedlings_count,
                    'points' => $event['Points'] ?? 0,
                    'volunteersNeeded' => isset($event['VolunteersNeeded']) ? intval($event['VolunteersNeeded']) - intval($event['Volunteers'] ?? 0) : 0
                ];
            }
        }

        $calendar[] = [
            'day' => $day,
            'date' => $currentDate,
            'hasEvent' => !empty($dayEvents),
            'events' => $dayEvents,
            'isToday' => ($currentDate === date('Y-m-d'))
        ];
    }

    return $calendar;
}

// Generate calendar days
$calendarDays = generateCalendar($month, $year, $response_all_actions);

// Calculate previous and next month
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $month + 1;
$nextYear = $year;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// Generate calendar HTML with click handlers for days with events
$calendarHtml = '';

foreach ($calendarDays as $dayData) {
    $classes = ['day'];
    if ($dayData['hasEvent']) {
        $classes[] = 'event-day';
    }
    if (isset($dayData['isToday']) && $dayData['isToday']) {
        $classes[] = 'active';
    }
    $classString = implode(' ', $classes);

    // Add data attributes and click handler for days with events
    if ($dayData['hasEvent'] && !empty($dayData['day'])) {
        $eventsJson = htmlspecialchars(json_encode($dayData['events']), ENT_QUOTES, 'UTF-8');
        $dateFormatted = date('j F Y', strtotime($dayData['date']));
        $calendarHtml .= '<div class="' . $classString . '" data-date="' . $dayData['date'] . '" data-events=\'' . $eventsJson . '\' onclick="showDayEvents(this)">' . $dayData['day'] . '</div>';
    } else {
        $calendarHtml .= '<div class="' . $classString . '">' . $dayData['day'] . '</div>';
    }
}

// Return JSON response
echo json_encode([
    'success' => true,
    'currentMonth' => $month,
    'currentYear' => $year,
    'currentMonthName' => $monthNames[$month],
    'prevMonth' => $prevMonth,
    'prevYear' => $prevYear,
    'prevMonthName' => $monthNames[$prevMonth],
    'nextMonth' => $nextMonth,
    'nextYear' => $nextYear,
    'nextMonthName' => $monthNames[$nextMonth],
    'calendarHtml' => $calendarHtml
]);
