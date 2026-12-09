<?php

namespace App\Livewire;

use App\Enums\CareerStatus;
use App\Models\Career;
use App\Models\University;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.student')]
class StudentCareers extends Component
{
    public string $university_id = '';

    public string $career_id = '';

    public string $started_at = '';

    public ?int $editingCareerId = null;

    public string $status = '';

    public string $edit_started_at = '';

    public string $edit_finished_at = '';

    /**
     * @return Collection<int, Career>
     */
    #[Computed]
    public function enrollments(): Collection
    {
        return Auth::user()->careers()->with('universities')->orderBy('careers.title')->get();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function offerUniversities(): array
    {
        return University::query()->whereHas('careers')->orderBy('name')->pluck('name', 'id')->all();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function availableCareers(): array
    {
        if ($this->university_id === '') {
            return [];
        }

        $enrolled = Auth::user()->careers()
            ->wherePivot('university_id', (int) $this->university_id)
            ->pluck('careers.id');

        return Career::query()
            ->whereHas('universities', fn ($query) => $query->where('universities.id', (int) $this->university_id))
            ->whereNotIn('id', $enrolled)
            ->orderBy('title')
            ->pluck('title', 'id')
            ->all();
    }

    public function updatedUniversityId(): void
    {
        $this->reset('career_id');
    }

    public function enroll(): void
    {
        $validated = $this->validate([
            'university_id' => ['required', Rule::exists('universities', 'id')],
            'career_id' => [
                'required',
                Rule::exists('careers', 'id'),
                function (string $attribute, mixed $value, Closure $fail): void {
                    $exists = DB::table('career_university')
                        ->where('career_id', (int) $value)
                        ->where('university_id', (int) $this->university_id)
                        ->exists();

                    if (! $exists) {
                        $fail('La carrera seleccionada no se imparte en la universidad elegida.');
                    }
                },
                Rule::unique('career_user', 'career_id')
                    ->where('user_id', Auth::id())
                    ->where('university_id', (int) $this->university_id),
            ],
            'started_at' => ['nullable', 'date'],
        ]);

        Auth::user()->careers()->attach($validated['career_id'], [
            'status' => CareerStatus::InProgress->value,
            'started_at' => $validated['started_at'] ?: null,
            'university_id' => (int) $validated['university_id'],
        ]);

        $this->reset('university_id', 'career_id', 'started_at');

        session()->flash('status', 'Inscripción registrada.');
    }

    public function edit(int $careerId): void
    {
        $career = Auth::user()->careers()->findOrFail($careerId);

        $this->editingCareerId = $careerId;
        $this->status = (string) $career->pivot->getAttribute('status');
        $this->edit_started_at = (string) ($career->pivot->getAttribute('started_at') ?? '');
        $this->edit_finished_at = (string) ($career->pivot->getAttribute('finished_at') ?? '');
    }

    public function update(): void
    {
        $validated = $this->validate([
            'status' => ['required', Rule::enum(CareerStatus::class)],
            'edit_started_at' => ['nullable', 'date'],
            'edit_finished_at' => ['nullable', 'date', Rule::when($this->edit_started_at !== '', ['after_or_equal:edit_started_at'])],
        ]);

        Auth::user()->careers()->updateExistingPivot($this->editingCareerId, [
            'status' => $validated['status'],
            'started_at' => $validated['edit_started_at'] ?: null,
            'finished_at' => $validated['edit_finished_at'] ?: null,
        ]);

        $this->reset('editingCareerId', 'status', 'edit_started_at', 'edit_finished_at');

        session()->flash('status', 'Inscripción actualizada.');
    }

    public function withdraw(int $careerId): void
    {
        Auth::user()->careers()->detach($careerId);

        if ($this->editingCareerId === $careerId) {
            $this->reset('editingCareerId', 'status', 'edit_started_at', 'edit_finished_at');
        }

        session()->flash('status', 'Inscripción eliminada.');
    }

    public function cancelEdit(): void
    {
        $this->reset('editingCareerId', 'status', 'edit_started_at', 'edit_finished_at');
    }

    public function render(): View
    {
        return view('livewire.student-careers');
    }
}
