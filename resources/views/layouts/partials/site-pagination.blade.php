 <!-- Enhanced Pagination and Filter Controls -->
                    <div class="row align-items-center mt-4">
                        <!-- Left: Showing Results -->
                        <div class="col-md-6 d-flex justify-content-md-start justify-content-center align-items-center">
                            <span>
                                Showing {{ $previousClasses->firstItem() }} to {{ $previousClasses->lastItem() }} of
                                {{ $previousClasses->total() }} results
                            </span>
                        </div>
                        <!-- Right: Pagination Links -->
                        <div class="col-md-6 d-flex justify-content-md-end justify-content-center align-items-center">
                            <nav>
                                <ul class="pagination mb-0"
                                    style="--bs-pagination-active-bg: var(--primary-color); --bs-pagination-active-border-color: var(--primary-color); --bs-pagination-color: var(--dark-blue); --bs-pagination-hover-bg: var(--primary-light); --bs-pagination-hover-border-color: var(--primary-color); --bs-pagination-bg: var(--card-bg); --bs-pagination-border-color: var(--border-color);">
                                    {{-- Previous Page Link --}}
                                    @if ($previousClasses->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link"
                                                style="color:var(--primary-color);background:var(--card-bg);border-color:var(--border-color);">&laquo;
                                                Prev</span></li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $previousClasses->previousPageUrl() }}"
                                                rel="prev"
                                                style="color:var(--primary-color);background:var(--card-bg);border-color:var(--border-color);">&laquo;
                                                Prev</a>
                                        </li>
                                    @endif

                                    {{-- Page Number Links (show only 3: previous, current, next) --}}
                                    @php
                                        $currentPage = $previousClasses->currentPage();
                                        $lastPage = $previousClasses->lastPage();
                                        $start = max(1, $currentPage - 1);
                                        $end = min($lastPage, $currentPage + 1);
                                    @endphp
                                    @for ($page = $start; $page <= $end; $page++)
                                        @if ($page == $currentPage)
                                            <li class="page-item active" aria-current="page">
                                                <span class="page-link"
                                                    style="background:var(--primary-color);color:#fff;border-color:var(--primary-color);">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $previousClasses->url($page) }}"
                                                    style="color:var(--dark-blue);background:var(--card-bg);border-color:var(--border-color);">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endfor

                                    {{-- Next Page Link --}}
                                    @if ($previousClasses->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $previousClasses->nextPageUrl() }}"
                                                rel="next"
                                                style="color:var(--primary-color);background:var(--card-bg);border-color:var(--border-color);">Next
                                                &raquo;</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link"
                                                style="color:var(--primary-color);background:var(--card-bg);border-color:var(--border-color);">Next
                                                &raquo;</span></li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>