<form
		@if($id) id="{{ $id }}" @endif
		@class(['rift-form', $classes])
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