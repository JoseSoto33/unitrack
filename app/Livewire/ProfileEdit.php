<?php

namespace App\Livewire;

use App\Enums\Sex;
use App\Models\University;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('components.layouts.student')]
class ProfileEdit extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $last_name = '';

    public string $national_id = '';

    public string $bio = '';

    public string $sex = '';

    public string $university_id = '';

    public ?TemporaryUploadedFile $avatar = null;

    public function mount(): void
    {
        $user = Auth::user();

        $this->name = $user->name;
        $this->last_name = (string) $user->last_name;
        $this->national_id = (string) $user->national_id;
        $this->bio = (string) $user->bio;
        $this->sex = $user->sex === null ? '' : $user->sex->value;
        $this->university_id = (string) ($user->university_id ?? '');
    }

    public function save(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:50', Rule::unique('users', 'national_id')->ignore($user->id)],
            'bio' => ['nullable', 'string', 'max:500'],
            'sex' => ['nullable', Rule::enum(Sex::class)],
            'university_id' => ['nullable', Rule::exists('universities', 'id')],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'last_name' => $validated['last_name'] ?? null,
            'national_id' => $validated['national_id'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'sex' => ($validated['sex'] ?? '') !== '' ? $validated['sex'] : null,
            'university_id' => ($validated['university_id'] ?? '') !== '' ? (int) $validated['university_id'] : null,
        ];

        if ($this->avatar !== null) {
            $data['avatar'] = $this->avatar->store('avatars', 'public');
        }

        $user->update($data);

        $this->reset('avatar');

        session()->flash('status', 'Perfil actualizado.');
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function universities(): array
    {
        return University::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    public function render(): View
    {
        return view('livewire.profile-edit');
    }
}
