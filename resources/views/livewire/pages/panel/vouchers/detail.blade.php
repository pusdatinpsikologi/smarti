<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $voucherId;
}; ?>

<div>//</div>
