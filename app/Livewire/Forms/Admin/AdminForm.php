<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\DTOs\Admins\AdminDto;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class AdminForm extends Form
{
    public ?int $id = null;

    public ?string $name = null;

    public ?string $email = null;

    public ?string $phone = null;

    public ?string $password = null;

    public ?TemporaryUploadedFile $image = null;

    public ?string $status = null;

    /** @var array<int, string> */
    public array $roles = [];

    public function toDto(): AdminDto
    {
        $image = $this->image instanceof TemporaryUploadedFile
            ? $this->image->store('admins', 'public')
            : null;

        return new AdminDto(
            name: (string) $this->name,
            email: (string) $this->email,
            phone: (string) $this->phone,
            status: (string) $this->status,
            password: $this->password ?: null,
            image: $image !== false ? $image : null,
            roles: $this->roles,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($this->id)],
            'phone' => 'required|string|max:255',
            'status' => 'required',
            'roles' => 'required|array|min:1',
            'image' => 'nullable|image|max:2048',
            'password' => Rule::when((bool) $this->id, 'nullable|string|min:6', 'required|string|min:6'),
        ];
    }
}
