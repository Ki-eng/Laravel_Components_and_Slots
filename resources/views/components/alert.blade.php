{{-- Advance component adding way via $slot --}}

<div {{ $attributes->class(['alert-dismissible fade show' => $dismissible])
        ->merge(['class' => 'alert alert-' . $validType, 
        'role' => $attributes->prepends('alert') ]) }}>
        {{-- <h4 class="alert-heading">{{ $title }} </h4> --}}
        @isset($title)
        <h4 {{$title->attributes->class(['alert-heading'])}} > {{ $title }} </h4>
        <hr>  
        @endisset
        @if ($slot->isEmpty())
        <p>This is default content if the slot is empty.</p>
        @else
        {{ $slot }}    
        @endif
        @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        @endif
</div>




{{-- ******* --}}
{{-- Simple Component adding way --}}
{{-- ******* --}}
{{-- <div  {{ $attributes->class(['alert-dismissible fade show' => $dismissible])
->merge([ 'class' => 'alert alert-' . $validType, 
'role' => $attributes->prepends('alert')]) }} >
        {{ $message }} 
        @if ($dismissible)
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        @endif
</div> --}}
