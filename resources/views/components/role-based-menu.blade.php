@props(['role'])

@php
    $menuComponents = [
        'Administrator' => 'components.menu.administrator',
        'Registrar' => 'components.menu.registrar',
        'Faculty' => 'components.menu.faculty',
        'Student' => 'components.menu.student',
    ];
    
    $component = $menuComponents[$role] ?? 'components.menu.registrar';
@endphp

<div class="role-{{ strtolower($role) }}">
    @include($component)
</div>