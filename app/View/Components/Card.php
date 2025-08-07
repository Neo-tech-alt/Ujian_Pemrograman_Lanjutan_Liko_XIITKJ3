<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    /**
     * Create a new component instance.
     */
    public $heading;
    public function __construct($heading)
    {
        $this->heading = $heading;
    }
   

    public function render(): View|Closure|string
    {

        return view('components.card');
    }
}
