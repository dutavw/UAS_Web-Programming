<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan | Rasa Nusantara</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background:#f7f6f2;
        }
        header{
            background:#ffffff;
            padding:20px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }
        header h1{
            color:#2f5d2f;
            font-family: 'Playfair Display', serif;
        }
        nav a{
            margin:0 15px;
            text-decoration:none;
            color:#333;
            font-weight:500;
        }
        .btn-primary{
            background:#2f5d2f;
            color:#fff;
            padding:10px 18px;
            border-radius:8px;
            text-decoration:none;
        }

        .container{
            display:flex;
            gap:30px;
            padding:40px 60px;
        }

        .menu-area{flex:2;}
        .cart-area{
            flex:1;
            background:#fff;
            padding:25px;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
            height:fit-content;
            position:sticky;
            top:30px;
        }

        h2{
            color:#2f5d2f;
            margin-bottom:20px;
        }

        .menu-card{
            display:flex;
            justify-content:space-between;
            background:#fff;
            padding:18px;
            border-radius:12px;
            margin-bottom:15px;
            transition:.25s;
        }
        .menu-card:hover{transform:translateY(-3px);}
        .menu-card p{margin:5px 0;font-size:14px;color:#555;}
        .price{font-weight:600;}

        .qty-btn{
            background:#2f5d2f;
            color:white;
            border:none;
            width:36px;
            height:36px;
            border-radius:50%;
            cursor:pointer;
        }

        .cart-item{
            display:flex;
            justify-content:space-between;
            margin-bottom:10px;
        }

        .total{
            font-size:18px;
            font-weight:700;
            margin-top:20px;
        }

        .btn-order{
            width:100%;
            margin-top:20px;
            padding:14px;
            background:#2f5d2f;
            color:#fff;
            border:none;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
        }

        /* POPUP */
        .popup-overlay{
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.55);
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:99999;
        }

        .popup-box{
            background:#ffffff;
            width:420px;
            max-width:92%;
            padding:30px 28px;
            border-radius:18px;
            box-shadow:0 25px 60px rgba(0,0,0,.25);
            font-family:system-ui, sans-serif;
        }

        .popup-header{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:20px;
        }

        .popup-icon{
            font-size:28px;
        }

        .popup-header h2{
            font-size:22px;
            font-weight:700;
            color:#355f2e;
        }

        .popup-items{
            margin-bottom:14px;
        }

        .popup-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:6px 0;
            font-size:15px;
        }

        .item-name{
            color:#222;
        }

        .item-name small{
            color:#666;
        }

        .item-price{
            font-weight:600;
        }

        .popup-divider{
            height:1px;
            background:#e5e7eb;
            margin:14px 0;
        }

        .popup-total{
            display:flex;
            justify-content:space-between;
            font-size:17px;
            font-weight:700;
            margin-bottom:22px;
        }

        /* 🔥 TOMBOL DIPERTAHANKAN STYLE-NYA */
        .popup-close{
            display:flex;
            align-items:center;
            justify-content:center;

            width:100%;
            height:52px;              /* 🔥 KUNCI UTAMA */
            min-height:52px;          /* 🔥 OVERRIDE GLOBAL */
            padding:0 !important;     /* 🔥 HILANGKAN PADDING GLOBAL */

            background:#3f5f2f;
            color:#fff;
            text-decoration:none;

            border-radius:14px;
            font-size:16px;
            font-weight:600;
            line-height:1;            /* 🔥 STOP LINE-HEIGHT BESAR */

            transition:background .2s ease;
        }

        .popup-close:hover{
            background:#2f4a24;
        }
    </style>
</head>
<body>

<header>
    <h1>Rasa Nusantara</h1>
    <nav>
        <a href="/">Beranda</a>
        <!-- <a href="/menu">Menu</a> -->
        <a href="/pesan" class="btn-primary">Pesan Sekarang</a>
    </nav>
</header>

