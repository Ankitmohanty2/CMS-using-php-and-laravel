<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $start = Carbon::parse($request->input('start', now()->startOfMonth()));
        $end = Carbon::parse($request->input('end', now()->endOfMonth()));

        $events = collect()
            ->merge($this->getMeetingEvents($start, $end))
            ->merge($this->getTaskEvents($start, $end))
            ->merge($this->getFollowUpEvents($start, $end))
            ->merge($this->getBirthdayEvents($start, $end));

        if ($request->wantsJson() || $request->input('format') === 'json') {
            return response()->json(['events' => $events->values()]);
        }

        return view('calendar.index', [
            'events' => $events->values(),
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
        ]);
    }

    protected function getMeetingEvents(Carbon $start, Carbon $end)
    {
        return Meeting::query()
            ->whereBetween('starts_at', [$start, $end])
            ->with('organizer:id,name')
            ->get()
            ->map(fn (Meeting $meeting) => [
                'id' => 'meeting-'.$meeting->id,
                'title' => $meeting->title,
                'start' => $meeting->starts_at?->toIso8601String(),
                'end' => $meeting->ends_at?->toIso8601String(),
                'type' => 'meeting',
                'status' => $meeting->status,
                'url' => route('meetings.show', $meeting),
                'color' => '#0d6efd',
            ]);
    }

    protected function getTaskEvents(Carbon $start, Carbon $end)
    {
        return Task::query()
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [$start, $end])
            ->with('assignee:id,name')
            ->get()
            ->map(fn (Task $task) => [
                'id' => 'task-'.$task->id,
                'title' => $task->title,
                'start' => $task->deadline?->toIso8601String(),
                'end' => $task->deadline?->toIso8601String(),
                'type' => 'task',
                'status' => $task->status,
                'priority' => $task->priority,
                'url' => route('tasks.show', $task),
                'color' => '#198754',
            ]);
    }

    protected function getFollowUpEvents(Carbon $start, Carbon $end)
    {
        return Lead::query()
            ->whereNotNull('follow_up_date')
            ->whereBetween('follow_up_date', [$start->toDateString(), $end->toDateString()])
            ->with('owner:id,name')
            ->get()
            ->map(fn (Lead $lead) => [
                'id' => 'followup-'.$lead->id,
                'title' => 'Follow-up: '.$lead->title,
                'start' => $lead->follow_up_date?->toDateString(),
                'allDay' => true,
                'type' => 'followup',
                'status' => $lead->status,
                'url' => route('leads.show', $lead),
                'color' => '#fd7e14',
            ]);
    }

    protected function getBirthdayEvents(Carbon $start, Carbon $end)
    {
        $events = collect();

        Customer::query()
            ->whereNotNull('date_of_birth')
            ->get(['id', 'name', 'date_of_birth'])
            ->each(function (Customer $customer) use ($start, $end, $events): void {
                $birthday = $this->birthdayInRange($customer->date_of_birth, $start, $end);

                if ($birthday) {
                    $events->push([
                        'id' => 'birthday-customer-'.$customer->id,
                        'title' => "Birthday: {$customer->name}",
                        'start' => $birthday,
                        'allDay' => true,
                        'type' => 'birthday',
                        'url' => route('customers.show', $customer),
                        'color' => '#d63384',
                    ]);
                }
            });

        User::query()
            ->whereNotNull('date_of_birth')
            ->get(['id', 'name', 'date_of_birth'])
            ->each(function (User $user) use ($start, $end, $events): void {
                $birthday = $this->birthdayInRange($user->date_of_birth, $start, $end);

                if ($birthday) {
                    $events->push([
                        'id' => 'birthday-user-'.$user->id,
                        'title' => "Birthday: {$user->name}",
                        'start' => $birthday,
                        'allDay' => true,
                        'type' => 'birthday',
                        'url' => route('users.show', $user),
                        'color' => '#6f42c1',
                    ]);
                }
            });

        return $events;
    }

    protected function birthdayInRange($dateOfBirth, Carbon $start, Carbon $end): ?string
    {
        if (! $dateOfBirth) {
            return null;
        }

        $dob = Carbon::parse($dateOfBirth);
        $year = $start->year;

        while ($year <= $end->year) {
            $birthday = Carbon::create($year, $dob->month, $dob->day)->startOfDay();

            if ($birthday->betweenIncluded($start->copy()->startOfDay(), $end->copy()->endOfDay())) {
                return $birthday->toDateString();
            }

            $year++;
        }

        return null;
    }
}
