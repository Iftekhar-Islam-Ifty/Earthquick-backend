@extends('admin.layout')

@section('title', 'Executive Dashboard & Analytics — Rthquick Admin')
@section('page_title', 'Dashboard')

@section('content')

  <style>
    .eq-dashboard-header,
    .eq-dashboard-actions,
    .eq-dashboard-filter {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      min-width: 0;
    }
    .eq-dashboard-header { justify-content: space-between; flex-wrap: wrap; margin-bottom: 1rem; }
    .eq-dashboard-actions { flex-wrap: wrap; }
    .eq-dashboard-filter { gap: 0.4rem; }
    .eq-dashboard-grid {
      display: grid;
      grid-template-columns: 1.6fr 1fr;
      grid-template-areas:
        "revenue category"
        "top-creations export";
      gap: 1.15rem;
      margin-bottom: 1.25rem;
      min-width: 0;
      width: 100%;
      align-items: stretch;
    }
    .eq-grid-revenue {
      grid-area: revenue;
    }
    .eq-grid-category {
      grid-area: category;
    }
    .eq-grid-top-creations {
      grid-area: top-creations;
    }
    .eq-grid-export {
      grid-area: export;
    }

    .eq-chart-wrapper {
      position: relative;
      width: 100%;
      min-width: 0;
      height: 215px;
      max-height: 215px;
      overflow: hidden;
    }
    .eq-chart-wrapper canvas {
      max-width: 100% !important;
      max-height: 100% !important;
    }

    @media (max-width: 1100px) and (min-width: 769px) {
      .eq-dashboard-grid {
        grid-template-columns: 1.4fr 1fr;
        gap: 1rem;
      }
    }

    @media (max-width: 768px) {
      .eq-dashboard-header { align-items: stretch; gap: .85rem; }
      .eq-dashboard-header > div:first-child { width: 100%; }
      .eq-dashboard-actions { width: 100%; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .5rem; }
      .eq-dashboard-filter { grid-column: 1 / -1; width: 100%; }
      .eq-dashboard-filter select { flex: 1; min-width: 0; max-width: none !important; }
      .eq-dashboard-actions > a { justify-content: center; text-align: center; min-width: 0; white-space: normal; }

      .eq-admin-metrics {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: .7rem !important;
        margin-bottom: 1rem !important;
      }
      .eq-admin-metrics .eq-metric-box {
        min-height: 100px;
        padding: .8rem !important;
        align-items: flex-start !important;
        text-align: left !important;
        justify-content: space-between !important;
      }
      .eq-admin-metrics .eq-metric-box__title,
      .eq-admin-metrics .eq-metric-box__value,
      .eq-admin-metrics .eq-metric-box__sub {
        width: auto !important;
        max-width: 100%;
        white-space: normal !important;
        overflow: visible !important;
        text-overflow: clip !important;
        text-align: left !important;
      }
      .eq-admin-metrics .eq-metric-box__title { font-size: .68rem !important; line-height: 1.3 !important; }
      .eq-admin-metrics .eq-metric-box__value { font-size: 1.2rem !important; overflow-wrap: anywhere; }
      .eq-admin-metrics .eq-metric-box__sub { font-size: .68rem !important; line-height: 1.25 !important; }

      .eq-dashboard-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        grid-template-areas:
          "revenue"
          "category"
          "top-creations"
          "export" !important;
        gap: .8rem !important;
        margin-bottom: 1rem !important;
      }
      .eq-dashboard-grid > .eq-admin-card { padding: 1rem !important; }
      .eq-grid-revenue .eq-chart-wrapper { height: 220px !important; max-height: 220px !important; }
      .eq-grid-category .eq-chart-wrapper { height: 220px !important; max-height: 220px !important; }
      .eq-export-pills { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
    }

    @media (max-width: 768px) {
      .eq-dashboard-header h2 { font-size: 1.2rem !important; }
      .eq-dashboard-actions > a { font-size: .72rem !important; padding: .5rem !important; }
      .eq-dashboard-actions > a svg { display: none; }
      .eq-dashboard-table-wrap { overflow: visible !important; }
      .eq-dashboard-table { display: block; width: 100%; min-width: 0 !important; }
      .eq-dashboard-table thead { display: none; }
      .eq-dashboard-table tbody { display: grid; gap: .65rem; }
      .eq-dashboard-table tr {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .55rem .75rem;
        padding: .8rem;
        border: 1px solid var(--eq-line);
        border-radius: 8px;
        background: var(--eq-white);
      }
      .eq-dashboard-table td {
        display: block;
        min-width: 0;
        padding: 0 !important;
        border: 0 !important;
        text-align: left !important;
        white-space: normal !important;
        overflow-wrap: anywhere;
      }
      .eq-dashboard-table td::before {
        content: attr(data-label);
        display: block;
        margin-bottom: .18rem;
        color: var(--eq-charcoal-soft);
        font-size: .64rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
      }
      .eq-dashboard-table td:first-child,
      .eq-dashboard-table td:last-child { grid-column: 1 / -1; }
      .eq-dashboard-table td[colspan] { grid-column: 1 / -1; }
      .eq-dashboard-table td:last-child .eq-admin-btn { display: inline-flex; }
    }
  </style>

  <!-- Page Header & Global Quick Actions -->
  <div class="eq-dashboard-header">
    <div>
      <h2 style="font-family: var(--font-display); font-size: 1.25rem; color: var(--eq-navy); margin-bottom: 0.1rem; line-height: 1.2;">
        Store performance
      </h2>
      <p style="font-size: 0.76rem; color: var(--eq-charcoal-soft); margin: 0;">
        {{ $selectedStore ? $selectedStore->name . ' performance' : 'All stores combined' }} · Product sales exclude cancelled orders, delivery and order-level discounts.
      </p>
    </div>
    <div class="eq-dashboard-actions">
      <form class="eq-dashboard-filter" method="get" action="{{ route('admin.dashboard') }}">
        <label for="dashboard-store" style="font-size:.78rem;font-weight:600;">Store</label>
        <select id="dashboard-store" name="store" style="max-width:220px;padding:.42rem .55rem;border:1px solid var(--eq-line);border-radius:6px;background:#fff;color:var(--eq-navy);font:inherit;font-size:.8rem;">
          <option value="">All stores</option>
          @foreach($stores as $store)
            <option value="{{ $store->slug }}" @selected($selectedStore?->id === $store->id)>{{ $store->name }}</option>
          @endforeach
        </select>
        <button type="submit" class="eq-admin-btn eq-admin-btn--outline" style="padding:.4rem .6rem;font-size:.78rem;">View</button>
      </form>
      <a href="{{ route('admin.orders.export') }}" class="eq-admin-btn eq-admin-btn--outline" style="gap: 0.35rem; padding: 0.35rem 0.75rem; font-size: 0.78rem;" title="Download all-store orders ledger as Excel CSV">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
          <polyline points="7 10 12 15 17 10"></polyline>
          <line x1="12" y1="15" x2="12" y2="3"></line>
        </svg>
        Export All Orders (CSV)
      </a>
      <a href="{{ route('admin.orders') }}" class="eq-admin-btn eq-admin-btn--primary" style="gap: 0.35rem; padding: 0.35rem 0.8rem; font-size: 0.78rem;">
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 11l3 3L22 4"></path>
          <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
        </svg>
        Manage Orders
      </a>
    </div>
  </div>

  <!-- Stat Metric Cards (Compact 1-Row Layout) -->
  <section class="eq-admin-metrics" style="margin-bottom: 1rem;">
    
    <!-- Card 1: Total Orders -->
    <div class="eq-metric-box" style="border-top: 3px solid var(--eq-navy); min-width: 0;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.2rem; width: 100%;">
        <span class="eq-metric-box__title">Total Orders</span>
        <span class="eq-metric-badge" style="font-size: 0.66rem; font-weight: 600; background: #e0f2fe; color: #0369a1; padding: 0.08rem 0.4rem; border-radius: 999px;">
          Lifetime
        </span>
      </div>
      <div class="eq-metric-box__value" style="color: var(--eq-navy); font-size: 1.35rem;">
        {{ number_format($totalOrders) }}
      </div>
      <span class="eq-metric-box__sub">
        <span class="eq-sub-desktop">Today: <strong>{{ $todayOrders }}</strong> &bull; Month: <strong>{{ $monthOrders }}</strong></span>
        <span class="eq-sub-mobile">Today: {{ $todayOrders }}</span>
      </span>
    </div>

    <!-- Card 2: Product sales from order-line snapshots -->
    <div class="eq-metric-box" style="border-top: 3px solid var(--eq-gold); min-width: 0;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.2rem; width: 100%;">
        <span class="eq-metric-box__title">Product Sales</span>
        <span class="eq-metric-badge" style="font-size: 0.66rem; font-weight: 600; background: #fef3c7; color: #92400e; padding: 0.08rem 0.4rem; border-radius: 999px;">
          Excl. Cancelled
        </span>
      </div>
      <div class="eq-metric-box__value" style="color: var(--eq-gold-dark); font-size: 1.35rem;">
        ৳{{ number_format($totalRevenue) }}
      </div>
      <span class="eq-metric-box__sub">
        <span class="eq-sub-desktop">Today: ৳{{ number_format($todayRevenue) }} &bull; Month: ৳{{ number_format($monthRevenue) }}</span>
        <span class="eq-sub-mobile">Today: ৳{{ number_format($todayRevenue) }}</span>
      </span>
    </div>

    <!-- Card 3: Average product sales per order -->
    <div class="eq-metric-box" style="border-top: 3px solid #166534; min-width: 0;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.2rem; width: 100%;">
        <span class="eq-metric-box__title">Average Product Sales</span>
        <span class="eq-metric-badge" style="font-size: 0.66rem; font-weight: 600; background: #dcfce7; color: #166534; padding: 0.08rem 0.4rem; border-radius: 999px;">
          Avg.
        </span>
      </div>
      <div class="eq-metric-box__value" style="color: #166534; font-size: 1.35rem;">
        ৳{{ number_format($averageOrderValue) }}
      </div>
      <span class="eq-metric-box__sub">
        <span class="eq-sub-desktop">Per non-cancelled order</span>
        <span class="eq-sub-mobile">Per order</span>
      </span>
    </div>

    <!-- Card 4: Catalog and stock -->
    <div class="eq-metric-box" style="border-top: 3px solid var(--eq-charcoal); min-width: 0;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.2rem; width: 100%;">
        <span class="eq-metric-box__title">Catalog Portfolio</span>
        <span class="eq-metric-badge" style="font-size: 0.66rem; font-weight: 600; background: var(--eq-cream-deep); color: var(--eq-charcoal); padding: 0.08rem 0.4rem; border-radius: 999px;">
          Stock
        </span>
      </div>
      <div class="eq-metric-box__value" style="font-size: 1.35rem;">
        {{ number_format($totalProducts) }} <span class="eq-sub-desktop" style="font-size: 0.8rem; font-weight: 400; color: var(--eq-charcoal-soft);">items</span>
      </div>
      <span class="eq-metric-box__sub">
        <span class="eq-sub-desktop"><strong>{{ $inStockProducts }}</strong> in-stock &bull; <strong style="color: #b45309;">{{ $pendingOrdersCount }}</strong> pending</span>
        <span class="eq-sub-mobile">{{ $inStockProducts }} in-stock</span>
      </span>
    </div>

  </section>

  <!-- Interactive Infographic Charts & Secondary Insights Grid -->
  <div class="eq-dashboard-grid">
    
    <!-- Area 1: Revenue & Order Trajectory -->
    <section class="eq-admin-card eq-grid-revenue" style="margin-bottom: 0; min-width: 0; overflow: hidden; display: flex; flex-direction: column; padding: 0.95rem 1.15rem;">
      <div class="eq-admin-card__header" style="margin-bottom: 0.65rem; padding-bottom: 0.45rem;">
        <div>
          <h3 class="eq-admin-card__title" style="font-size: 0.98rem;">
            Product Sales &amp; Order Trend
          </h3>
          <span style="font-size: 0.74rem; color: var(--eq-charcoal-soft);">
            Daily trajectory over past 14 days
          </span>
        </div>
        <div style="display: flex; align-items: center; gap: 0.65rem; font-size: 0.72rem;">
          <span style="display: inline-flex; align-items: center; gap: 0.3rem;">
            <span style="width: 9px; height: 9px; background: var(--eq-gold); border-radius: 2px;"></span>
            Product sales (৳)
          </span>
          <span style="display: inline-flex; align-items: center; gap: 0.3rem;">
            <span style="width: 9px; height: 9px; background: var(--eq-navy); border-radius: 2px;"></span>
            Orders
          </span>
        </div>
      </div>
      <div class="eq-chart-wrapper">
        <canvas id="revenueTrendChart"></canvas>
      </div>
    </section>

    <!-- Area 2: Category Distribution -->
    <section class="eq-admin-card eq-grid-category" style="margin-bottom: 0; min-width: 0; overflow: hidden; display: flex; flex-direction: column; padding: 0.95rem 1.15rem;">
      <div class="eq-admin-card__header" style="margin-bottom: 0.55rem; padding-bottom: 0.4rem;">
        <div>
          <h3 class="eq-admin-card__title" style="font-size: 0.95rem;">
            Category Sales Share
          </h3>
          <span style="font-size: 0.72rem; color: var(--eq-charcoal-soft);">
            Revenue distribution
          </span>
        </div>
      </div>
      <div class="eq-chart-wrapper" style="display: flex; align-items: center; justify-content: center;">
        <canvas id="categorySalesChart"></canvas>
      </div>
    </section>

    <!-- Area 3: Top 5 best-selling products -->
    <section class="eq-admin-card eq-grid-top-creations" style="margin-bottom: 0; min-width: 0; overflow: hidden; padding: 0.95rem 1.15rem;">
      <div class="eq-admin-card__header" style="margin-bottom: 0.65rem; padding-bottom: 0.45rem;">
        <div>
          <h3 class="eq-admin-card__title" style="font-size: 0.98rem;">
            Top Products
          </h3>
          <span style="font-size: 0.74rem; color: var(--eq-charcoal-soft);">
            Ranked by units sold {{ $selectedStore ? 'for ' . $selectedStore->name : 'across stores' }}
          </span>
        </div>
      </div>

      <div class="eq-admin-table-wrap eq-dashboard-table-wrap" style="width: 100%; min-width: 0; overflow-x: auto;">
        <table class="eq-admin-table eq-dashboard-table" style="font-size: 0.82rem; min-width: 340px;">
          <thead>
            <tr>
              <th>Product</th>
              <th>Category</th>
              <th style="text-align: center;">Sold</th>
              <th style="text-align: right;">Revenue</th>
            </tr>
          </thead>
          <tbody>
            @forelse($topProducts as $top)
              <tr>
                <td data-label="Product">
                  <div style="display: flex; align-items: center; gap: 0.65rem;">
                    @if($top->product_image)
                      <img src="{{ asset($top->product_image) }}" alt="{{ $top->product_name }}" style="width: 32px; height: 42px; object-fit: cover; border-radius: 4px; border: 1px solid var(--eq-line); flex-shrink: 0;" />
                    @endif
                    <div style="min-width: 0;">
                      @if($top->product_slug)
                        <a href="{{ route('product.show', $top->product_slug) }}" target="_blank" style="font-weight: 500; color: var(--eq-navy); text-decoration: none; word-break: break-word;">
                          {{ $top->product_name }}
                        </a>
                      @else
                        <span style="font-weight: 500; color: var(--eq-navy); word-break: break-word;">{{ $top->product_name }}</span>
                      @endif
                    </div>
                  </div>
                </td>
                <td data-label="Category" style="color: var(--eq-charcoal-soft);">
                  {{ $top->category_name ?? 'Uncategorized' }}
                </td>
                <td data-label="Sold" style="text-align: center; font-weight: 600;">
                  {{ $top->units_sold }}
                </td>
                <td data-label="Revenue" style="text-align: right; font-weight: 600; color: var(--eq-gold-dark); white-space: nowrap;">
                  ৳{{ number_format($top->total_revenue) }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align: center; padding: 1.5rem; color: var(--eq-charcoal-soft);">
                  No order item records yet to aggregate top products.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <!-- Area 4: Quick Ledger & Order Export Card -->
    <section class="eq-admin-card eq-grid-export" style="margin-bottom: 0; min-width: 0; overflow: hidden; padding: 0.95rem 1.15rem;">
      <div class="eq-admin-card__header" style="margin-bottom: 0.55rem; padding-bottom: 0.4rem;">
        <div>
          <h3 class="eq-admin-card__title" style="font-size: 0.95rem;">
            Report &amp; Ledger Export
          </h3>
          <span style="font-size: 0.72rem; color: var(--eq-charcoal-soft);">
            All-store Excel downloads
          </span>
        </div>
      </div>

      <div style="font-size: 0.84rem; color: var(--eq-charcoal); line-height: 1.5; margin-bottom: 0.65rem;">
        <p class="eq-export-desc" style="margin-bottom: 0.55rem;">
          Download the complete all-store transaction ledger formatted for Microsoft Excel with UTF-8 encoding.
        </p>
        <div style="display: flex; flex-direction: column; gap: 0.45rem; min-width: 0;">
          <a href="{{ route('admin.orders.export') }}" class="eq-admin-btn eq-admin-btn--primary eq-export-btn-full" style="justify-content: center; padding: 0.45rem 0.6rem; text-align: center; white-space: normal; line-height: 1.35; font-size: 0.8rem;">
            &darr; Export All Orders Ledger
          </a>
          <div class="eq-export-pills" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(80px, 1fr)); gap: 0.4rem; margin-top: 0.15rem; min-width: 0;">
            <a href="{{ route('admin.orders.export', ['status' => 'pending']) }}" class="eq-admin-btn eq-admin-btn--outline" style="justify-content: center; font-size: 0.75rem; padding: 0.35rem; text-align: center;">
              Pending
            </a>
            <a href="{{ route('admin.orders.export', ['status' => 'processing']) }}" class="eq-admin-btn eq-admin-btn--outline" style="justify-content: center; font-size: 0.75rem; padding: 0.35rem; text-align: center;">
              Processing
            </a>
            <a href="{{ route('admin.orders.export', ['status' => 'delivered']) }}" class="eq-admin-btn eq-admin-btn--outline" style="justify-content: center; font-size: 0.75rem; padding: 0.35rem; text-align: center;">
              Delivered
            </a>
          </div>
        </div>
      </div>

      <div class="eq-export-footer" style="background: var(--eq-cream); padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid var(--eq-line); font-size: 0.74rem; color: var(--eq-charcoal-soft); word-break: break-word;">
        &bull; Includes Order #, Contacts, Address, Courier Tracking, Line Totals, and Fulfillment Status.
      </div>
    </section>

  </div>

  <!-- Recent Orders Table Section -->
  <section class="eq-admin-card" style="min-width: 0; overflow: hidden; padding: 0.95rem 1.15rem;">
    <div class="eq-admin-card__header" style="margin-bottom: 0.65rem; padding-bottom: 0.45rem;">
      <div>
        <h2 class="eq-admin-card__title" style="font-size: 0.98rem;">Recent Customer Orders (Latest 10)</h2>
        <span style="font-size: 0.74rem; color: var(--eq-charcoal-soft);">
          {{ $selectedStore ? 'Orders containing ' . $selectedStore->name . ' products' : 'Latest incoming transaction stream' }}
        </span>
      </div>
      <a href="{{ route('admin.orders') }}" class="eq-admin-btn eq-admin-btn--outline" style="font-size: 0.76rem; padding: 0.3rem 0.65rem;">
        View All Orders &rarr;
      </a>
    </div>

    <div class="eq-admin-table-wrap eq-dashboard-table-wrap" style="width: 100%; min-width: 0; overflow-x: auto;">
      <table class="eq-admin-table eq-dashboard-table" style="min-width: 660px; font-size: 0.82rem;">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Location</th>
            <th>{{ $selectedStore ? 'Store Item Sales' : 'Order Total' }}</th>
            <th>Payment</th>
            <th>Lifecycle Status</th>
            <th>Date Placed</th>
            <th style="text-align: right;">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentOrders as $order)
            <tr>
              <td data-label="Order">
                <a href="{{ route('admin.orders.show', $order->id) }}" style="font-weight: 600; color: var(--eq-navy); text-decoration: none;">
                  {{ $order->order_number }}
                </a>
              </td>
              <td data-label="Customer">
                <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                <div style="font-size: 0.74rem; color: var(--eq-charcoal-soft);">{{ $order->customer_phone }}</div>
              </td>
              <td data-label="Location">
                <div>{{ $order->district }}</div>
                <div style="font-size: 0.72rem; color: var(--eq-charcoal-soft);">{{ $order->area }}</div>
              </td>
              <td data-label="{{ $selectedStore ? 'Store item sales' : 'Order total' }}" style="font-weight: 600; color: var(--eq-gold-dark); white-space: nowrap;">
                ৳{{ number_format($selectedStore ? $order->items->sum('total_price') : $order->total) }}
              </td>
              <td data-label="Payment">
                <span style="font-size: 0.74rem; text-transform: uppercase; background: var(--eq-cream); padding: 0.15rem 0.45rem; border-radius: 4px;">
                  {{ $order->payment_method ?? 'COD' }}
                </span>
              </td>
              <td data-label="Status">
                <span class="eq-status-badge eq-status-badge--{{ $order->status }}">
                  {{ str_replace('_', ' ', $order->status) }}
                </span>
              </td>
              <td data-label="Placed" style="font-size: 0.78rem; color: var(--eq-charcoal-soft); white-space: nowrap;">
                {{ $order->created_at->format('d M Y, h:i A') }}
              </td>
              <td data-label="Details" style="text-align: right;">
                <a href="{{ route('admin.orders.show', $order->id) }}" class="eq-admin-btn eq-admin-btn--outline" style="padding: 0.25rem 0.55rem; font-size: 0.76rem;">
                  Inspect &rarr;
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align: center; padding: 2rem; color: var(--eq-charcoal-soft);">
                No customer orders recorded yet.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- Tracked local bundle: cPanel deploys via Git without Node/Vite on the server. -->
  <script src="{{ asset('js/chart.umd.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      
      // 1. Setup Revenue & Order Volume Trend Chart
      const trendLabels = {!! $chartLabelsJson !!};
      const trendRevenues = {!! $chartRevenueJson !!};
      const trendOrders = {!! $chartOrdersJson !!};

      const trendCtx = document.getElementById('revenueTrendChart');
      if (trendCtx) {
        new Chart(trendCtx, {
          type: 'bar',
          data: {
            labels: trendLabels,
            datasets: [
              {
                type: 'line',
                label: 'Revenue (৳)',
                data: trendRevenues,
                borderColor: '#c9962f',
                backgroundColor: 'rgba(201, 150, 47, 0.12)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#c9962f',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5,
                pointRadius: 3.5,
                yAxisID: 'yRevenue'
              },
              {
                type: 'bar',
                label: 'Orders Count',
                data: trendOrders,
                backgroundColor: 'rgba(27, 58, 75, 0.78)',
                hoverBackgroundColor: '#1b3a4b',
                borderRadius: 4,
                barThickness: 11,
                yAxisID: 'yOrders'
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
              mode: 'index',
              intersect: false
            },
            plugins: {
              legend: {
                display: false
              },
              tooltip: {
                backgroundColor: '#1b3a4b',
                titleColor: '#ffffff',
                bodyColor: '#f7f2e9',
                padding: 8,
                boxPadding: 3,
                usePointStyle: true,
                callbacks: {
                  label: function (context) {
                    let label = context.dataset.label || '';
                    if (label) {
                      label += ': ';
                    }
                    if (context.dataset.yAxisID === 'yRevenue') {
                      label += '৳' + Number(context.parsed.y).toLocaleString();
                    } else {
                      label += context.parsed.y + ' orders';
                    }
                    return label;
                  }
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false
                },
                ticks: {
                  font: {
                    family: 'Jost, sans-serif',
                    size: 10.5
                  },
                  color: '#8c857b'
                }
              },
              yRevenue: {
                type: 'linear',
                position: 'left',
                beginAtZero: true,
                grid: {
                  color: 'rgba(42, 38, 34, 0.06)'
                },
                ticks: {
                  font: {
                    family: 'Jost, sans-serif',
                    size: 10.5
                  },
                  color: '#8c857b',
                  callback: function (value) {
                    return '৳' + (value >= 1000 ? (value / 1000) + 'k' : value);
                  }
                }
              },
              yOrders: {
                type: 'linear',
                position: 'right',
                beginAtZero: true,
                grid: {
                  drawOnChartArea: false
                },
                ticks: {
                  stepSize: 1,
                  font: {
                    family: 'Jost, sans-serif',
                    size: 10.5
                  },
                  color: '#8c857b'
                }
              }
            }
          }
        });
      }

      // 2. Setup Category Sales Doughnut Chart
      const categoryLabels = {!! $categoryLabelsJson !!};
      const categoryData = {!! $categoryDataJson !!};
      const categoryCtx = document.getElementById('categorySalesChart');

      if (categoryCtx) {
        if (categoryLabels.length === 0 || categoryData.every(v => v === 0)) {
          new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
              labels: ['No Sales Recorded Yet'],
              datasets: [{
                data: [1],
                backgroundColor: ['#e2e8f0'],
                borderWidth: 0
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'bottom',
                  labels: {
                    font: { family: 'Jost, sans-serif', size: 11 },
                    color: '#8c857b'
                  }
                },
                tooltip: { enabled: false }
              },
              cutout: '70%'
            }
          });
        } else {
          new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
              labels: categoryLabels,
              datasets: [{
                data: categoryData,
                backgroundColor: [
                  '#1b3a4b', // Navy
                  '#c9962f', // Gold
                  '#2c7a78', // Teal
                  '#b45309', // Amber
                  '#991b1b', // Burgundy
                  '#64748b'  // Slate
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'bottom',
                  labels: {
                    boxWidth: window.innerWidth < 768 ? 7 : 10,
                    padding: window.innerWidth < 768 ? 5 : 10,
                    font: {
                      family: 'Jost, sans-serif',
                      size: window.innerWidth < 768 ? 9 : 10.5
                    },
                    color: '#5c564d'
                  }
                },
                tooltip: {
                  backgroundColor: '#1b3a4b',
                  titleColor: '#ffffff',
                  bodyColor: '#f7f2e9',
                  callbacks: {
                    label: function (context) {
                      const value = context.parsed;
                      return ' ' + context.label + ': ৳' + Number(value).toLocaleString();
                    }
                  }
                }
              },
              cutout: '68%'
            }
          });
        }
      }

    });
  </script>

@endsection
