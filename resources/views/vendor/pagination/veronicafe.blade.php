@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-xs text-stone-500 font-medium">
            Menampilkan
            <span class="font-bold text-espresso-900">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-bold text-espresso-900">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-espresso-900">{{ $paginator->total() }}</span>
            data
            <span class="text-stone-400 mx-1">&bull;</span>
            Halaman <span class="font-bold text-espresso-900">{{ $paginator->currentPage() }}</span> dari <span class="font-bold text-espresso-900">{{ $paginator->lastPage() }}</span>
        </div>

        <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Sebelumnya"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-espresso-200/70 bg-espresso-50/60 text-stone-400 text-xs font-semibold cursor-not-allowed">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                    <span>Prev</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-espresso-200 bg-white hover:bg-espresso-900 hover:text-caramel-300 hover:border-espresso-900 text-espresso-800 text-xs font-bold shadow-xs active:scale-95 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                    <span>Prev</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs font-bold text-stone-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[32px] h-8 px-2.5 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-espresso-900 to-espresso-800 text-caramel-300 border border-espresso-900 text-xs font-extrabold shadow-sm ring-2 ring-caramel-400/40">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-[32px] h-8 px-2.5 inline-flex items-center justify-center rounded-xl border border-espresso-200 bg-white hover:bg-caramel-400/20 hover:border-caramel-500 text-espresso-800 text-xs font-bold active:scale-95 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-espresso-200 bg-white hover:bg-espresso-900 hover:text-caramel-300 hover:border-espresso-900 text-espresso-800 text-xs font-bold shadow-xs active:scale-95 transition">
                    <span>Next</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Berikutnya"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-espresso-200/70 bg-espresso-50/60 text-stone-400 text-xs font-semibold cursor-not-allowed">
                    <span>Next</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
