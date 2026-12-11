@props(['type'])
@php
    switch ($type) {
        case 'info':
            # code...
            break;
         case 'danger':
            # code...
            break; 

            case 'sucess':
            # code...
            break;

             case 'warning':
            # code...
            break; 

            case '':
            # code...
            break; 

            case 'type':
            # code...
            break;
        default:
            # code...
            break;
    }
@endphp
<div class="p-4 mb-4 text-sm text-blue-800 bg-blue-100 border border-blue-200 rounded-lg" role="alert">
  <span class="font-medium">{{$title}}</span> {{ $slot }}
</div>

