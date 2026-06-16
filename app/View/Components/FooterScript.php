<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FooterScript extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $title;
    public $firmNames;
    public $courierCompanies;

    public function __construct($title,$firmNames="",$courierCompanies="")
    {
        $this->title = $title;
        $this->firmNames = $firmNames;
        $this->courierCompanies = $courierCompanies;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {   
        $title = $this->title;
        $firmNames = $this->firmNames;
        $courierCompanies = $this->courierCompanies;
        return view('components.footer-script',compact('title','firmNames','courierCompanies'));
    }
}
