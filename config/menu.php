<?php

return [

    [
        'title' => 'Dashboard',
        'icon' => 'house',
        'route' => 'dashboard',
        'children' => [],
    ],

    [
        'title' => 'Penjualan',
        'icon' => 'shopping-cart',
        'children' => [

            [
                'title'=>'Pelanggan',
                'route'=>'sales.customers.index'
            ],

            [
                'title'=>'Penawaran',
                'route'=>'sales.quotation.index'
            ],

            [
                'title'=>'Pesanan',
                'route'=>'sales.order.index'
            ],

            [
                'title'=>'Surat Jalan',
                'route'=>'sales.delivery.index'
            ],

            [
                'title'=>'Faktur',
                'route'=>'sales.invoice.index'
            ],

            [
                'title'=>'Retur',
                'route'=>'sales.return.index'
            ],

            [
                'title'=>'Pembayaran',
                'route'=>'sales.payment.index'
            ],

        ]

    ],

    [
        'title'=>'Pembelian',
        'icon'=>'truck',
        'children'=>[],
    ],

    [
        'title'=>'Persediaan',
        'icon'=>'boxes',
        'children'=>[],
    ],

    [
        'title'=>'Buku Besar',
        'icon'=>'book-open',
        'children'=>[],
    ],

    [
        'title'=>'Kas & Bank',
        'icon'=>'wallet',
        'children'=>[],
    ],

    [
        'title'=>'Produksi',
        'icon'=>'factory',
        'children'=>[],
    ],

    [
        'title'=>'Aset Tetap',
        'icon'=>'building',
        'children'=>[],
    ],

    [
        'title'=>'Proyek',
        'icon'=>'briefcase',
        'children'=>[],
    ],

    [
        'title'=>'CRM',
        'icon'=>'users',
        'children'=>[],
    ],

    [
        'title'=>'Pajak',
        'icon'=>'receipt',
        'children'=>[],
    ],

    [
        'title'=>'Laporan',
        'icon'=>'chart-column',
        'children'=>[],
    ],

    [
        'title'=>'Pengaturan',
        'icon'=>'settings',
        'children'=>[],
    ],

];