<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\EventCalendarService;
use Illuminate\Http\Request;

class EventCalendarController extends Controller
{
    public function index(Request $request, EventCalendarService $calendarService)
    {
        $calendar = $calendarService->buildForCustomer(
            auth()->user(),
            $request->get('month')
        );

        $selectedDate = $request->get('date');

        return view('customer.calendar.index', array_merge($calendar, [
            'selectedDate' => $selectedDate,
        ]));
    }
}
