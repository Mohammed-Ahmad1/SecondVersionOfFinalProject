<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary position-relative">
            <div class="stat-title">Total Users</div>
            <div class="stat-value" id="totalUsers">2,854</div>
            <div class="text-muted small">Verified: <span id="verifiedUsers">2,450</span></div>
            <i class="fas fa-users stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success position-relative">
            <div class="stat-title">Total Books</div>
            <div class="stat-value" id="totalBooks">5,432</div>
            <div class="text-muted small">Authors: <span id="totalAuthors">1,234</span></div>
            <i class="fas fa-book stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card info position-relative">
            <div class="stat-title">Total Orders</div>
            <div class="stat-value" id="totalOrders">8,921</div>
            <div class="text-muted small">Completed: <span id="completedOrders">7,543</span></div>
            <i class="fas fa-shopping-cart stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning position-relative">
            <div class="stat-title">Total Revenue</div>
            <div class="stat-value">$456.7K</div>
            <div class="text-muted small">Discounts: <span>$23.4K</span></div>
            <i class="fas fa-dollar-sign stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card danger position-relative">
            <div class="stat-title">Pending Orders</div>
            <div class="stat-value" id="pendingOrders">234</div>
            <div class="text-muted small">Canceled: <span id="canceledOrders">145</span></div>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning position-relative">
            <div class="stat-title">Low Stock Books</div>
            <div class="stat-value" id="lowStock">89</div>
            <div class="text-muted small">Out of stock: <span id="outOfStock">12</span></div>
            <i class="fas fa-exclamation-triangle stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success position-relative">
            <div class="stat-title">Active Categories</div>
            <div class="stat-value" id="activeCategories">45</div>
            <div class="text-muted small">Total: 52</div>
            <i class="fas fa-list stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card info position-relative">
            <div class="stat-title">Coupons Used</div>
            <div class="stat-value" id="couponsUsed">1,234</div>
            <div class="text-muted small">Active: 23</div>
            <i class="fas fa-ticket-alt stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="chart-container">
            <div class="chart-header">
                <h5><i class="fas fa-chart-line me-2"></i> Sales Analytics</h5>
                <select class="form-select form-select-sm" style="width: auto;" id="salesPeriod">
                    <option value="7">Last 7 Days</option>
                    <option value="30" selected>Last 30 Days</option>
                    <option value="90">Last 3 Months</option>
                </select>
            </div>
            <canvas id="salesChart"></canvas>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="chart-container">
            <div class="chart-header">
                <h5><i class="fas fa-chart-pie me-2"></i> Order Status</h5>
            </div>
            <canvas id="orderStatusChart"></canvas>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-header">
                <h5><i class="fas fa-chart-bar me-2"></i> Top Selling Books</h5>
            </div>
            <canvas id="topBooksChart"></canvas>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-header">
                <h5><i class="fas fa-chart-bar me-2"></i> Top Categories</h5>
            </div>
            <canvas id="topCategoriesChart"></canvas>
        </div>
    </div>
</div>
@endsection
<script src="{{ asset('assets/js/admin.js') }}"></script>
