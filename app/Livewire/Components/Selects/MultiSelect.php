<?php

declare(strict_types=1);

namespace App\Livewire\Components\Selects;

use App\Contracts\Selects\ISelectable;
use App\Contracts\Selects\SelectResponse;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Reactive;
use Livewire\Component;

abstract class MultiSelect extends Component
{
    /**
     * @var bool Indicates if the select is linked to a parent select.
     */
    public bool $linked = false;

    /**
     * @var string|null The parent select's value.
     */
    #[Reactive]
    public ?string $parent = null;

    /**
     * @var bool Indicates if the select is disabled.
     */
    public bool $disabled = false;

    /**
     * The name of the select component.
     *
     * @var array<int, array{id: string, label: string}>
     */
    #[Modelable]
    public array $value = [

    ];

    /**
     * @var string|null placeholder text for the select component.
     */
    public ?string $placeholder = null;

    /**
     * The options for the select component.
     */
    public int $perPage = 10;

    /**
     * Get the rows for the select component.
     * This method should be implemented by subclasses to provide the actual data.
     *
     * @return SelectResponse<ISelectable>
     */
    abstract public function rows(string $term = '', int $page = 1): SelectResponse;

    final public function render(): View
    {
        if ($this->disabled) {
            return view('livewire.component.selects.single-select-disabled');
        }

        return view('livewire.component.selects.single-select');
    }
}
