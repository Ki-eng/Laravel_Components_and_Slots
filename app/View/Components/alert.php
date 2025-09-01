<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\Support\HtmlString;
use Illuminate\Contracts\View\View;

class alert extends Component
{
    /**
     * Advance component adding way via $slot
     */

     public $type;
     public $dismissible;
     protected $checkType = [
         "success",
         "danger",
         "info"
     ];
     /**
      * Create a new component instance.
      */
     public function __construct( string $type = "info", $dismissible = false)
     {
         $this->type = $type;
         $this->dismissible=$dismissible;
     }
 
     public function validType(){
         return in_array($this->type, $this->checkType) ? $this->type : "info";
     }

     public function link($text, $target = '#'){
        return new HtmlString('<a href="'.$target.'"class="alert-link">'.$text.'</a>');
     }
    
    /**
     * Simple Component adding way
     */
    
    // public $type;
    // public $message;
    // public $dismissible;
    // protected $checkType = [
    //     "success",
    //     "danger",
    //     "info"
    // ];
    // /**
    //  * Create a new component instance.
    //  */
    // public function __construct( string $type = "info", 
    // string $message ="No Message", $dismissible = false)
    // {
    //     $this->type = $type;
    //     $this->message = $message;
    //     $this->dismissible=$dismissible;
    // }

    // public function validType(){
    //     return in_array($this->type, $this->checkType) ? $this->type : "info";
    // }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
{
    return view('components.alert');

    // ***** inline component*****
    
//     return <<<'blade'
// <div {{ $attributes->class(['alert-dismissible fade show' => $dismissible])
//     ->merge(['class' => 'alert alert-' . $validType(), 'role' => 'alert']) }}>

//     @isset($title)
//         <h4 class="alert-heading">{{ $title }}</h4>
//         <hr>
//     @endisset

//     @if (trim($slot) == '')
//         <p>This is default content if the slot is empty.</p>
//     @else
//         {{ $slot }}
//     @endif

//     @if ($dismissible)
//         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//     @endif

// </div>
// blade;
}
}
