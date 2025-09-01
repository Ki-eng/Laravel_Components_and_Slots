
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Component</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body> 

    {{-- Advance component adding way via $slot --}}

    <x-alert type="danger" >
        {{-- <h4 class="alert-heading">Well Done!</h4> --}}
        {{-- set heading dynamically --}}
        <x-slot:title class="font-bold">
            Heading goes here {{ $component->link("just texting","https://www.yahoobaba.net") }}
        </x-slot>
        <p class="alert-heading">
            This is for testing purpose
        </p>   
        {{-- <a href="#" class="alert-link">an example link</a> --}}
        {{-- {{ $component->link("just texting","https://www.yahoobaba.net") }} --}}
    </x-alert>

    {{-- <x-card/> --}}
    @php
        $componentName = "card";
    @endphp

    <x-dynamic-component :component="$componentName" class="m-4" />

    <x-form action="/somepage" method="PUT" id="firstForm" class="myForm">
        <input type="text" name="name">
        <button type="submit" >Save</button>
    </x-form>


    {{-- ******* --}}
    {{-- Simple Component adding way --}}
    {{-- ******* --}}
    {{-- @php
        $message = "This is just testing"
    @endphp
    {{-- <x-alert type="success" :message="$message"/> --}}
    {{-- if variable define in alert.php file and attribute define in this file has same name then --}}
    {{-- <x-alert type="danger" id="firstAlert" class="m-4" message="This is error message alert."/>
    <x-alert type="success" :$message role="flash"/>    
    <x-alert type="info" dismissible  message="This is info message alert."/> --}} 
</body>
</html>