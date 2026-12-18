<div class="dashboard-card">
    <div class="card-header">
        <div>
            <div class="section-title">Activity timeline</div>
            <div class="section-subtitle">Recent sign-ins, profile changes, account events, and transactions.</div>
        </div>
    </div>
    <div class="card-body">
        @if($activityTimeline->isNotEmpty())
            <div class="account-activity-timeline">
                @foreach($activityTimeline as $activity)
                    <article class="account-activity-item">
                        <div class="account-activity-marker">
                            @if($activity['category'] === 'transaction')
                                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                            @elseif($activity['category'] === 'security')
                                <i class="fa-solid fa-shield-halved"></i>
                            @elseif($activity['category'] === 'profile')
                                <i class="fa-solid fa-user-pen"></i>
                            @else
                                <i class="fa-solid fa-circle-info"></i>
                            @endif
                        </div>
                        <div class="account-activity-content">
                            <div class="account-activity-heading">
                                <div>
                                    <h3>{{ $activity['title'] }}</h3>
                                    <div class="account-activity-meta">
                                        <span>{{ $activity['occurred_at']?->format('M j, Y · g:i A') ?? 'Time unavailable' }}</span>
                                        @if($activity['actor'])
                                            <span>By {{ $activity['actor'] }}</span>
                                        @endif
                                        @if($activity['ip_address'])
                                            <span>IP {{ $activity['ip_address'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                @if($activity['status'])
                                    @php
                                        $statusClass = in_array(strtolower($activity['status']), ['success', 'successful', 'completed', 'approved'], true)
                                            ? 'status-success'
                                            : (in_array(strtolower($activity['status']), ['failed', 'declined', 'rejected'], true) ? 'status-danger' : 'status-warning');
                                    @endphp
                                    <span class="custom-status {{ $statusClass }}">{{ ucfirst($activity['status']) }}</span>
                                @endif
                            </div>
                            <p>{{ $activity['description'] }}</p>
                            @if($activity['amount'] !== null)
                                <div class="account-activity-amount">
                                    {{ strtoupper((string) $activity['currency']) }} {{ number_format((float) $activity['amount'], 2) }}
                                </div>
                            @endif
                            @if($activity['reference'])
                                <div class="account-activity-detail"><strong>Reference:</strong> {{ $activity['reference'] }}</div>
                            @endif
                            @if(!empty($activity['details']))
                                <div class="account-activity-details">
                                    @foreach($activity['details'] as $detail)
                                        <span><strong>{{ $detail['label'] }}:</strong> {{ $detail['value'] }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">No activity has been recorded for this account yet.</div>
        @endif
    </div>
</div>

<style>
    .account-activity-timeline {
        display: grid;
        gap: 0;
    }

    .account-activity-item {
        display: grid;
        grid-template-columns: 40px minmax(0, 1fr);
        gap: 14px;
        padding: 18px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .account-activity-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .account-activity-marker {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        color: #3559a8;
        background: #edf3ff;
        border-radius: 50%;
    }

    .account-activity-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .account-activity-heading h3 {
        margin: 0;
        color: #17233c;
        font-size: 15px;
        font-weight: 650;
    }

    .account-activity-meta,
    .account-activity-details {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        margin-top: 5px;
        color: #778196;
        font-size: 12px;
    }

    .account-activity-content p {
        margin: 8px 0 0;
        color: #586276;
        font-size: 13px;
    }

    .account-activity-amount {
        margin-top: 8px;
        color: #17233c;
        font-size: 14px;
        font-weight: 650;
    }

    .account-activity-detail {
        margin-top: 6px;
        color: #586276;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    @media (max-width: 575px) {
        .account-activity-item {
            grid-template-columns: 32px minmax(0, 1fr);
            gap: 10px;
        }

        .account-activity-marker {
            width: 32px;
            height: 32px;
        }

        .account-activity-heading {
            flex-direction: column;
        }
    }
</style>
