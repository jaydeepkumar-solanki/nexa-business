@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')

    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            Business Overview
        </h1>

        <p class="mt-2 text-gray-500">
            Manage your business activities from one place.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Products
            </p>

            <h2 class="mt-3 text-3xl font-bold text-gray-900">
                0
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Products in your inventory
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Customers
            </p>

            <h2 class="mt-3 text-3xl font-bold text-gray-900">
                0
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Registered business customers
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Orders
            </p>

            <h2 class="mt-3 text-3xl font-bold text-gray-900">
                0
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Orders processed
            </p>
        </div>

    </div>

    <!-- Account Information -->
    <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Account Information
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Full Name</p>

                <p class="mt-1 font-medium text-gray-900">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email Address</p>

                <p class="mt-1 font-medium text-gray-900">
                    {{ auth()->user()->email }}
                </p>
            </div>

        </div>

    </div>

@endsection
