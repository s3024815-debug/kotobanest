@props(['name' => 'password', 'autocomplete' => 'new-password', 'minimum' => null])
<div x-data="{ shown: false }" class="kb-auth-password mt-1">
    <input id="{{ $name }}" :type="shown ? 'text' : 'password'" type="password" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required @if($minimum) minlength="{{ $minimum }}" @endif class="w-full rounded-xl border-slate-200 py-3 focus:border-indigo-500 focus:ring-indigo-500">
    <button type="button" class="kb-password-toggle" @click="shown = !shown" :aria-pressed="shown.toString()" :aria-label="shown ? 'Hide password' : 'Show password'" x-text="shown ? 'Hide' : 'Show'">Show</button>
</div>
