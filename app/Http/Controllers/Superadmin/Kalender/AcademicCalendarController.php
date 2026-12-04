<?php

namespace App\Http\Controllers\Superadmin\Kalender;

use App\Http\Controllers\Controller;
use App\Http\Requests\Superadmin\Kalender\ImportAcademicEventRequest;
use App\Http\Requests\Superadmin\Kalender\StoreAcademicEventRequest;
use App\Models\Kalender\AcademicEvent;
use App\Services\Kalender\AcademicEventImporter;
use App\Services\Kalender\AcademicEventTemplateExporter;
use Carbon\WeekDay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $today = Carbon::today();
        $year = (int) $request->query('year', $today->year);
        $month = (int) $request->query('month', $today->month);

        if ($year < 2020 || $year > 2050) {
            $year = $today->year;
        }
        if ($month < 1 || $month > 12) {
            $month = $today->month;
        }

        $currentMonth = Carbon::create($year, $month, 1)->startOfDay();
        $gridStart = $currentMonth->copy()->startOfWeek(WeekDay::Monday);
        $gridEnd = $gridStart->copy()->addDays(41);

        $events = AcademicEvent::query()
            ->overlappingRange($gridStart, $gridEnd)
            ->orderBy('start_date')
            ->orderBy('end_date')
            ->orderBy('id')
            ->get();

        $days = [];
        for ($i = 0; $i < 42; $i++) {
            $date = $gridStart->copy()->addDays($i);
            $dateKey = $date->toDateString();

            $dayEvents = $events->filter(function (AcademicEvent $ev) use ($dateKey) {
                return $ev->start_date->toDateString() <= $dateKey
                    && $ev->end_date->toDateString() >= $dateKey;
            })->values();

            $days[] = [
                'date' => $dateKey,
                'day' => $date->day,
                'is_current_month' => $date->month === $currentMonth->month,
                'is_today' => $date->isSameDay($today),
                'is_weekend' => $date->isWeekend(),
                'has_holiday' => $dayEvents->contains('is_holiday', true),
                'events' => $dayEvents,
            ];
        }

        $upcomingEvents = AcademicEvent::query()
            ->whereDate('end_date', '>=', $today->toDateString())
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        $ayStart = $currentMonth->month >= 8 ? $currentMonth->year : $currentMonth->year - 1;
        $academicYearLabel = $ayStart . '/' . ($ayStart + 1);
        $semesterLabel = ($currentMonth->month >= 8 || $currentMonth->month === 1) ? 'Semester Ganjil' : 'Semester Genap';

        $eventsPayload = $events->map(fn($ev) => [
            'id' => $ev->id,
            'title' => $ev->title,
            'category' => $ev->category,
            'category_label' => $ev->category_label,
            'tone' => $ev->category_tone,
            'academic_year' => $ev->academic_year,
            'semester' => $ev->semester,
            'start_date' => $ev->start_date->toDateString(),
            'end_date' => $ev->end_date->toDateString(),
            'date_label' => $ev->start_date->isSameDay($ev->end_date)
                ? $ev->start_date->translatedFormat('d M Y')
                : $ev->start_date->translatedFormat('d M') . ' – ' . $ev->end_date->translatedFormat('d M Y'),
            'location' => $ev->location,
            'description' => $ev->description,
            'is_holiday' => $ev->is_holiday,
            'is_public' => $ev->is_public,
            'update_url' => route('superadmin.calendar.update', $ev->id),
            'delete_url' => route('superadmin.calendar.destroy', $ev->id),
        ])->values();

        return view('superadmin.calender.index', [
            'currentMonth' => $currentMonth,
            'prevMonth' => $currentMonth->copy()->subMonth(),
            'nextMonth' => $currentMonth->copy()->addMonth(),
            'today' => $today,
            'days' => $days,
            'events' => $events,
            'eventsPayload' => $eventsPayload,
            'upcomingEvents' => $upcomingEvents,
            'categories' => AcademicEvent::CATEGORIES,
            'academicYearLabel' => $academicYearLabel,
            'semesterLabel' => $semesterLabel,
        ]);
    }

    public function store(StoreAcademicEventRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = $request->user()->id;

        $event = AcademicEvent::query()->create($validated);

        return redirect()
            ->route('superadmin.calendar', [
                'year' => $event->start_date->year,
                'month' => $event->start_date->month,
            ])
            ->with('ok', 'Agenda akademik "' . $event->title . '" berhasil ditambahkan.');
    }

    public function update(StoreAcademicEventRequest $request, AcademicEvent $event): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($event, $validated) {
            $locked = AcademicEvent::query()
                ->whereKey($event->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->update($validated);
        });

        return redirect()
            ->route('superadmin.calendar', [
                'year' => Carbon::parse($validated['start_date'])->year,
                'month' => Carbon::parse($validated['start_date'])->month,
            ])
            ->with('ok', 'Agenda akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $event): RedirectResponse
    {
        $title = $event->title;
        $year = $event->start_date->year;
        $month = $event->start_date->month;

        $event->delete();

        return redirect()
            ->route('superadmin.calendar', ['year' => $year, 'month' => $month])
            ->with('ok', 'Agenda "' . $title . '" telah dihapus dari kalender.');
    }

    public function downloadTemplate(AcademicEventTemplateExporter $exporter): StreamedResponse
    {
        return $exporter->download();
    }

    public function import(ImportAcademicEventRequest $request, AcademicEventImporter $importer): RedirectResponse
    {
        try {
            $result = $importer->import(
                $request->file('file'),
                (int) $request->user()->id,
                $request->boolean('update_existing', true)
            );
        } catch (Throwable $e) {
            return redirect()
                ->route('superadmin.calendar')
                ->withErrors(['file' => $e->getMessage()]);
        }

        if ($result['inserted'] === 0 && $result['updated'] === 0) {
            return redirect()
                ->route('superadmin.calendar')
                ->withErrors($result['errors'] ?: ['file' => 'Tidak ada baris valid yang berhasil diimpor.']);
        }

        $targetDate = $result['first_date'] ? Carbon::parse($result['first_date']) : Carbon::today();
        $summary = sprintf(
            'Impor selesai: %d agenda ditambahkan, %d diperbarui, %d dilewati.',
            $result['inserted'],
            $result['updated'],
            $result['skipped']
        );

        $redirect = redirect()
            ->route('superadmin.calendar', [
                'year' => $targetDate->year,
                'month' => $targetDate->month,
            ])
            ->with('ok', $summary);

        if ($result['errors'] !== []) {
            $redirect->withErrors($result['errors']);
        }

        return $redirect;
    }
}
