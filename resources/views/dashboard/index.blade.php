@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')

Dashboard

@endsection

@section('content')

@include('partials.breadcrumb')

<h1 class="text-3xl font-bold mb-6">

Dashboard

</h1>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

    <x-dashboard.stat-card
        title="Penjualan"
        :value="$statistics['sales']"/>

    <x-dashboard.stat-card
        title="Pembelian"
        :value="$statistics['purchase']"/>

    <x-dashboard.stat-card
        title="Kas"
        :value="$statistics['cash']"/>

    <x-dashboard.stat-card
        title="Persediaan"
        :value="$statistics['inventory']"/>

</div>

@endsection