<?php


namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Create a new button component instance.
     */
    public function __construct(
        public string $type = 'button',
        public string $variant = 'primary',
        public string $class = ''
    ) {
        // Set default classes if none provided
        if (trim($this->class) === '') {
            $this->class = 'px-4 py-2 rounded hover:opacity-90';
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
