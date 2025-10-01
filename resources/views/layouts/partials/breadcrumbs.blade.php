<nav class="bg-white rounded-md shadow-none border px-4 py-2 w-full">
    <div class="flex items-center justify-between gap-3">

        <!-- Left: breadcrumbs -->
        <ol class="flex items-center text-sm text-gray-500 space-x-2">
            <!-- Dynamic breadcrumbs -->
            @for ($i = 0; $i < 10; $i++)
                @php
                    $slotVar = 'url_' . $i;
                    $slotValue = isset($$slotVar) ? json_decode($$slotVar, true) : null;
                @endphp

                @if (!empty($slotValue) && is_array($slotValue))
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 517 7-7 7" />
                        </svg>
                        <a href="{{ $slotValue['link'] ?? '#' }}" class="text-primary hover:text-primary">
                            {{ $slotValue['text'] ?? 'Plan Panther' . $i }}
                        </a>
                    </li>
                @endif
                
            @endfor

            <!-- Current page -->
            @if (!empty($active))
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 517 7-7 7" />
                    </svg>
                    <span class="text-gray-500 mx-2">{{ $active }}</span>
                </li>
            @endif
        </ol>
        
    </div>
</nav>