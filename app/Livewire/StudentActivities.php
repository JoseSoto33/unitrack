<?php

namespace App\Livewire;

use App\Enums\ActivityModality;
use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Subject;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.student')]
class StudentActivities extends Component
{
    public ?int $editingActivityId = null;

    public string $subject_id = '';

    public string $title = '';

    public string $type = '';

    public string $modality = '';

    public string $assigned_on = '';

    public string $due_at = '';

    public string $delivered_at = '';

    public string $percentage = '';

    public string $grade = '';

    /**
     * @return Collection<int, Activity>
     */
    #[Computed]
    public function activities(): Collection
    {
        return Auth::user()->activities()->with('subject')->orderBy('due_at')->get();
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

    public function save(): void
    {
        $activity = $this->editingActivityId !== null
            ? Auth::user()->activities()->findOrFail($this->editingActivityId)
            : null;

        $subject = $this->ownSubjectsQuery()->find((int) $this->subject_id);

        $gradeRules = ['nullable', 'numeric', 'min:0'];

        if ($subject !== null) {
            $gradeRules[] = 'max:'.(float) $subject->max_grade;
        }

        $validated = $this->validate([
            'subject_id' => ['required', Rule::in($this->ownSubjectsQuery()->pluck('id')->all())],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(ActivityType::class)],
            'modality' => ['required', Rule::enum(ActivityModality::class)],
            'assigned_on' => ['required', 'date'],
            'due_at' => ['required', 'date', Rule::when($this->assigned_on !== '', ['after_or_equal:assigned_on'])],
            'delivered_at' => ['nullable', 'date'],
            'percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($this->subject_id === '') {
                        return;
                    }

                    $sum = (float) Activity::query()
                        ->where('subject_id', (int) $this->subject_id)
                        ->when($this->editingActivityId !== null, fn (Builder $query): Builder => $query->whereKeyNot($this->editingActivityId))
                        ->sum('percentage');

                    if ($sum + (float) $value > 100) {
                        $fail('La suma de porcentajes de la materia no puede superar 100.');
                    }
                },
            ],
            'grade' => $gradeRules,
        ]);

        $validated['delivered_at'] = $validated['delivered_at'] !== '' ? $validated['delivered_at'] : null;
        $validated['grade'] = $validated['grade'] !== '' ? $validated['grade'] : null;

        if ($activity !== null) {
            $activity->update($validated);
            $message = 'Actividad actualizada.';
        } else {
            Auth::user()->activities()->create($validated);
            $message = 'Actividad registrada.';
        }

        $this->resetForm();

        session()->flash('status', $message);
    }

    public function edit(int $activityId): void
    {
        $activity = Auth::user()->activities()->findOrFail($activityId);

        $this->editingActivityId = $activityId;
        $this->subject_id = (string) $activity->subject_id;
        $this->title = $activity->title;
        $this->type = $activity->type->value;
        $this->modality = $activity->modality->value;
        $this->assigned_on = $activity->assigned_on->format('Y-m-d');
        $this->due_at = $activity->due_at->format('Y-m-d\TH:i');
        $this->delivered_at = $activity->delivered_at?->format('Y-m-d\TH:i') ?? '';
        $this->percentage = (string) $activity->percentage;
        $this->grade = (string) ($activity->grade ?? '');
    }

    public function delete(int $activityId): void
    {
        Auth::user()->activities()->findOrFail($activityId)->delete();

        if ($this->editingActivityId === $activityId) {
            $this->resetForm();
        }

        session()->flash('status', 'Actividad eliminada.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.student-activities');
    }

    /**
     * @return Builder<Subject>
     */
    private function ownSubjectsQuery(): Builder
    {
        return Subject::query()->whereHas('period', fn (Builder $query): Builder => $query->where('user_id', Auth::id()));
    }

    private function resetForm(): void
    {
        $this->reset('editingActivityId', 'subject_id', 'title', 'type', 'modality', 'assigned_on', 'due_at', 'delivered_at', 'percentage', 'grade');
    }
}
