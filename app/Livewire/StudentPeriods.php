<?php

namespace App\Livewire;

use App\Enums\PeriodType;
use App\Models\Career;
use App\Models\Period;
use App\Models\University;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.student')]
class StudentPeriods extends Component
{
    public ?int $editingPeriodId = null;

    public string $career_id = '';

    public string $type = '';

    public string $number = '';

    public string $starts_on = '';

    public string $ends_on = '';

    public bool $is_current = false;

    /**
     * @return Collection<int, Period>
     */
    #[Computed]
    public function periods(): Collection
    {
        return Auth::user()->periods()->with('career')->orderByDesc('starts_on')->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function careerUniversities(): array
    {
        return Auth::user()->careers()->with('universities')->get()
            ->mapWithKeys(function (Career $career): array {
                $university = $career->universities->firstWhere('id', $career->pivot?->getAttribute('university_id'));

                return [$career->id => $university instanceof University ? $university->name : ''];
            })
            ->all();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function enrolledCareers(): array
    {
        $careers = Auth::user()->careers()->with('universities')->orderBy('title')->get();

        if ($this->editingPeriodId !== null) {
            $period = Auth::user()->periods()->with('career.universities')->findOrFail($this->editingPeriodId);

            if (! $careers->contains('id', $period->career_id)) {
                $careers->push($period->career);
            }
        }

        return $careers
            ->mapWithKeys(function (Career $career): array {
                $university = $career->universities->firstWhere('id', $career->pivot?->getAttribute('university_id'));

                return [$career->id => $university !== null ? $university->name.' — '.$career->title : $career->title];
            })
            ->all();
    }

    public function save(): void
    {
        $period = $this->editingPeriodId !== null
            ? Auth::user()->periods()->findOrFail($this->editingPeriodId)
            : null;

        $allowedCareers = Auth::user()->careers()->pluck('careers.id')->all();

        if ($period !== null) {
            $allowedCareers[] = $period->career_id;
        }

        $validated = $this->validate([
            'career_id' => ['required', Rule::in($allowedCareers)],
            'type' => ['required', Rule::enum(PeriodType::class)],
            'number' => ['required', 'integer', 'min:1'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'is_current' => ['boolean'],
        ]);

        if ($period !== null) {
            $period->update($validated);
            $message = 'Período actualizado.';
        } else {
            Auth::user()->periods()->create($validated);
            $message = 'Período registrado.';
        }

        $this->resetForm();

        session()->flash('status', $message);
    }

    public function edit(int $periodId): void
    {
        $period = Auth::user()->periods()->findOrFail($periodId);

        $this->editingPeriodId = $periodId;
        $this->career_id = (string) $period->career_id;
        $this->type = $period->type->value;
        $this->number = (string) $period->number;
        $this->starts_on = $period->starts_on->format('Y-m-d');
        $this->ends_on = $period->ends_on->format('Y-m-d');
        $this->is_current = $period->is_current;
    }

    public function delete(int $periodId): void
    {
        Auth::user()->periods()->findOrFail($periodId)->delete();

        if ($this->editingPeriodId === $periodId) {
            $this->resetForm();
        }

        session()->flash('status', 'Período eliminado.');
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function render(): View
    {
        return view('livewire.student-periods');
    }

    private function resetForm(): void
    {
        $this->reset('editingPeriodId', 'career_id', 'type', 'number', 'starts_on', 'ends_on', 'is_current');
    }
}
