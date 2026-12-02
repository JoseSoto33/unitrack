<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * @property-read Collection<int, Activity> $activities
 */
#[Layout('components.layouts.student')]
class StudentCalendar extends Component
{
    public string $currentMonth = '';

    public ?string $selectedDate = null;

    public ?int $selectedActivityId = null;

    public string $subject_id = '';

    public string $type = '';

    public string $status = '';

    public function mount(): void
    {
        $this->currentMonth = now()->format('Y-m');
        $this->selectedDate = now()->format('Y-m-d');
    }

    /**
     * @return Collection<int, Activity>
     */
    #[Computed]
    public function activities(): Collection
    {
        $start = Carbon::createFromFormat('Y-m', $this->currentMonth)->startOfMonth();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $query = Activity::query()
            ->where('user_id', Auth::id())
            ->whereBetween('due_at', [$start, $end])
            ->with('subject');

        if ($this->subject_id !== '') {
            $query->where('subject_id', (int) $this->subject_id);
        }

        if ($this->type !== '') {
            $query->where('type', $this->type);
        }

        match ($this->status) {
            'delivered' => $query->whereNotNull('delivered_at'),
            'pending' => $query->whereNull('delivered_at')->where('due_at', '>=', now()),
            'overdue' => $query->whereNull('delivered_at')->where('due_at', '<', now()),
            default => null,
        };

        return $query->orderBy('due_at')->get();
    }

    /**
     * @return list<list<array{date: string, day: int, inMonth: bool, activities: list<Activity>}>>
     */
    #[Computed]
    public function weeks(): array
    {
        $first = Carbon::createFromFormat('Y-m', $this->currentMonth)->startOfMonth();
        $cursor = $first->copy()->startOfWeek();
        $last = $first->copy()->endOfMonth()->endOfWeek();

        $byDate = $this->activities->groupBy(fn (Activity $activity): string => $activity->due_at->format('Y-m-d'));

        $weeks = [];

        while ($cursor <= $last) {
            $week = [];

            for ($i = 0; $i < 7; $i++) {
                $date = $cursor->format('Y-m-d');

                $week[] = [
                    'date' => $date,
                    'day' => $cursor->day,
                    'inMonth' => $cursor->format('Y-m') === $this->currentMonth,
                    'activities' => array_values($byDate->get($date)?->all() ?? []),
                ];

                $cursor->addDay();
            }

            $weeks[] = $week;
        }

        return $weeks;
    }

    /**
     * @return list<Activity>
     */
    #[Computed]
    public function dayActivities(): array
    {
        if ($this->selectedDate === null) {
            return [];
        }

        return array_values($this->activities
            ->filter(fn (Activity $activity): bool => $activity->due_at->format('Y-m-d') === $this->selectedDate)
            ->all());
    }

    #[Computed]
    public function selectedActivity(): ?Activity
    {
        if ($this->selectedActivityId === null) {
            return null;
        }

        return Activity::query()->where('user_id', Auth::id())->with('subject')->findOrFail($this->selectedActivityId);
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function ownSubjects(): array
    {
        return Subject::query()
            ->whereHas('period', fn (Builder $query): Builder => $query->where('user_id', Auth::id()))
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    #[Computed]
    public function monthLabel(): string
    {
        return Carbon::createFromFormat('Y-m', $this->currentMonth)->translatedFormat('F Y');
    }

    public function previousMonth(): void
    {
        $this->currentMonth = Carbon::createFromFormat('Y-m', $this->currentMonth)->startOfMonth()->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->currentMonth = Carbon::createFromFormat('Y-m', $this->currentMonth)->startOfMonth()->addMonth()->format('Y-m');
    }

    public function goToday(): void
    {
        $this->currentMonth = now()->format('Y-m');
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function selectDay(string $date): void
    {
        $this->selectedDate = $date;
    }

    public function selectActivity(int $activityId): void
    {
        Activity::query()->where('user_id', Auth::id())->findOrFail($activityId);

        $this->selectedActivityId = $activityId;
    }

    public function closeDetail(): void
    {
        $this->selectedActivityId = null;
    }

    public function render(): View
    {
        return view('livewire.student-calendar');
    }
}
