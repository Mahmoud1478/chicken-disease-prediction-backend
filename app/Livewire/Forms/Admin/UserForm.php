<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\DTOs\Users\UserDTO;
use App\Enums\AdminStatusEnum;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

final class UserForm extends Form
{
    public ?int $id = null;

    #[Validate]
    public string $name = '';

    #[Validate]
    public string $email = '';

    #[Validate]
    public ?string $phone = null;

    #[Validate]
    public ?string $password = null;

    #[Validate]
    public AdminStatusEnum|string $status = AdminStatusEnum::ACTIVE;

    #[Validate]
    public string $language = 'en';

    #[Validate]
    public string $timezone = 'UTC';

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($this->id ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(AdminStatusEnum::class)],
            'language' => ['required', 'string', 'max:255'],
            'timezone' => ['required', 'string', 'max:255'],
            'password' => [$this->id ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    public function toDto(): UserDTO
    {
        return new UserDTO(
            name: $this->name,
            email: $this->email,
            phone: $this->phone,
            status: $this->status instanceof AdminStatusEnum ? $this->status->value : $this->status,
            language: $this->language,
            timezone: $this->timezone,
            password: $this->password,
        );
    }
}
