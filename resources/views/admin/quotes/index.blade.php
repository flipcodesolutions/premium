@extends('admin.layouts.app')

@section('title', 'Manage Quotes')
@section('page_title', 'Quote Requests')

@section('styles')
<style>
    /* Prevent table and dropdown menu from being cut off */
    .quotes-table-card {
        overflow: visible !important;
    }

    .quotes-table-card .table-responsive {
        min-height: 290px;
        overflow-y: visible !important;
    }

    @media (max-width: 991px) {
        .quotes-table-card .table-responsive {
            overflow-x: auto;
        }
    }

    .quotes-table-card .dropdown-menu {
        z-index: 1060 !important;
        box-shadow: 0 10px 30px rgba(11, 31, 58, 0.16) !important;
        border-radius: 10px;
    }

    .quotes-table-card .dropdown-item {
        transition: all 0.15s ease;
    }
</style>
@endsection

@section('content')

<!-- Filter Tabs & Search -->
<div class="card-custom mb-4">
    <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <!-- Status Tabs -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.quotes.index') }}" 
               class="btn btn-sm {{ !request('status') || request('status') === 'all' ? 'btn-navy' : 'btn-light border' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.quotes.index', ['status' => 'pending', 'search' => request('search')]) }}" 
               class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning text-dark fw-semibold' : 'btn-light border' }}">
                Pending ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.quotes.index', ['status' => 'contacted', 'search' => request('search')]) }}" 
               class="btn btn-sm {{ request('status') === 'contacted' ? 'btn-info text-dark fw-semibold' : 'btn-light border' }}">
                Contacted ({{ $counts['contacted'] }})
            </a>
            <a href="{{ route('admin.quotes.index', ['status' => 'quoted', 'search' => request('search')]) }}" 
               class="btn btn-sm {{ request('status') === 'quoted' ? 'btn-success fw-semibold' : 'btn-light border' }}">
                Quoted ({{ $counts['quoted'] }})
            </a>
            <a href="{{ route('admin.quotes.index', ['status' => 'closed', 'search' => request('search')]) }}" 
               class="btn btn-sm {{ request('status') === 'closed' ? 'btn-secondary fw-semibold' : 'btn-light border' }}">
                Closed ({{ $counts['closed'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.quotes.index') }}" class="d-flex gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="input-group input-group-sm" style="min-width: 260px;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search client, email, phone..." 
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            @if(request('search'))
                <a href="{{ route('admin.quotes.index', ['status' => request('status')]) }}" class="btn btn-sm btn-light border" title="Clear Search">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Quotes Table -->
<div class="card-custom quotes-table-card">
    <div class="card-custom-header">
        <h5>Quotes List ({{ $quotes->total() }})</h5>
    </div>

    <div class="table-responsive quotes-table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr style="font-size: 0.8rem; text-transform: uppercase; color: var(--admin-text-muted);">
                    <th style="width: 75px;">SR No.</th>
                    <th>Client Name</th>
                    <th>Contact Info</th>
                    <th>Requested Service</th>
                    <th>Property Address</th>
                    <th style="min-width: 175px;">Received (AU Time)</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotes as $quote)
                    <tr>
                        <td>
                            <span class="text-muted fw-bold">{{ $quotes->firstItem() + $loop->index }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $quote->name }}</div>
                        </td>
                        <td>
                            <div><i class="bi bi-telephone me-1 text-muted"></i>{{ $quote->phone }}</div>
                            <small class="text-muted" style="word-break: break-all;"><i class="bi bi-envelope me-1"></i>{{ $quote->email }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $quote->service_type ?? 'General' }}</span>
                            @php
                                $rowDate = null;
                                if (!empty($quote->inspection_date)) {
                                    try {
                                        $rowDate = \Carbon\Carbon::parse($quote->inspection_date)->format('d M Y');
                                    } catch (\Throwable $e) {}
                                } elseif (!empty($quote->message) && preg_match('/Preferred Inspection Date:\s*([^\r\n]+)/i', $quote->message, $rm)) {
                                    try {
                                        $rowDate = \Carbon\Carbon::parse(trim($rm[1]))->format('d M Y');
                                    } catch (\Throwable $e) {}
                                }
                            @endphp
                            @if($rowDate)
                                <div class="small text-muted mt-1" style="font-size: 0.75rem;" title="Preferred Inspection Date">
                                    <i class="bi bi-calendar-event me-1 text-primary"></i>{{ $rowDate }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="small text-dark" style="min-width: 150px; max-width: 250px; word-break: break-word;">
                                {{ $quote->property_address ?? 'Not specified' }}
                            </div>
                        </td>
                        <td>
                            @if($quote->created_at)
                                <div class="text-nowrap fw-semibold text-dark" style="font-size: 0.82rem;">
                                    <i class="bi bi-clock me-1 text-primary"></i>{{ $quote->created_at_australia->format('d M Y, h:i A') }}
                                </div>
                                <div class="text-muted d-flex align-items-center gap-1 mt-1" style="font-size: 0.72rem;">
                                    <span class="badge bg-light text-secondary border px-1 py-0 fw-semibold" style="font-size: 0.65rem;">{{ $quote->australian_timezone_abbr }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $quote->created_at->diffForHumans() }}</span>
                                </div>
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="status-badge status-{{ $quote->status }} dropdown-toggle border-0" 
                                        type="button" 
                                        data-bs-toggle="dropdown" 
                                        data-bs-boundary="viewport"
                                        data-bs-popper-config='{"strategy":"fixed"}'
                                        aria-expanded="false" 
                                        title="Click to quickly change status & notify client">
                                    {{ ucfirst($quote->status) }}
                                </button>
                                <ul class="dropdown-menu shadow-lg p-2 border" style="min-width: 215px; font-size: 0.85rem; z-index: 1060;">
                                    <li class="dropdown-header text-uppercase fw-bold text-muted px-2 py-1" style="font-size: 0.7rem;">Quick Change Status</li>
                                    @foreach(['pending' => 'Pending', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'closed' => 'Closed'] as $stKey => $stLabel)
                                        <li>
                                            <form action="{{ route('admin.quotes.update-status', $quote->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $stKey }}">
                                                <input type="hidden" name="notify_customer" value="1">
                                                <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between rounded px-2 py-1 {{ $quote->status === $stKey ? 'active fw-bold' : '' }}">
                                                    <span>{{ $stLabel }}</span>
                                                    @if($quote->status === $stKey)
                                                        <i class="bi bi-check2"></i>
                                                    @endif
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-1">
                                <a href="{{ route('admin.quotes.show', $quote->id) }}" class="btn btn-sm btn-light border text-primary" title="View Quote Request">
                                    <i class="bi bi-eye"></i> Details
                                </a>

                                <form action="{{ route('admin.quotes.destroy', $quote->id) }}" method="POST" data-confirm="Are you sure you want to delete this quote request?" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Quote">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                            <h6 class="fw-semibold">No quote requests found</h6>
                            <p class="small text-muted mb-0">No quote requests match your filter.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.components.pagination', ['paginator' => $quotes])
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize dropdowns with fixed positioning to prevent clipping by table overflow
        const statusDropdowns = document.querySelectorAll('.quotes-table-responsive [data-bs-toggle="dropdown"]');
        statusDropdowns.forEach(function (toggleEl) {
            new bootstrap.Dropdown(toggleEl, {
                boundary: 'viewport',
                popperConfig: function () {
                    return {
                        strategy: 'fixed',
                        modifiers: [
                            {
                                name: 'preventOverflow',
                                options: {
                                    boundary: 'viewport',
                                    altAxis: true,
                                    padding: 10
                                }
                            },
                            {
                                name: 'flip',
                                options: {
                                    boundary: 'viewport',
                                    fallbackPlacements: ['top-start', 'top-end', 'bottom-start']
                                }
                            }
                        ]
                    };
                }
            });
        });
    });
</script>
@endpush

@endsection
