<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SectionWithImage extends Component
{
    public $backgroundImage;
    public $title;
    public $titleClasess;
    public $class;

    public function __construct($backgroundImage, $title, $titleClasess, $class)
    {
        $this->backgroundImage = $backgroundImage;
        $this->title = $title;
        $this->titleClasess = $titleClasess;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.section-with-image');
    }
}
