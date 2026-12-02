<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
#[Layout('layouts.app')]

class Registeruser extends Component
{
    public $btnexit = false;
    public function render()
    {
        return view('livewire.registeruser');
    }
    public function btnExit(){
        return redirect()->route('settings');
    }
    public function save(){

    }
}