<div class="container">

    <!-- MENU -->
    <div class="menu-area">

        <h2>🍽 Menu Makanan</h2>
        @foreach($makanan as $m)
        <div class="menu-card">
            <div>
                <strong>{{ $m->name }}</strong>
                <p>{{ $m->description }}</p>
                <div class="price">Rp {{ number_format($m->price) }}</div>
            </div>
            <button class="qty-btn"
                onclick="addItem({{ $m->id }},'{{ $m->name }}',{{ $m->price }})">+</button>
        </div>
        @endforeach

        <h2 style="margin-top:40px;">🥤 Menu Minuman</h2>
        @foreach($minuman as $m)
        <div class="menu-card">
            <div>
                <strong>{{ $m->name }}</strong>
                <p>{{ $m->description }}</p>
                <div class="price">Rp {{ number_format($m->price) }}</div>
            </div>
            <button class="qty-btn"
                onclick="addItem({{ $m->id }},'{{ $m->name }}',{{ $m->price }})">+</button>
        </div>
        @endforeach

    </div>

    <!-- CART -->
    <div class="cart-area">
        <h2>🛒 Pesanan</h2>

        <form method="POST" action="{{ route('order.store') }}">
            @csrf

            <div id="cart-items"></div>

            <div class="total">
                Total: Rp <span id="total">0</span>
            </div>

            <input type="hidden" name="total" id="totalInput">

            <button class="btn-order">
                Proses Pemesanan
            </button>
        </form>
    </div>
</div>

<script>
let cart = {};
let total = 0;

function addItem(id, name, price) {
    if (!cart[id]) {
        cart[id] = {
            menu_id: id,
            name: name,
            quantity: 1,
            price: price
        };
    } else {
        cart[id].quantity++;
    }
    renderCart();
}

function removeItem(id) {
    delete cart[id];
    renderCart();
}

function decreaseItem(id) {
    if (cart[id].quantity > 1) {
        cart[id].quantity--;
    } else {
        delete cart[id];
    }
    renderCart();
}

function renderCart() {
    let html = '';
    total = 0;

    for (let id in cart) {
        let item = cart[id];
        let subtotal = item.quantity * item.price;
        total += subtotal;

        html += `
        <div class="cart-item">
            <div>
                <strong>${item.name}</strong><br>
                <small>Rp ${item.price.toLocaleString()}</small>
            </div>

            <div style="display:flex;gap:6px;align-items:center;">
                <button type="button" onclick="decreaseItem(${id})">-</button>
                <span>${item.quantity}</span>
                <button type="button" onclick="addItem(${id}, '${item.name}', ${item.price})">+</button>
                <button type="button" onclick="removeItem(${id})" style="color:red;">✖</button>
            </div>

            <input type="hidden" name="items[]"
            value='{"menu_id":${item.menu_id},"quantity":${item.quantity},"price":${item.price}}'>
        </div>`;
    }

    document.getElementById('cart-items').innerHTML = html;
    document.getElementById('total').innerText = total.toLocaleString();
    document.getElementById('totalInput').value = total;

function closeModal(){
    window.location.href = "/";
}
}
</script>

@if(session('order_success'))
<div class="popup-overlay">
    <div class="popup-box">

        <div class="popup-header">
            <span class="popup-icon">✅</span>
            <h2> Pemesanan Berhasil</h2>
        </div>

        <div class="popup-items">
            @foreach(session('order_items') as $item)
                <div class="popup-item">
                    <span class="item-name">
                        {{ $item['name'] }} <small>(x{{ $item['quantity'] }})</small>
                    </span>
                    <span class="item-price">
                        Rp {{ number_format($item['price'] * $item['quantity']) }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="popup-divider"></div>

        <div class="popup-total">
            <span>Total</span>
            <span>Rp {{ number_format(session('order_total')) }}</span>
        </div>

        <!-- TOMBOL TETAP MODEL SEKARANG -->
        <a href="{{ url('/') }}" class="popup-close">
            Tutup & Kembali ke Beranda
        </a>

    </div>
</div>
@endif

</body>
</html>
