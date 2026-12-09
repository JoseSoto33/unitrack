<?php

namespace App\Livewire;

use App\Enums\SubjectModality;
use App\Enums\SubjectStatus;
use App\Models\Period;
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
class StudentSubjects extends Component
{
    public ?int $editingSubjectId = null;

    public string $period_id = '';

    public string $name = '';

    public string $professor = '';

    public string $credits = '';

    public string $modality = '';

    public string $max_grade = '';

    public string $min_passing_grade = '';

    public string $final_grade = '';

    public string $status = 'pending';

    /**
     * @return Collection<int, Subject>
     */
    #[Computed]
    public function subjects(): Collection
    {
        return $this->ownSubjects()->with('period.career')->orderBy('name')->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function ownPeriods(): array
    {
        return Auth::user()->periods()
            ->with('career')
            ->orderByDesc('starts_on')
            ->get()
            ->mapWithKeys(fn (Period $period): array => [
                $period->id => $period->career->title.' — '.$period->type->getLabel().' '.$period->number,
            ])
            ->all();
    }

    public function save(): void
    {
        $subject = $this->editingSubjectId !== null
            ? $this->ownSubjects()->findOrFail($this->editingSubjectId)
            : null;

        $validated = $this->validate([
            'period_id' => ['required', Rule::exists('periods', 'id')->where('user_id', Auth::id())],
            'name' => ['required', 'string', 'max:255'],
            'professor' => ['nullable', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:0', 'max:127'],
            'modality' => ['required', Rule::enum(SubjectModality::class)],
            'max_grade' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999.99',
                function (string $attribute, mixed $value, Closure $fail) use ($subject): void {
                    if ($subject === null) {
                        return;
                    }

                    $highest = (float) $subject->activities()->max('grade');

                    if ($highest > (float) $value) {
                        $fail('La escala máxima no puede ser menor que las notas ya registradas en las actividades ('.$highest.').');
                    }
                },
            ],
            'min_passing_grade' => ['required', 'numeric', 'min:0', 'max:999.99', 'lte:max_grade'],
            'final_grade' => ['nullable', 'numeric', 'min:0', 'max:999.99', 'lte:max_grade'],
            'status' => ['required', Rule::enum(SubjectStatus::class)],
        ]);

        $validated['professor'] = $validated['professor'] !== '' ? $validated['professor'] : null;
        $validated['final_grade'] = $validated['final_grade'] !== '' ? $validated['final_grade'] : null;

        if ($subject !== null) {
            $subject->update($validated);
            $message = 'Materia actualizada.';
        } else {
            Subject::create($validated);
            $message = 'Materia registrada.';
        }

        $this->resetForm();

        session()->flash('status', $message);
    }

    public function edit(int $subjectId): void
    {
        $subject = $this->ownSubjects()->findOrFail($subjectId);

        $this->editingSubjectId = $subjectId;
        $this->period_id = (string) $subject->period_id;
        $this->name = $subject->name;
        $this->professor = $subject->professor ?? '';
        $this->credits = (string) $subject->credits;
        $this->modality = $subject->modality->value;
        $this->max_grade = (string) $subject->max_grade;
        $this->min_passing_grade = (string) $subject->min_passing_grade;
        $this->final_grade = (string) ($subject->final_grade ?? '');
        $this->status = $subject->status->value;
    }

    public function delete(int $subjectId): void
    {
        $this->ownSubjects()->findOrFail($subjectId)->delete();

        if ($this->editingSubjectId === $subjectId) {
            $this->resetForm();
        }

        session()->flash('status', 'Materia eliminada.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.student-subjects');
    }

    /**
     * @return Builder<Subject>
     */
    private function ownSubjects(): Builder
    {
        return Subject::query()->whereHas('period', fn (Builder $query): Builder => $query->where('user_id', Auth::id()));
    }

    private function resetForm(): void
    {
        $this->reset('editingSubjectId', 'period_id', 'name', 'professor', 'credits', 'modality', 'max_grade', 'min_passing_grade', 'final_grade', 'status');
    }
}
