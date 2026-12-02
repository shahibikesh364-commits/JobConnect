@extends('admin.layouts.layout')

@section('title', 'Notifications')

@section('content')
    <div class="admin-notice-center">
        <header class="admin-notice-header">
            <div class="admin-notice-heading-copy">
                <div class="admin-notice-eyebrow-line">
                    <p class="admin-notice-eyebrow">SYSTEM ACTIVITY</p>
                    <a class="admin-notice-refresh" href="{{ request()->fullUrl() }}" aria-label="Refresh notifications" title="Refresh notifications">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2"/></svg>
                    </a>
                </div>
                <h1>Notifications</h1>
                <p>Review account, application, message, and platform activity.</p>
            </div>
            <div class="admin-notice-header-actions">
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        @method('PATCH')
                        <button class="admin-notice-button is-primary" type="submit">Mark all as read</button>
                    </form>
                @endif
            </div>
        </header>

        @if (session('success'))
            <p class="admin-notice-flash" role="status">{{ session('success') }}</p>
        @endif

        <section class="admin-notice-stats" aria-label="Notification statistics">
            <div><span>Total notifications</span><strong>{{ number_format($totalCount) }}</strong></div>
            <div><span>Unread</span><strong class="{{ $unreadCount ? 'has-value' : '' }}">{{ number_format($unreadCount) }}</strong></div>
            <div><span>Today</span><strong>{{ number_format($todayCount) }}</strong></div>
            <div><span>Recent activity</span><strong class="is-text">{{ $latestActivity ? \Illuminate\Support\Carbon::parse($latestActivity)->diffForHumans() : 'None yet' }}</strong></div>
        </section>

        <section class="admin-notice-panel" aria-labelledby="admin-notice-list-title">
            <div class="admin-notice-panel-head">
                <div>
                    <p class="admin-notice-eyebrow">INBOX</p>
                    <h2 id="admin-notice-list-title">Notification activity</h2>
                </div>
                <span class="admin-notice-total">{{ number_format($notifications->total()) }} {{ \Illuminate\Support\Str::plural('result', $notifications->total()) }}</span>
            </div>

            <nav class="admin-notice-categories" aria-label="Notification categories">
                @foreach ([
                    'all' => 'All notifications',
                    'unread' => 'Unread',
                    'applications' => 'Applications',
                    'messages' => 'Messages',
                    'jobs' => 'Jobs',
                    'system' => 'System',
                ] as $category => $label)
                    <a href="{{ route('notifications.index', array_merge(request()->except('page', 'filter'), ['filter' => $category])) }}"
                        @class(['is-active' => $filter === $category])
                        @if ($filter === $category) aria-current="page" @endif>
                        {{ $label }} <span>{{ number_format($categoryCounts[$category]) }}</span>
                    </a>
                @endforeach
            </nav>

            <form class="admin-notice-filters" method="GET" action="{{ route('notifications.index') }}">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <label class="admin-notice-search">
                    <span class="sr-only">Search notifications</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Search titles or messages">
                </label>
                <label><span>From</span><input type="date" name="from" value="{{ $from }}"></label>
                <label><span>To</span><input type="date" name="to" value="{{ $to }}"></label>
                <button type="submit">Filter</button>
                @if ($search || $from || $to)
                    <a href="{{ route('notifications.index', ['filter' => $filter]) }}">Clear</a>
                @endif
            </form>

            <div class="admin-notice-list">
                @forelse ($notifications as $notification)
                    @php
                        $hasApplication = filled(data_get($notification->data, 'application_id'));
                        $hasMessage = filled(data_get($notification->data, 'conversation_id'));
                        $hasJob = filled(data_get($notification->data, 'job_id'));
                        $category = $hasApplication ? 'applications' : ($hasMessage ? 'messages' : ($hasJob ? 'jobs' : 'system'));
                        [$kindLabel, $icon] = match ($category) {
                            'applications' => ['APPLICATION', 'A'],
                            'messages' => ['MESSAGE', 'M'],
                            'jobs' => ['JOB', 'J'],
                            default => ['SYSTEM', 'S'],
                        };
                    @endphp
                    <article @class(['admin-notice-row', 'is-unread' => !$notification->read_at])>
                        <span class="admin-notice-kind-icon kind-{{ $category }}" aria-hidden="true">{{ $icon }}</span>
                        <div class="admin-notice-copy">
                            <div class="admin-notice-title-line">
                                @unless ($notification->read_at)
                                    <span class="admin-notice-unread-dot" aria-label="Unread"></span>
                                @endunless
                                <span class="admin-notice-kind">{{ $kindLabel }}</span>
                                @if ($status = data_get($notification->data, 'status'))
                                    <span class="admin-notice-status">{{ ucfirst($status) }}</span>
                                @endif
                                <time datetime="{{ $notification->created_at->toIso8601String() }}" title="{{ $notification->created_at->format('M j, Y · g:i A') }}">
                                    {{ $notification->created_at->diffForHumans() }}
                                </time>
                            </div>
                            <h3>{{ data_get($notification->data, 'title', 'Notification') }}</h3>
                            @if (filled(data_get($notification->data, 'message')))
                                <p>{{ data_get($notification->data, 'message') }}</p>
                            @endif
                            <div class="admin-notice-row-actions">
                                <a href="{{ route('notifications.open', $notification->id) }}">Open related activity <span aria-hidden="true">→</span></a>
                                @unless ($notification->read_at)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Mark as read</button>
                                    </form>
                                @endunless
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="admin-notice-empty">
                        <span aria-hidden="true">✓</span>
                        <div>
                            <h3>{{ $filter === 'unread' ? 'You’re all caught up' : 'No notifications found' }}</h3>
                            <p>{{ $search || $from || $to ? 'Try changing your search or date range.' : 'New platform activity and account updates will appear here.' }}</p>
                        </div>
                        @if ($search || $from || $to)
                            <a href="{{ route('notifications.index', ['filter' => $filter]) }}">Clear filters</a>
                        @endif
                    </div>
                @endforelse
            </div>

            @if ($notifications->hasPages())
                @php
                    $firstPage = max(1, $notifications->currentPage() - 2);
                    $lastPage = min($notifications->lastPage(), $notifications->currentPage() + 2);
                @endphp
                <nav class="admin-notice-pagination" aria-label="Notifications pages">
                    <span>Showing {{ $notifications->firstItem() }}–{{ $notifications->lastItem() }} of {{ number_format($notifications->total()) }}</span>
                    <div>
                        @if ($notifications->onFirstPage())
                            <span class="is-disabled">Previous</span>
                        @else
                            <a href="{{ $notifications->previousPageUrl() }}">Previous</a>
                        @endif
                        @for ($page = $firstPage; $page <= $lastPage; $page++)
                            @if ($page === $notifications->currentPage())
                                <span class="is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $notifications->url($page) }}">{{ $page }}</a>
                            @endif
                        @endfor
                        @if ($notifications->hasMorePages())
                            <a href="{{ $notifications->nextPageUrl() }}">Next</a>
                        @else
                            <span class="is-disabled">Next</span>
                        @endif
                    </div>
                </nav>
            @endif
        </section>
    </div>
@endsection
