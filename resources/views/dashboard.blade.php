@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

    <div class="mx-auto max-w-7xl space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z" />
                    </svg>
                </div>

                <div>
                    <h1 class="text-xl font-bold tracking-tight text-gray-900">
                        Business Overview
                    </h1>

                    <p class="text-sm text-gray-500">
                        Monitor your business performance and activities.
                    </p>
                </div>

            </div>

        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <!-- Total Products -->
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Total Products
                    </p>

                    <div class="rounded-lg bg-indigo-50 p-2 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                </div>

                <h2 class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($totalProducts) }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Products in your inventory
                </p>

            </div>

            <!-- Total Customers -->
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Total Customers
                    </p>

                    <div class="rounded-lg bg-blue-50 p-2 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M17 20h5v-2a3 3 0 00-5.5-1.7M17 20H7m10 0v-2c0-.7-.1-1.3-.4-1.8M7 20H2v-2a3 3 0 015.5-1.7M7 20v-2c0-.7.1-1.3.4-1.8m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>

                </div>

                <h2 class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($totalCustomers) }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Registered business customers
                </p>

            </div>

            <!-- Total Orders -->
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <p class="text-sm font-medium text-gray-500">
                        Total Orders
                    </p>

                    <div class="rounded-lg bg-amber-50 p-2 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6" />
                        </svg>
                    </div>

                </div>

                <h2 class="mt-4 text-3xl font-bold text-gray-900">
                    {{ number_format($totalOrders) }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Total orders recorded
                </p>

            </div>

        </div>

        <!-- Account Information -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-5 py-4">

                <h2 class="text-base font-semibold text-gray-900">
                    Account Information
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Your registered account details.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">

                <!-- Full Name -->
                <div>

                    <p class="text-sm font-medium text-gray-500">
                        Full Name
                    </p>

                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ auth()->user()->name }}
                    </p>

                </div>

                <!-- Email Address -->
                <div>

                    <p class="text-sm font-medium text-gray-500">
                        Email Address
                    </p>

                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ auth()->user()->email }}
                    </p>

                </div>

                <!-- Account Role -->
                <div>

                    <p class="text-sm font-medium text-gray-500">
                        Account Role
                    </p>

                    <span
                        class="mt-1 inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold capitalize text-indigo-700">
                        {{ auth()->user()->role }}
                    </span>

                </div>

            </div>

        </div>

    </div>

@endsection
