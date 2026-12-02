<?php

namespace App\Livewire;

use App\Enums\DayOfWeek;
use App\Enums\SubjectModality;
use App\Models\ClassDay;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\TimeRange;
use App\Support\TimeSlots;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.student')]
class StudentSchedules extends Component
{
    public string $tab = 'grid';

    public ?int $editingScheduleId = null;

    public string $subject_id = '';

    /**
     * @var list<array{day_of_week: string, modality: string, timeRanges: list<array{starts_at: string, ends_at: string}>}>
     */
    public array $classDays = [];

    public function mount(): void
    {
        $this->classDays = [$this->emptyDay()];
    }

    /**
     * @return Collection<int, Schedule>
     */
    #[Computed]
    public function schedules(): Collection
    {
        return Auth::user()->schedules()->with(['subject.period.career', 'classDays.timeRanges'])->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function ownSubjects(): array
    {
        return $this->ownSubjectsQuery()
            ->with('period.career')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Subject $subject): array => [
                $subject->id => $subject->name.' — '.$subject->period->career->title,
            ])
            ->all();
    }

    public function addClassDay(): void
    {
        $this->classDays[] = $this->emptyDay();
    }

    public function removeClassDay(int $index): void
    {
        $days = $this->classDays;
        unset($days[$index]);
        $days = array_values($days);

        if ($days === []) {
            $days[] = $this->emptyDay();
        }

        $this->classDays = $days;
    }

    public function addTimeRange(int $dayIndex): void
    {
        $this->classDays[$dayIndex]['timeRanges'][] = $this->emptyRange();
    }

    public function removeTimeRange(int $dayIndex, int $rangeIndex): void
    {
        $ranges = $this->classDays[$dayIndex]['timeRanges'];
        unset($ranges[$rangeIndex]);
        $ranges = array_values($ranges);

        if ($ranges === []) {
            $ranges[] = $this->emptyRange();
        }

        $this->classDays[$dayIndex]['timeRanges'] = $ranges;
    }

    public function save(): void
    {
        $schedule = $this->editingScheduleId !== null
            ? Auth::user()->schedules()->findOrFail($this->editingScheduleId)
            : null;

        $rules = [
            'subject_id' => ['required', Rule::in($this->ownSubjectsQuery()->pluck('id')->all())],
            'classDays' => ['required', 'array', 'min:1', $this->distinctDaysRule()],
        ];

        foreach ($this->classDays as $dayIndex => $day) {
            $rules["classDays.$dayIndex.day_of_week"] = ['required', Rule::enum(DayOfWeek::class)];
            $rules["classDays.$dayIndex.modality"] = ['required', Rule::in([SubjectModality::InPerson->value, SubjectModality::Online->value])];
            $rules["classDays.$dayIndex.timeRanges"] = ['required', 'array', 'min:1', $this->rangesRule($dayIndex)];

            foreach ($day['timeRanges'] as $rangeIndex => $range) {
                $rules["classDays.$dayIndex.timeRanges.$rangeIndex.starts_at"] = ['required', Rule::in(TimeSlots::values())];
                $rules["classDays.$dayIndex.timeRanges.$rangeIndex.ends_at"] = ['required', Rule::in(TimeSlots::values())];
            }
        }

        $validated = $this->validate($rules);

        $message = $schedule !== null ? 'Horario actualizado.' : 'Horario registrado.';

        DB::transaction(function () use ($validated, $schedule): void {
            $schedule ??= Auth::user()->schedules()->create(['subject_id' => $validated['subject_id']]);
            $schedule->update(['subject_id' => $validated['subject_id']]);
            $schedule->classDays()->delete();

            foreach ($validated['classDays'] as $dayData) {
                $classDay = $schedule->classDays()->create([
                    'day_of_week' => $dayData['day_of_week'],
                    'modality' => $dayData['modality'],
                ]);

                foreach ($dayData['timeRanges'] as $range) {
                    $classDay->timeRanges()->create($range);
                }
            }
        });

        $this->resetForm();

        session()->flash('status', $message);
    }

    public function edit(int $scheduleId): void
    {
        $schedule = Auth::user()->schedules()->with('classDays.timeRanges')->findOrFail($scheduleId);

        $this->editingScheduleId = $scheduleId;
        $this->subject_id = (string) $schedule->subject_id;
        $this->classDays = array_values($schedule->classDays
            ->map(fn (ClassDay $day): array => [
                'day_of_week' => (string) $day->day_of_week->value,
                'modality' => $day->modality instanceof SubjectModality ? $day->modality->value : '',
                'timeRanges' => array_values($day->timeRanges
                    ->map(fn (TimeRange $range): array => [
                        'starts_at' => Carbon::parse($range->starts_at)->format('H:i'),
                        'ends_at' => Carbon::parse($range->ends_at)->format('H:i'),
                    ])
                    ->all()),
            ])
            ->all());
        $this->tab = 'list';
    }

    public function delete(int $scheduleId): void
    {
        Auth::user()->schedules()->findOrFail($scheduleId)->delete();

        if ($this->editingScheduleId === $scheduleId) {
            $this->resetForm();
        }

        session()->flash('status', 'Horario eliminado.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.student-schedules');
    }

    /**
     * @return Builder<Subject>
     */
    private function ownSubjectsQuery(): Builder
    {
        return Subject::query()->whereHas('period', fn (Builder $query): Builder => $query->where('user_id', Auth::id()));
    }

    /**
     * @return array{day_of_week: string, modality: string, timeRanges: list<array{starts_at: string, ends_at: string}>}
     */
    private function emptyDay(): array
    {
        return [
            'day_of_week' => '',
            'modality' => '',
            'timeRanges' => [$this->emptyRange()],
        ];
    }

    /**
     * @return array{starts_at: string, ends_at: string}
     */
    private function emptyRange(): array
    {
        return ['starts_at' => '', 'ends_at' => ''];
    }

    private function distinctDaysRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $days = array_column(array_filter(is_array($value) ? $value : [], 'is_array'), 'day_of_week');

            if (count($days) !== count(array_unique($days))) {
                $fail('No puedes repetir el mismo día de la semana.');
            }
        };
    }

    private function rangesRule(int $dayIndex): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($dayIndex): void {
            $ranges = array_values(array_filter(
                is_array($value) ? $value : [],
                fn (mixed $range): bool => is_array($range) && filled($range['starts_at'] ?? null) && filled($range['ends_at'] ?? null),
            ));

            if ($ranges === []) {
                return;
            }

            $parsed = [];

            foreach ($ranges as $range) {
                $start = Carbon::parse($range['starts_at'])->format('H:i:s');
                $end = Carbon::parse($range['ends_at'])->format('H:i:s');

                if ($end <= $start) {
                    $fail('Cada rango debe terminar después de empezar.');

                    return;
                }

                if (strtotime($end) - strtotime($start) < 1800) {
                    $fail('Cada rango debe durar al menos 30 minutos.');

                    return;
                }

                $parsed[] = [$start, $end];
            }

            foreach ($parsed as $i => [$start, $end]) {
                foreach ($parsed as $j => [$otherStart, $otherEnd]) {
                    if ($i !== $j && $start < $otherEnd && $end > $otherStart) {
                        $fail('Los rangos de un mismo día no pueden repetirse ni solaparse.');

                        return;
                    }
                }
            }

            $day = $this->classDays[$dayIndex]['day_of_week'];

            if ($day === '' || $this->subject_id === '') {
                return;
            }

            $periodId = Subject::query()->find((int) $this->subject_id)?->period_id;

            $existing = TimeRange::query()
                ->whereHas('classDay', fn (Builder $query): Builder => $query
                    ->where('day_of_week', (int) $day)
                    ->whereHas('schedule', fn (Builder $query): Builder => $query
                        ->where('user_id', Auth::id())
                        ->when($this->editingScheduleId !== null, fn (Builder $query): Builder => $query->whereKeyNot($this->editingScheduleId))
                        ->whereHas('subject', fn (Builder $query): Builder => $query->where('period_id', $periodId))))
                ->get();

            foreach ($parsed as [$start, $end]) {
                foreach ($existing as $other) {
                    if ($start < $other->ends_at && $end > $other->starts_at) {
                        $fail('Este rango se solapa con el horario de otra materia del mismo día y período.');

                        return;
                    }
                }
            }
        };
    }

    private function resetForm(): void
    {
        $this->reset('editingScheduleId', 'subject_id');
        $this->classDays = [$this->emptyDay()];
    }
}
