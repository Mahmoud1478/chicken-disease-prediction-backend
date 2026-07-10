<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::app')]
class extends Component {

    public function render()
    {
        return $this->view()
            ->layout('layouts::app');
    }
};
?>

<div>
    {{-- When there is no desire, all things are at peace. - Laozi --}}
</div>
