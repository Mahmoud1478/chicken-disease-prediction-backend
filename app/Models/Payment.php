<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Payment\PaymentDriverEnum;
use App\Enums\Payment\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Override;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property string $id
 * @property string|null $transaction_id
 * @property string|null $amount
 * @property string|null $currency
 * @property PaymentDriverEnum|null $driver
 * @property PaymentStatusEnum $status
 * @property array<array-key, mixed>|null $request
 * @property array<array-key, mixed>|null $response
 * @property string $product_type
 * @property string $product_id
 * @property array<array-key, mixed>|null $extra
 * @property string|null $note
 * @property Carbon|null $reviewed_at
 * @property int|null $reviewed_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Model|null $product
 */
#[Fillable([
    'user_id', 'transaction_id', 'amount', 'currency', 'driver',
    'status', 'request', 'response', 'product_id',
    'product_type', 'extra', 'note', 'reviewed_at', 'reviewed_by',
])]
class Payment extends Model implements HasMedia
{
    /** @use HasFactory<Factory<Payment>> */
    use HasFactory;

    use HasUuids;
    use InteractsWithMedia;

    /**
     * Proof image attached to a manual subscription request (bank transfer receipt, etc.).
     */
    public const string TRANSACTION_PROOF_COLLECTION = 'transaction_proof';

    protected $keyType = 'string';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::TRANSACTION_PROOF_COLLECTION)->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->nonQueued()
            ->fit(Fit::Contain, 400, 400);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function product(): MorphTo
    {
        return $this->morphTo();
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'transaction_id' => 'string',
            'amount' => 'float',
            'currency' => 'string',
            'request' => 'array',
            'response' => 'array',
            'extra' => 'array',
            'reviewed_at' => 'datetime',
            'driver' => PaymentDriverEnum::class,
            'status' => PaymentStatusEnum::class,
        ];
    }
}
