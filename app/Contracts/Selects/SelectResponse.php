<?php

declare(strict_types=1);

namespace App\Contracts\Selects;

use Closure;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\Response;

/**
 * @template-covariant T of ISelectable
 *
 * @implements Arrayable<string, mixed>
 */
class SelectResponse implements Arrayable, Responsable
{
    private ?Closure $renderRow = null;

    /**
     * @param  LengthAwarePaginator<int, T>  $paginator
     */
    public function __construct(private readonly LengthAwarePaginator $paginator) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'data' => collect($this->paginator->items())->map(function (ISelectable $selectable): array {
                $html = $this->renderRow instanceof Closure ? ($this->renderRow)($selectable) : '';

                return [
                    ...$selectable->toSelect(),
                    'html' => $html,
                ];
            })->all(),
            'has_more' => $this->paginator->hasMorePages(),
        ];
    }

    /**
     * @return self<T>
     */
    public function setRenderFn(Closure $renderRow): self
    {
        $this->renderRow = $renderRow;

        return $this;
    }

    /**
     * @param  mixed  $request
     * @return array<string, mixed>|Response
     */
    public function toResponse($request): array|Response
    {
        return $this->toArray();
    }
}
