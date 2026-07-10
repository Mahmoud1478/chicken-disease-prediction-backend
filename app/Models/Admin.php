<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Broadcasting\IBroadcastable;
use App\Contracts\Selects\ISelectable;
use App\Enums\AdminStatusEnum;
use App\Traits\Broadcasting\HasBroadcastChannel;
use Carbon\Carbon;
use Database\Factories\AdminFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $image
 * @property string $image_url //computed
 * @property string $phone
 * @property string $email
 * @property string $password
 * @property AdminStatusEnum $status
 * @property string $guard_name
 * @property string $remember_token
 * @property ?Carbon $email_verified_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property bool $online
 */
#[Fillable([
    'name',
    'image',
    'phone',
    'email',
    'password',
    'status',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class Admin extends Authenticatable implements IBroadcastable, ISelectable
{
    use HasBroadcastChannel;

    /** @use HasFactory<AdminFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;

    public string $guard_name = 'admin';

    protected $attributes = [
        'status' => AdminStatusEnum::ACTIVE,
    ];

    public function deleteImage(): static
    {
        if (! $this->image || ! Storage::exists($this->image)) {
            return $this;
        }

        Storage::delete($this->image);

        return $this;
    }

    /**
     * @return array{id: int, label: string, phone: ?string, image: string}
     */
    public function toSelect(): array
    {
        return [
            'id' => $this->id,
            'label' => $this->name,
            'phone' => $this->phone,
            'image' => $this->image_url,
        ];
    }

    public function getImageUrl(): string
    {
        return $this->image_url;
    }

    public function getType(): string
    {
        return 'admin';
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getOnline(): bool
    {
        return $this->online;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'email' => 'string',
            'phone' => 'string',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => AdminStatusEnum::class,
        ];
    }

    /**
     * @return Attribute<string, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return asset('assets/media/avatars/300-2.png');
            }

            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }

            if (! Storage::exists($this->image)) {
                return asset('assets/media/avatars/300-2.png');
            }

            return Storage::url($this->image);
        });
    }
}
