<?php

declare(strict_types=1);

namespace App\Livewire\Components\Selects;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Reactive;
use Livewire\Component;

abstract class SingleSelect extends Component
{
    public bool $linked = false;

    #[Reactive]
    public ?string $parent = null;

    public bool $disabled = false;

    /**
     * The name of the select component.
     *
     * @var array<string,string>
     */
    #[Modelable]
    public array $value = [];

    /**
     * @var array{id?: string, label?: string}
     */
    public array $default = [];

    /**
     * The options for the select component.
     */
    public int $perPage = 10;

    /**
     * Get the rows for the select component.
     * This method should be implemented by subclasses to provide the actual data.
     *
     * @return array<string,mixed>
     */
    abstract public function rows(string $term = '', int $page = 1);

    final public function render(): View
    {
        if ($this->disabled) {
            return view('livewire.component.selects.single-select-disabled');
        }

        return view('livewire.component.selects.single-select', []);
    }

    final public function mount(): void
    {
        if ($this->default === []) {
            $this->default = [
                'id' => '',
                'label' => trans('dashboard.choose'),
            ];
        }

        if ($this->value === []) {
            $this->value = $this->default;
        }
    }
}
