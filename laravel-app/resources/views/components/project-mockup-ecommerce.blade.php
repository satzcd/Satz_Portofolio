@php
    $services = [
        ['name' => 'order-service', 'stack' => 'Laravel 11'],
        ['name' => 'catalog-db', 'stack' => 'PostgreSQL 16'],
        ['name' => 'webhook-worker', 'stack' => 'Queue Active'],
    ];

    $orders = [
        [
            'id' => 'ORD-8492',
            'channel' => 'B2B Portal',
            'state' => 'Settled',
            'badgeClass' => 'bg-dark-secondary-container text-dark-on-secondary-container',
            'total' => 'Rp 4.250.000',
        ],
        [
            'id' => 'ORD-8491',
            'channel' => 'Web Store',
            'state' => 'Fulfilled',
            'badgeClass' => 'bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface',
            'total' => 'Rp 1.890.000',
        ],
        [
            'id' => 'ORD-8490',
            'channel' => 'Mobile API',
            'state' => 'Awaiting Sync',
            'badgeClass' => 'bg-dark-surface-container-high border border-dark-outline-variant text-dark-tertiary',
            'total' => 'Rp 945.000',
        ],
    ];
@endphp

<div class="rounded-md bg-dark-surface-container-lowest border border-dark-outline-variant overflow-hidden">
    <!-- Window Chrome -->
    <div class="px-4 py-3 bg-dark-surface-container border-b border-dark-outline-variant flex items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-dark-outline-variant"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-dark-outline-variant"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-dark-outline-variant"></span>
            <span class="ml-2 font-mono text-mono-sm text-dark-on-surface-variant">commerce-admin · /api/v1/orders</span>
        </div>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container font-mono text-mono-sm">200 OK</span>
    </div>

    <!-- Dashboard Body -->
    <div class="p-4 md:p-5 flex flex-col gap-4">
        <!-- Service Health Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach ($services as $service)
                <div class="p-3 rounded bg-dark-surface-container border border-dark-outline-variant flex items-center justify-between gap-2">
                    <div class="flex flex-col">
                        <span class="font-mono text-mono-sm text-dark-on-surface-variant">{{ $service['name'] }}</span>
                        <span class="font-body text-label-md text-dark-on-surface">{{ $service['stack'] }}</span>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-dark-primary" aria-hidden="true"></span>
                </div>
            @endforeach
        </div>

        <!-- Order Pipeline Table -->
        <div class="rounded border border-dark-outline-variant bg-dark-surface-container overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-dark-outline-variant bg-dark-surface-container-high">
                        <th class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">Order ID</th>
                        <th class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">Channel</th>
                        <th class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant">State</th>
                        <th class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface-variant text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline-variant">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface">{{ $order['id'] }}</td>
                            <td class="py-2.5 px-3 font-body text-body-md text-dark-on-surface-variant">{{ $order['channel'] }}</td>
                            <td class="py-2.5 px-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full font-mono text-mono-sm {{ $order['badgeClass'] }}">
                                    {{ $order['state'] }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 font-mono text-mono-sm text-dark-on-surface text-right tabular-nums">{{ $order['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
