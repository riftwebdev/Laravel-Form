<form
		@if($id) id="{{ $id }}" @endif
		@class(['riftweb-form', $classes])
		method="{{ $formMethod }}"
		action="{{ $url }}"
		data-type="{{ $type }}"
		data-action="{{ $action }}"
>
	@csrf
	@if($laravelMethod)
		@method($laravelMethod)
	@endif

	{{ $slot }}
</form>