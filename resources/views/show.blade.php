<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Product</title>
	<style>
		:root{--bg:#f7f7f9;--card:#ffffff;--muted:#6b7280;--accent:#0f172a;--primary:#0ea5a4}
		html,body{height:100%}
		body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial; background:var(--bg);color:var(--accent);-webkit-font-smoothing:antialiased}
		.container{max-width:1000px;margin:0 auto;padding:32px}
		.nav{display:flex;align-items:center;justify-content:space-between;padding:18px 0}
		.brand{font-weight:700;font-size:1.15rem;color:var(--primary)}
		.nav-links{display:flex;gap:18px;align-items:center}
		.nav-links a{color:var(--muted);text-decoration:none;font-weight:600}
		.search{border:1px solid #e6e6e9;padding:8px 12px;border-radius:8px;background:#fff}
		.product-wrap{display:grid;grid-template-columns:1fr 420px;gap:28px;align-items:start;padding:28px 0}
		.card{background:var(--card);border-radius:10px;overflow:hidden;border:1px solid #eef2f6}
		.media img{width:100%;height:520px;object-fit:cover}
		.card-body{padding:18px}
		.product-title{font-weight:800;font-size:1.4rem;margin:0 0 8px}
		.product-desc{color:var(--muted);line-height:1.5}
		.price{font-weight:900;color:var(--primary);font-size:1.25rem;margin-top:12px}
		.actions{display:flex;gap:12px;align-items:center;margin-top:16px}
		.add-btn{background:#0b6b66;color:#fff;padding:10px 14px;border-radius:8px;border:none;font-weight:700;cursor:pointer}
		.qty{width:78px;padding:8px;border-radius:8px;border:1px solid #e6e6e9}
		aside.side-card{background:linear-gradient(180deg,#fff,#fbfdfe);border-radius:12px;padding:18px;box-shadow:0 6px 18px rgba(13,18,20,0.04);border:1px solid #eef2f6}
		/* footer{margin-top:36px;padding:28px 0;color:var(--muted);font-size:0.9rem;border-top:1px solid #eef2f6} */

          footer {
            background: #0b6b66;
            color: rgba(255, 255, 255, 0.9);
            padding: 48px 36px;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            margin-top: 40px
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 22px
        }

        .footer-grid h4 {
            margin: 0 0 12px;
            font-size: 15px
        }

        .footer-grid a {
            display: block;
            color: rgba(255, 255, 255, 0.8);
            margin: 7px 0;
            font-size: 14px
        }

        .small {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6)
        }
		@media (max-width:880px){.product-wrap{grid-template-columns:1fr}.nav-links{display:none}.media img{height:360px}}
	</style>
</head>
<body>
	<div class="container">
		<header class="nav">
			<div class="brand">Elm & Oak</div>
			<nav class="nav-links">
				<a href="/">Home</a>
				<a href="/">Shop</a>
				<a href="#">About</a>
				<a href="{{ route("contact-page") }}">Contact</a>
				<input class="search" placeholder="Search products..." aria-label="Search">
			</nav>
		</header>

		<main class="product-wrap">
            {{-- @dd($product_specified) --}}
			<div class="card">
				<div class="media">
					<img src="{{ $product->image ?? 'https://picsum.photos/seed/product1/1200/900' }}" alt="{{ $product->name ?? 'Product image' }}">
				</div>
				<div class="card-body">
					<h1 class="product-title">{{ $product_specified -> name}}</h1>
					<h1 class="product-title">Owner : "{{ $product_specified -> seller_name}} "</h1>
					<p class="product-desc">{{ $product_specified-> description  }}</p>
					<div class="price">${{ $product_specified -> price  }}</div>
					<div class="price"> ISBN : {{ $product_specified -> id  }}</div>
					<div class="actions">
						<label style="display:flex;flex-direction:column;font-weight:600;color:var(--muted);font-size:0.85rem">
							Quantity
							<input class="qty" type="number" min="1" value="1" aria-label="Quantity">
						</label>
						<button class="add-btn">Add to cart</button>
						<a href="{{ route("index-page") }}" style="color:var(--muted);text-decoration:none;font-weight:600">← Back to shop</a>
					</div>
				</div>
			</div>

			<aside class="side-card">
				<strong style="display:block;margin-bottom:8px">Shipping & returns</strong>
				<p style="margin:0;color:var(--muted)">Free shipping over $75. Easy 30‑day returns. Orders are processed within 1–2 business days.</p>
			</aside>
		</main>

		 <footer>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap">
                <div style="max-width:320px">
                    <div style="font-weight:700;font-size:18px">Ecommerce Store</div>
                    <div class="small" style="margin-top:8px">A minimal collection of everyday essentials. Thoughtful
                        design, honest prices, and careful curation.</div>
                </div>

                <div class="footer-grid" style="flex:1">
                    <div>
                        <h4>Shop</h4>
                        <a>All Products</a>
                        <a>New Arrivals</a>
                        <a>Best Sellers</a>
                        <a>Gift Cards</a>
                    </div>
                    <div>
                        <h4>About</h4>
                        <a>Our Story</a>
                        <a>Materials</a>
                        <a>Careers</a>
                    </div>
                    <div>
                        <h4>Support</h4>
                        <a>Help Center</a>
                        <a>Shipping</a>
                        <a>Returns</a>
                    </div>
                    <div>
                        <h4>Contact</h4>
                        <a>hello@ecommercestore.example</a>
                        <a>Instagram</a>
                        <a>Twitter</a>
                    </div>
                </div>
            </div>
            <div
                style="border-top:1px solid rgba(255,255,255,0.06);margin-top:28px;padding-top:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap">
                <div class="small">© 2026 Ecommerce Store — All rights reserved</div>
                <div style="display:flex;gap:12px;align-items:center">
                    <div class="small">Privacy</div>
                    <div class="small">Terms</div>
                </div>
            </div>
        </footer>
	</div>
</body>
</html>

