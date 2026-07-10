<?php

declare(strict_types=1);

namespace App\Livewire\Table;

use App\Traits\Livewire\InteractWithNotifications;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

abstract class TableComponent extends Component
{
    use InteractWithNotifications;
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    /**
     * @var array<int, int>
     */
    public array $perPageOptions = [10, 25, 50, 100];

    /**
     * @var array<string, string>
     */
    public array $filters = [];

    /**
     * @return LengthAwarePaginator<int, mixed>
     */
    #[Computed]
    abstract public function rows(): LengthAwarePaginator;

    final public function updatedSearch(): void
    {
        $this->resetPage();
    }

    final public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    final public function updatedFilters(): void
    {
        $this->resetPage();
    }

    final public function updatedFiltersOptions(): void
    {
        $this->resetPage();
    }
}
