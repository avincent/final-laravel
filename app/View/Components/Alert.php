<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;


class Alert extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public string $style='', public string $text='')
    {
        $this->text = $text;
        //$this->style = $style;
          // if no style passed, use a sensible default
        // if no style passed, use a sensible default
        $this->style = trim($style) === ''
            ? 'text-blue-600 bg-blue-50 px-3 py-1 rounded'
            : $style;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
