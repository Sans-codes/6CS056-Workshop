@props(['type' => 'success'])

@if(session($type))
    <div role="alert" class="mb-4 rounded-md border border-green-300 bg-green-100 px-4 py-3 text-sm text-green-800">
        {{ session($type) }}
    </div>
@endif
