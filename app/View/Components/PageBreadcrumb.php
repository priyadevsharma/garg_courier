<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PageBreadcrumb extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $title;
    public $viewRoute;
    public $buttonTitle;

    public function __construct($title="",$viewRoute="",$buttonTitle="")
    {
        $this->title = $title;
        $this->viewRoute = $viewRoute;
        $this->buttonTitle = $buttonTitle;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {   
        $title = $this->title;
        $viewRoute = $this->viewRoute;
        $buttonTitle = $this->buttonTitle;
        return view('components.page-breadcrumb',compact('title','viewRoute','buttonTitle'));
    }
}
