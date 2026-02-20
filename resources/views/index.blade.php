<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>E‑Commerce Store</title>
    <style>
        :root {
            --bg: #f7f7f9;
            --card: #ffffff;
            --muted: #6b7280;
            --accent: #0f172a;
            --primary: #0ea5a4
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: var(--bg);
            color: var(--accent);
            -webkit-font-smoothing: antialiased
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px
        }

        /* Navbar */
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 0
        }

        .brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--primary)
        }

        .nav-links {
            display: flex;
            gap: 18px;
            align-items: center
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 600
        }

        .search {
            border: 1px solid #e6e6e9;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fff
        }

        /* Hero */
        .hero {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 28px;
            align-items: center;
            padding: 28px 0
        }

        .hero-title {
            font-size: 2rem;
            line-height: 1.05;
            margin: 0 0 12px
        }

        .hero-sub {
            color: var(--muted);
            margin: 0 0 18px
        }

        .cta {
            display: inline-block;
            padding: 10px 16px;
            background: var(--primary);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700
        }

        .hero-card {
            background: linear-gradient(180deg, #fff, #fbfdfe);
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 6px 18px rgba(13, 18, 20, 0.04)
        }

        /* Products */
        .grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            margin-top: 22px
        }

        .card {
            background: var(--card);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #eef2f6;
            display: flex;
            flex-direction: column
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover
        }

        .card-body {
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1
        }

        .product-title {
            font-weight: 700;
            margin: 0;
            font-size: 1rem
        }

        .product-desc {
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.35
        }

        .product-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto
        }

        .price {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.02rem
        }

        .add-btn {
            background: #0b6b66;
            color: #fff;
            padding: 8px 10px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .category-tag{
            background-color: #15a49d;
            /* border: 1px solid black; */
            width: 150px;
            padding-left: 5px;
            border-radius:.5rem;
            font-weight: bolder;
            color: white
        }
        /* Footer */
        /* footer{margin-top:36px;padding:28px 0;color:var(--muted);font-size:0.9rem;border-top:1px solid #eef2f6} */
        /* Footer */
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

        /* Responsive */
        @media (max-width:880px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-card {
                margin-top: 12px
            }

            .nav-links {
                display: none
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header class="nav">
            <div class="brand">Elm & Oak</div>
            <nav class="nav-links">
                <a href="{{ route('index-page') }}">Home</a>
                {{-- <a href="{{ route('show-page') }}">View Card</a> --}}
                <a href="#">About</a>
                <a href="{{ route('contact-page') }}">Contact</a>
                <input class="search" placeholder="Search products..." aria-label="Search">
            </nav>
        </header>

        <section class="hero">
            <div>
                <h1 class="hero-title">Minimalist design. Quality products.</h1>
                <p class="hero-sub">Curated collection of everyday essentials — crafted with care. Browse our selection
                    of timeless pieces designed for comfort and longevity.</p>
                <a class="cta" href="#products">Shop the Collection</a>
            </div>
            <aside class="hero-card">
                <strong style="display:block;margin-bottom:8px">Free shipping</strong>
                <p style="margin:0;color:var(--muted)">Free shipping on orders over $75. 30‑day returns and friendly
                    support.</p>
            </aside>
        </section>

        <main id="products">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px">
                <h2 style="margin:0">Featured Products</h2>
                <span style="color:var(--muted)">Showing card items</span>
            </div>

            <div class="grid">


                @if ($items->isNotEmpty())


                @foreach ($items as $item)


                <div class="card">
                    <img src="https://picsum.photos/seed/product1/800/600" alt="Product 1">
                    <div class="card-body">
                        <h3 class="product-title">{{ $item -> name  }}</h3>
                        <span class="category-tag">{{ $item -> category }}</span>
                        <span>{{$item -> created_at -> format("D/M/Y")}}</span>
                        <p class="product-desc">{{$item -> description}}</p>
                        <div class="product-meta">
                            <div class="price">${{$item -> price}}</div>
                            <div class="price">ISBN {{$item -> id}}</div>
                            <a href="{{ route("show-page" , $item->id) }}" class="add-btn">Preview</a>
                        </div>
                    </div>
                </div>

                 @endforeach
                @else
                <center>no cards to show</center>


                @endif













                {{-- <div class="card">
                    <img src="https://picsum.photos/seed/product2/800/600" alt="Product 2">
                    <div class="card-body">
                        <h3 class="product-title">Everyday Canvas Tote</h3>
                        <p class="product-desc">Durable cotton canvas tote with a soft inner lining. Ample space for
                            daily essentials and a comfortable shoulder strap.</p>
                        <div class="product-meta">
                            <div class="price">$49</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product3/800/600" alt="Product 3">
                    <div class="card-body">
                        <h3 class="product-title">Classic Ceramic Mug</h3>
                        <p class="product-desc">Hand‑glazed ceramic mug with a comfortable handle. Microwave and
                            dishwasher safe — ideal for morning coffee or evening tea.</p>
                        <div class="product-meta">
                            <div class="price">$22</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product4/800/600" alt="Product 4">
                    <div class="card-body">
                        <h3 class="product-title">Wool Blend Scarf</h3>
                        <p class="product-desc">A lightweight wool blend scarf offering warmth without bulk. Soft finish
                            and clean lines for a refined look.</p>
                        <div class="product-meta">
                            <div class="price">$59</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product5/800/600" alt="Product 5">
                    <div class="card-body">
                        <h3 class="product-title">Oak Serving Board</h3>
                        <p class="product-desc">Hand‑finished oak board for serving and prep. Natural grain and
                            food‑safe oil finish make it both practical and beautiful.</p>
                        <div class="product-meta">
                            <div class="price">$68</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product6/800/600" alt="Product 6">
                    <div class="card-body">
                        <h3 class="product-title">Minimal Watch Strap</h3>
                        <p class="product-desc">Premium leather strap with stainless hardware. Clean stitching and
                            tapered profile for versatile styling.</p>
                        <div class="product-meta">
                            <div class="price">$34</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product7/800/600" alt="Product 7">
                    <div class="card-body">
                        <h3 class="product-title">Organic Cotton Tee</h3>
                        <p class="product-desc">Soft organic cotton tee with a tailored cut. Breathable fabric and
                            sustainable production for everyday comfort.</p>
                        <div class="product-meta">
                            <div class="price">$29</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product8/800/600" alt="Product 8">
                    <div class="card-body">
                        <h3 class="product-title">Desk Notebook</h3>
                        <p class="product-desc">Bound notebook with heavy‑weight paper and a durable cover. Lay‑flat
                            pages make it ideal for notes and sketches.</p>
                        <div class="product-meta">
                            <div class="price">$18</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product9/800/600" alt="Product 9">
                    <div class="card-body">
                        <h3 class="product-title">Cotton Throw Blanket</h3>
                        <p class="product-desc">Lightweight cotton throw with subtle texture. A versatile layer for
                            sofa or bed that stays soft after many washes.</p>
                        <div class="product-meta">
                            <div class="price">$89</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product10/800/600" alt="Product 10">
                    <div class="card-body">
                        <h3 class="product-title">Bamboo Utensil Set</h3>
                        <p class="product-desc">Sustainable bamboo utensils for everyday meals. Compact, lightweight,
                            and naturally anti‑bacterial.</p>
                        <div class="product-meta">
                            <div class="price">$24</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product11/800/600" alt="Product 11">
                    <div class="card-body">
                        <h3 class="product-title">Stoneware Planter</h3>
                        <p class="product-desc">Simple stoneware planter with drainage hole. Neutral glaze complements
                            a range of interior styles.</p>
                        <div class="product-meta">
                            <div class="price">$42</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <img src="https://picsum.photos/seed/product12/800/600" alt="Product 12">
                    <div class="card-body">
                        <h3 class="product-title">Travel Dopp Kit</h3>
                        <p class="product-desc">Compact travel pouch with water‑resistant lining. Multiple pockets keep
                            essentials organized on the go.</p>
                        <div class="product-meta">
                            <div class="price">$54</div>
                            <button class="add-btn">Add</button>
                        </div>
                    </div>
                </div>--}}
            </div>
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
