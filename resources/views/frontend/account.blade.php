<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Manage your Vasuh Jewels profile, orders and wishlist.">
    <title>My Account | Vasuh Jewels</title>
    <link rel="icon" type="image/png" href="{{ asset('frontend/images/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('frontend/images/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/images/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('frontend/images/site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css?v=collection-3d-3') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/my-account.min.css') }}">
</head>
<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main class="account-page">
        <section class="container">
            <div class="account-container">
                <div class="account-page-heading">
                    <div>
                        <span class="account-eyebrow">YOUR VASUH EXPERIENCE</span>
                        <h1>My Account</h1>
                        <p>Manage your profile, orders and everything you love.</p>
                    </div>
                    <div class="account-member-note"><span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span><span>Made for moments that matter.</span></div>
                </div>

                <div class="account-layout">
                    <aside class="account-sidebar">
                        <div class="account-user-card">
                            @if (filled($customer->profile_photo_path))
                                <img class="account-avatar account-avatar-image" src="{{ asset('storage/'.$customer->profile_photo_path) }}" alt="{{ $customer->name }} profile picture">
                            @else
                                <div class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($customer->name ?: 'C', 0, 1)) }}</div>
                            @endif
                            <div class="account-user-copy">
                                <span class="account-welcome">WELCOME BACK</span>
                                <strong>{{ $customer->name }}</strong>
                                <small>{{ $customer->email && !str_ends_with($customer->email, '@placeholder.invalid') ? $customer->email : 'Add your email in profile' }}</small>
                            </div>
                        </div>
                        <nav class="account-menu" aria-label="Account navigation">
                            <button class="account-menu-link is-active" type="button" data-account-tab="overview" aria-current="page"><span class="material-symbols-outlined" aria-hidden="true">grid_view</span><span>Overview</span></button>
                            <button class="account-menu-link" type="button" data-account-tab="orders"><span class="material-symbols-outlined" aria-hidden="true">package_2</span><span>My Orders</span><span class="account-menu-count">{{ $orders->count() }}</span></button>
                            <button class="account-menu-link" type="button" data-account-tab="profile"><span class="material-symbols-outlined" aria-hidden="true">person</span><span>My Profile</span></button>
                            <button class="account-menu-link" type="button" data-account-tab="addresses"><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span>My Addresses</span><span class="account-menu-count">{{ $addresses->count() }}</span></button>
                            <button class="account-menu-link" type="button" data-account-tab="wishlist"><span class="material-symbols-outlined" aria-hidden="true">favorite</span><span>My Wishlist</span><span class="account-menu-count">{{ $wishlistItems }}</span></button>
                            <div class="account-menu-divider"></div>
                            <form method="POST" action="{{ route('customer.logout') }}">
                                @csrf
                                <button class="account-menu-link account-logout" type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span><span>Logout</span></button>
                            </form>
                        </nav>
                        <div class="account-sidebar-help"><span class="material-symbols-outlined" aria-hidden="true">support_agent</span><div><strong>Need a little help?</strong><a href="mailto:vasuhJewelscrafts@gmail.com">Contact our team</a></div></div>
                    </aside>

                    <div class="account-content">
                        <section class="account-panel is-active" data-account-panel="overview">
                            <div class="account-panel-heading">
                                <div><span class="account-eyebrow">YOUR PERSONAL SPACE</span><h2>Hello, {{ $customer->name }}!</h2><p>Here’s a little overview of your Vasuh account.</p></div>
                                <span class="account-date-label"><span class="material-symbols-outlined" aria-hidden="true">calendar_today</span> Account overview</span>
                            </div>
                            <div class="account-stat-grid">
                                <article class="account-stat-card"><span class="account-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span></span><span class="account-stat-label">Total Orders</span><strong>{{ $orders->count() }}</strong><small>Orders placed with us</small></article>
                                <article class="account-stat-card"><span class="account-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span></span><span class="account-stat-label">In Progress</span><strong>{{ $inProgressOrders }}</strong><small>Orders on their way</small></article>
                                <article class="account-stat-card"><span class="account-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">favorite</span></span><span class="account-stat-label">Wishlist Items</span><strong>{{ $wishlistItems }}</strong><small>Your saved favourites</small></article>
                                <article class="account-stat-card"><span class="account-stat-icon"><span class="material-symbols-outlined" aria-hidden="true">monetization_on</span></span><span class="account-stat-label">APP Coins</span><strong>{{ number_format((int) $customer->gehna_coins) }}</strong><small>Your available coin balance</small></article>
                            </div>
                            <div class="account-section-card">
                                <div class="account-section-heading"><div><h3>Recent Orders</h3><p>A look at your latest purchases.</p></div><button class="account-text-button" type="button" data-go-tab="orders">View all orders <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button></div>
                                <div class="account-order-list">
                                    @forelse ($recentOrders as $order)
                                        @include('frontend.partials.account-order-row', ['order' => $order, 'compact' => true])
                                    @empty
                                        <p class="account-empty-state">You have no orders yet. <a href="{{ route('customer.shop') }}">Explore the collection</a>.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div class="account-bottom-grid">
                                <div class="account-section-card account-profile-summary">
                                    <div class="account-section-heading"><div><h3>Personal Details</h3><p>Your account information.</p></div><button class="account-icon-button" type="button" data-go-tab="profile" aria-label="Edit profile"><span class="material-symbols-outlined" aria-hidden="true">edit</span></button></div>
                                    <div class="account-detail-line"><span>Full Name</span><strong>{{ $customer->name }}</strong></div>
                                    <div class="account-detail-line"><span>Email Address</span><strong>{{ $customer->email && !str_ends_with($customer->email, '@placeholder.invalid') ? $customer->email : 'Not provided' }}</strong></div>
                                    <div class="account-detail-line"><span>Phone Number</span><strong>{{ $customer->phone ?: 'Not provided' }}</strong></div>
                                </div>
                                <div class="account-section-card account-address-summary">
                                    <div class="account-section-heading"><div><h3>Recent Delivery Address</h3><p>From your latest order.</p></div><button class="account-icon-button" type="button" data-go-tab="addresses" aria-label="View addresses"><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button></div>
                                    @if ($addresses->isNotEmpty())
                                        @php($address = $addresses->first())
                                        <strong>{{ $customer->name }}</strong>
                                        <p>{{ collect([$address['line1'] ?? null, $address['line2'] ?? null, $address['city'] ?? null, $address['state'] ?? null, $address['postal_code'] ?? null])->filter()->join(', ') }}</p>
                                        <span class="account-default-label">RECENT ADDRESS</span>
                                    @else
                                        <p>No delivery address yet. Your address will appear here after your first order.</p>
                                        <a href="{{ route('customer.shop') }}">Start shopping</a>
                                    @endif
                                </div>
                            </div>
                        </section>

                        <section class="account-panel" data-account-panel="orders">
                            <div class="account-panel-heading"><div><span class="account-eyebrow">YOUR PURCHASES</span><h2>My Orders</h2><p>Track and revisit all your jewellery purchases.</p></div></div>
                            <div class="account-filter-row"><span data-order-count>{{ $orders->count() }} {{ \Illuminate\Support\Str::plural('order', $orders->count()) }}</span><select aria-label="Filter orders" data-order-filter><option value="all">All Orders</option><option value="progress">In Progress</option><option value="delivered">Delivered</option><option value="cancelled">Cancelled</option></select></div>
                            <div class="account-section-card"><div class="account-order-list account-all-orders">
                                @forelse ($orders as $order)
                                    @include('frontend.partials.account-order-row', ['order' => $order, 'compact' => false])
                                @empty
                                    <p class="account-empty-state">You have no orders yet. <a href="{{ route('customer.shop') }}">Shop the collection</a>.</p>
                                @endforelse
                            </div></div>
                        </section>

                        <section class="account-panel" data-account-panel="profile">
                            <div class="account-panel-heading"><div><span class="account-eyebrow">ABOUT YOU</span><h2>My Profile</h2><p>Keep your personal details up to date.</p></div></div>
                            <div class="account-section-card">
                                <div class="account-form-heading">
                                    @if (filled($customer->profile_photo_path))
                                        <img class="account-avatar account-avatar-large account-avatar-image" src="{{ asset('storage/'.$customer->profile_photo_path) }}" alt="{{ $customer->name }} profile picture">
                                    @else
                                        <div class="account-avatar account-avatar-large" aria-hidden="true">{{ mb_strtoupper(mb_substr($customer->name ?: 'C', 0, 1)) }}</div>
                                    @endif
                                    <div><h3>Personal Information</h3><p>Your details help us make your shopping experience better.</p></div>
                                </div>
                                @if (session('profile_notice'))<p class="account-address-notice" role="alert">{{ session('profile_notice') }}</p>@endif
                                @if (session('success'))<p class="account-address-notice" role="status">{{ session('success') }}</p>@endif
                                @if ($errors->has('profile_photo'))<div class="account-address-errors" role="alert"><ul>@foreach ($errors->get('profile_photo') as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                                <form class="account-photo-form" method="POST" action="{{ route('customer.account.profile-photo') }}" enctype="multipart/form-data">
                                    @csrf
                                    <label for="account-profile-photo">Profile picture</label>
                                    <input id="account-profile-photo" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" required>
                                    <small>Choose a JPG, PNG, or WebP image up to 4 MB.</small>
                                    <button class="account-primary-button" type="submit">Upload photo</button>
                                </form>
                                <form class="account-form" id="account-profile-form" method="POST" action="{{ route('api.customer.me.update') }}">
                                    @csrf
                                    @method('PATCH')
                                    <label>Full Name<input type="text" name="name" value="{{ $customer->name }}" maxlength="255" required autocomplete="name"></label>
                                    <label>Email Address<input type="email" name="email" value="{{ $customer->email && !str_ends_with($customer->email, '@placeholder.invalid') ? $customer->email : '' }}" maxlength="255" placeholder="Enter your email" autocomplete="email" required></label>
                                    <label>Mobile Number<input type="tel" value="{{ $customer->phone ?: 'Not provided' }}" readonly aria-describedby="account-phone-note"></label>
                                    <label>Country<input type="text" name="country" value="{{ $customer->country }}" maxlength="100" placeholder="Enter your country" autocomplete="country-name"></label>
                                    <small id="account-phone-note" class="account-phone-note">Your verified phone number can’t be changed here.</small>
                                    <div class="account-form-actions"><button class="account-primary-button" type="submit">Save Changes</button><button class="account-cancel-button" type="reset">Reset</button></div>
                                </form>
                            </div>
                        </section>

                        <section class="account-panel" data-account-panel="addresses">
                            <div class="account-panel-heading"><div><span class="account-eyebrow">DELIVERY DETAILS</span><h2>My Addresses</h2><p>Save up to 6 addresses and choose your primary delivery address.</p></div><span class="account-address-count">{{ $addresses->count() }} / 6 saved</span></div>
                            @if (session('success'))<p class="account-address-notice" role="status">{{ session('success') }}</p>@endif
                            @if ($errors->any())<div class="account-address-errors" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                            @if ($addresses->count() < 6)
                                <details class="account-address-editor" id="add-address-form" @if ($errors->any()) open @endif>
                                    <summary><span class="material-symbols-outlined" aria-hidden="true">add_location_alt</span>Add a new address</summary>
                                    <form method="POST" action="{{ route('customer.addresses.store') }}" class="account-form account-address-form">
                                        @csrf
                                        <label>Address label<input name="label" maxlength="80" value="{{ old('label', 'Home') }}" required placeholder="Home, Work"></label>
                                        <label>Phone<input name="phone" type="tel" maxlength="32" value="{{ old('phone', $customer->phone) }}" required></label>
                                        <label class="account-form-wide">Address line 1<input name="line1" maxlength="255" value="{{ old('line1') }}" required autocomplete="address-line1"></label>
                                        <label class="account-form-wide">Address line 2<input name="line2" maxlength="255" value="{{ old('line2') }}" autocomplete="address-line2"></label>
                                        <label>City<input name="city" maxlength="120" value="{{ old('city') }}" required autocomplete="address-level2"></label>
                                        <label>State<input name="state" maxlength="120" value="{{ old('state') }}" required autocomplete="address-level1"></label>
                                        <label>Postal code<input name="postal_code" maxlength="20" value="{{ old('postal_code') }}" required autocomplete="postal-code"></label>
                                        @if ($addresses->isNotEmpty())<label class="account-address-primary-check"><input type="checkbox" name="is_primary" value="1"> Make this my primary address</label>@endif
                                        <div class="account-form-actions"><button class="account-primary-button" type="submit">Save address</button></div>
                                    </form>
                                </details>
                            @else
                                <p class="account-address-limit">You’ve reached the 6-address limit. Delete an address before adding another.</p>
                            @endif
                            <div class="account-address-grid">
                                @forelse ($addresses as $address)
                                    <article class="account-section-card account-address-card">
                                        <div class="account-address-card-top"><span class="account-address-type"><span class="material-symbols-outlined" aria-hidden="true">location_on</span> {{ strtoupper($address['label']) }}</span>@if ($address['is_primary'])<span class="account-default-label">PRIMARY</span>@endif</div>
                                        <h3>{{ $customer->name }}</h3>
                                        <p>{{ collect([$address['line1'] ?? null, $address['line2'] ?? null, $address['city'] ?? null, $address['state'] ?? null, $address['postal_code'] ?? null])->filter()->join(', ') }}</p>
                                        @if (filled($address['phone'] ?? null))<p>{{ $address['phone'] }}</p>@endif
                                        <div class="account-address-actions">
                                            @unless ($address['is_primary'])<form method="POST" action="{{ route('customer.addresses.primary', $address['id']) }}">@csrf<button type="submit">Set as primary</button></form>@endunless
                                            <details class="account-address-edit" @if ($errors->any()) open @endif><summary>Edit</summary>
                                                <form method="POST" action="{{ route('customer.addresses.update', $address['id']) }}" class="account-form account-address-form">
                                                    @csrf @method('PUT')
                                                    <label>Address label<input name="label" maxlength="80" value="{{ $address['label'] }}" required></label>
                                                    <label>Phone<input name="phone" type="tel" maxlength="32" value="{{ $address['phone'] }}" required></label>
                                                    <label class="account-form-wide">Address line 1<input name="line1" maxlength="255" value="{{ $address['line1'] }}" required></label>
                                                    <label class="account-form-wide">Address line 2<input name="line2" maxlength="255" value="{{ $address['line2'] }}"></label>
                                                    <label>City<input name="city" maxlength="120" value="{{ $address['city'] }}" required></label>
                                                    <label>State<input name="state" maxlength="120" value="{{ $address['state'] }}" required></label>
                                                    <label>Postal code<input name="postal_code" maxlength="20" value="{{ $address['postal_code'] }}" required></label>
                                                    @unless ($address['is_primary'])<label class="account-address-primary-check"><input type="checkbox" name="is_primary" value="1"> Make this my primary address</label>@endunless
                                                    <div class="account-form-actions"><button class="account-primary-button" type="submit">Save changes</button></div>
                                                </form>
                                            </details>
                                            <form method="POST" action="{{ route('customer.addresses.destroy', $address['id']) }}" onsubmit="return confirm('Delete this saved address?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                                        </div>
                                    </article>
                                @empty
                                    <p class="account-empty-state">You don’t have any saved addresses yet. Add an address above to get started.</p>
                                @endforelse
                            </div>
                        </section>

                        <section class="account-panel" data-account-panel="wishlist">
                            <div class="account-panel-heading"><div><span class="account-eyebrow">SAVED WITH LOVE</span><h2>My Wishlist</h2><p>Your favourite pieces, all in one place.</p></div></div>
                            <div class="account-wishlist-grid">
                                @forelse ($wishlistProducts as $product)
                                    <article class="account-wishlist-card">
                                        <div class="account-wishlist-image">
                                            <a href="{{ route('customer.product', $product->publicSlug()) }}">
                                                <img src="{{ $product->primary_image ? asset('storage/' . $product->primary_image) : asset('frontend/images/category/view-all-categorie.webp') }}" alt="{{ $product->image_alt_text ?: $product->name }}" loading="lazy">
                                            </a>
                                            <form method="POST" action="{{ route('customer.wishlist.remove', $product) }}">@csrf @method('DELETE')<button type="submit" aria-label="Remove {{ $product->name }} from wishlist"><span class="material-symbols-outlined" aria-hidden="true">close</span></button></form>
                                        </div>
                                        <div class="account-wishlist-info"><h3><a href="{{ route('customer.product', $product->publicSlug()) }}">{{ $product->name }}</a></h3><strong>₹{{ number_format((float) ($product->sale_price ?? $product->regular_price), 2) }}</strong><form method="POST" action="{{ route('customer.cart.add') }}">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1"><button type="submit" class="account-primary-button">Add to Cart</button></form></div>
                                    </article>
                                @empty
                                    <p class="account-empty-state">Your wishlist is empty. <a href="{{ route('customer.shop') }}">Find a favourite</a>.</p>
                                @endforelse
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="account-toast" role="status" aria-live="polite"></div>
    @include('components.frontend.footer')
    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item" href="{{ route('home') }}" aria-label="Home"><span class="material-symbols-outlined" aria-hidden="true">home</span><span>Home</span></a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.wishlist') }}" aria-label="Wishlist"><span class="material-symbols-outlined" aria-hidden="true">favorite</span><span>Wishlist</span></a>
        <a class="mobile-bottom-nav-item is-active" href="{{ route('customer.account') }}" aria-label="My account"><span class="material-symbols-outlined" aria-hidden="true">person</span><span>My Account</span></a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.cart') }}" aria-label="Cart"><span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span><span>Cart</span></a>
    </nav>
    <script src="{{ asset('frontend/js/header.min.js') }}"></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}"></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}"></script>
    <script src="{{ asset('frontend/js/my-account.min.js') }}"></script>
</body>
</html>
