@props(['for'=> '', 'name' => ''])

<label {{ $attributes->merge(['class' => 'text-sm font-semibold'])}}>{{ $name }}</label>