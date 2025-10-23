<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mini Projek UTS') - PWEB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --shopee-orange: #EE4D2D;
            --shopee-light-orange: #FF7B5A;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f0f2f5;
        }
        main {
            flex: 1;
        }
        
        .bg-shopee { 
            background-color: var(--shopee-orange) !important; 
        }
        .text-shopee { 
            color: var(--shopee-orange) !important; 
        }
        .btn-shopee {
            background-color: var(--shopee-orange);
            color: #fff;
            border: none;
        }
        .btn-shopee:hover {
            background-color: #d44124;
            color: #fff;
        }

        .card-product {
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .card-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .card-product-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-product .card-body {
            padding: 0.75rem;
        }
        .card-product-title {
            font-size: 0.9rem;
            font-weight: 500;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 45px;
        }
        .card-product-price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--shopee-orange);
        }
        .card-product-sold {
            font-size: 0.75rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <x-navbar />

    <main class="container my-4">
        @yield('content')
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>