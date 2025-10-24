<?php


namespace App\View\Components;


use Illuminate\View\Component;

class Card extends Component
{
    public $image;
    public $title;
    public $name;
    public $phone;
    public $email;

    public function __construct($image = null, $title, $name, $phone, $email)
    {
        $this->image = $image;
        $this->title = $title;
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
    }

    public function render()
    {
        return view('components.card');
    }
}
