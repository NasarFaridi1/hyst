@extends('layouts.app')

@section('content')

<style>
    /* POS Custom Scrollbar & Touch Optimization */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Smooth Drawer Animations */
    .drawer-backdrop {
        transition: opacity 0.3s ease-in-out;
    }
    .drawer-panel {
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    /* Touch Feedback & Pulse Effect */
    @keyframes cartPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    .cart-bump {
        animation: cartPulse 0.3s ease-in-out;
    }
</style>

<div class="max-w-7xl mx-auto px-3 sm:px-6 py-4 sm:py-6">

    @php
        $isAddItemsMode = isset($existingOrder) && $existingOrder;
    @endphp
    <form id="directOrderForm" method="POST" action="{{ $isAddItemsMode ? route('restaurant.orders.add_items', $existingOrder->id) : route('restaurant.orders.store_offline') }}">
        @csrf

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#C25A2A] mb-1">
                    <span class="w-4 h-0.5 bg-[#C25A2A] inline-block rounded"></span>
                    {{ $isAddItemsMode ? 'PAY LATER • ADD MORE ITEMS' : 'RESTAURANT DIRECT ORDERING • POS TERMINAL' }}
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                    {{ $isAddItemsMode ? 'Add Items to Order #' . $existingOrder->id : 'Create Direct Menu Order' }}
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    {{ $isAddItemsMode ? 'Select additional menu items to append to this pending Pay Later order.' : 'Place orders directly for walk-in, phone, table, or offline customers.' }}
                </p>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto justify-between sm:justify-end flex-wrap sm:flex-nowrap">
                <a href="{{ $isAddItemsMode ? route('restaurant.orders.show', $existingOrder->id) : '/restaurant/orders' }}"
                   class="bg-black hover:bg-gray-800 text-white font-semibold px-3.5 sm:px-4 py-2.5 rounded-xl transition duration-150 inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm shadow">
                    {{ $isAddItemsMode ? '← Back to Order #' . $existingOrder->id : '← Back to Orders' }}
                </a>

                @if(!$isAddItemsMode)
                {{-- Quick Miscellaneous / Custom Amount Button --}}
                <button type="button"
                        onclick="openMiscModal()"
                        class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-3.5 sm:px-4 py-2.5 rounded-xl transition duration-150 inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm shadow">
                    ⚡ Misc Amount
                </button>
                @endif
                
                {{-- Quick Cart View Button in Header --}}
                <button type="button" 
                        onclick="openCartDrawer()"
                        class="bg-[#C25A2A] hover:bg-[#A3451E] text-white font-bold px-3.5 sm:px-4 py-2.5 rounded-xl transition duration-150 flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm shadow">
                    🛒 Order Cart
                    <span id="headerCartBadge" class="bg-white text-[#C25A2A] text-xs font-extrabold px-2 py-0.5 rounded-full">0</span>
                </button>
            </div>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        {{-- FULL SCREEN POS MENU CONTAINER --}}
        <div class="flex flex-col gap-5">
            
            {{-- 1. HORIZONTAL SCROLLABLE CATEGORIES (TOP) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-3 sm:p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400 flex items-center gap-1.5">
                        📂 Categories
                    </span>
                    <span class="text-[11px] text-gray-400 sm:hidden">Scroll horizontally →</span>
                </div>
                
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 scroll-smooth" id="categoryTabs">
                    {{-- "All Categories" Pill --}}
                    <button type="button"
                            onclick="selectCategory('', this)"
                            class="cat-chip bg-[#C25A2A] text-white shadow-sm font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl whitespace-nowrap transition-all duration-150 flex items-center gap-2 flex-shrink-0 active-cat">
                        <span>🍽️</span> All Categories
                        <span class="bg-white/20 px-2 py-0.5 rounded-full text-[11px] font-semibold">
                            {{ $products->count() }}
                        </span>
                    </button>

                    @foreach($categories as $cat)
                        @php
                            $catProductCount = $products->where('category_id', $cat->id)->count();
                        @endphp
                        <button type="button"
                                onclick="selectCategory('{{ $cat->id }}', this)"
                                class="cat-chip bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200 font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl whitespace-nowrap transition-all duration-150 flex items-center gap-2 flex-shrink-0">
                            <span>{{ $cat->name }}</span>
                            <span class="bg-gray-200/70 text-gray-600 px-2 py-0.5 rounded-full text-[11px]">
                                {{ $catProductCount }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- 2. SEARCH BAR (BELOW CATEGORIES) --}}
            <div class="relative">
                <input type="text"
                       id="productSearch"
                       placeholder="🔍 Search menu items by name or keywords..."
                       onkeyup="filterProducts()"
                       class="w-full pl-11 pr-10 py-3 sm:py-3.5 bg-white border border-gray-200 rounded-2xl shadow-sm text-sm focus:ring-2 focus:ring-[#C25A2A] focus:border-[#C25A2A] focus:outline-none placeholder-gray-400 font-medium transition duration-150">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-base">🔍</span>
                <button type="button"
                        id="btnClearSearch"
                        onclick="clearSearch()"
                        class="hidden absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm font-bold p-1">
                    ✕
                </button>
            </div>

            {{-- 3. PRODUCT GRID (FULL WIDTH & TABLET RESPONSIVE) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-4 sm:p-6 min-h-[450px]">
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-gray-100">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 flex items-center gap-2">
                        <span>🍱</span> Select Menu Items
                    </h3>
                    <span id="productCountBadge" class="text-xs font-semibold bg-orange-50 text-[#C25A2A] border border-orange-100 px-3 py-1 rounded-full">
                        Showing {{ $products->count() }} items
                    </span>
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-16 text-gray-400 text-sm">
                        No menu items found. Please add products to your menu first.
                    </div>
                @else
                    {{-- Responsive POS Grid: 1 col on XS, 2 on Mobile, 3 on Tablet portrait, 4 on Tablet landscape, 5 on Desktop --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4" id="productGrid">
                        @foreach($products as $product)
                            <div class="product-card border border-gray-200/90 hover:border-[#C25A2A] rounded-2xl p-3.5 flex flex-col justify-between transition-all duration-200 hover:shadow-md bg-white group"
                                 data-name="{{ strtolower($product->name) }}"
                                 data-category="{{ $product->category_id }}">
                                
                                <div>
                                    {{-- Product Image / Icon --}}
                                    <div class="relative w-full h-32 sm:h-36 mb-3 rounded-xl overflow-hidden bg-gray-50 border border-gray-100 flex items-center justify-center">
                                        @if($product->image)
                                            <img src="{{ config('services.google_drive.image_url').$product->image }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        @else
                                            <div class="text-3xl text-gray-300 select-none">
                                                🍲
                                            </div>
                                        @endif
                                        <div class="absolute top-2 right-2 bg-white/95 backdrop-blur-sm font-extrabold text-[#C25A2A] text-xs px-2.5 py-1 rounded-lg shadow-sm border border-gray-100">
                                            £{{ number_format($product->price, 2) }}
                                        </div>
                                    </div>

                                    {{-- Info --}}
                                    <h4 class="font-bold text-gray-900 text-sm sm:text-base leading-snug line-clamp-1 mb-0.5" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </h4>
                                    <p class="text-xs text-gray-400 font-medium mb-3 truncate">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </p>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between pt-2.5 border-t border-gray-100 gap-2">
                                        <div class="flex flex-wrap gap-1">
                                            @if($product->variants->count() > 0)
                                                <span class="bg-amber-50 text-amber-800 border border-amber-200/60 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                    {{ $product->variants->count() }} Var
                                                </span>
                                            @endif
                                            @if($product->addons->count() > 0)
                                                <span class="bg-blue-50 text-blue-800 border border-blue-200/60 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                    {{ $product->addons->count() }} Add
                                                </span>
                                            @endif
                                        </div>

                                        <button type="button"
                                                onclick="handleProductClick({{ $product->id }})"
                                                class="bg-[#C25A2A] hover:bg-[#A3451E] active:scale-95 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition duration-150 flex items-center gap-1 shadow-sm ml-auto">
                                            <span>+</span> Add Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- No Match Search Notice --}}
                    <div id="noProductsMatch" class="hidden text-center py-16">
                        <div class="text-3xl mb-2">🔍</div>
                        <p class="text-base font-bold text-gray-700">No matching menu items found</p>
                        <p class="text-xs text-gray-400 mt-1">Try adjusting your search query or selecting a different category.</p>
                        <button type="button" onclick="clearSearch(); selectCategory('', document.querySelector('.cat-chip'))" class="mt-4 text-xs text-[#C25A2A] font-bold hover:underline">
                            Reset All Filters
                        </button>
                    </div>
                @endif
            </div>

        </div>

        {{-- 4. FLOATING CART / ORDER BUTTON (POS FAB - BOTTOM RIGHT) --}}
        <div class="fixed bottom-6 right-6 z-40">
            <button type="button"
                    id="floatingCartBtn"
                    onclick="openCartDrawer()"
                    class="bg-[#C25A2A] hover:bg-[#A3451E] text-white font-bold p-3.5 sm:px-5 sm:py-3.5 rounded-full sm:rounded-2xl shadow-2xl hover:shadow-orange-900/30 transition-all duration-200 flex items-center gap-3 border-2 border-white/20 active:scale-95 group">
                
                <div class="relative flex items-center justify-center">
                    <span class="text-xl sm:text-2xl">🛒</span>
                    <span id="floatingCartBadge" 
                          class="absolute -top-2 -right-2 bg-white text-[#C25A2A] text-[11px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow">
                        0
                    </span>
                </div>

                <div class="hidden sm:flex flex-col items-start text-left">
                    <span class="text-[10px] uppercase font-bold text-orange-200 tracking-wider">Order Cart</span>
                    <span id="floatingCartTotal" class="text-sm font-extrabold text-white">£0.00</span>
                </div>

                <span class="hidden sm:inline-block text-xs bg-white/20 group-hover:bg-white/30 px-2 py-1 rounded-lg font-bold">
                    View →
                </span>
            </button>
        </div>

        {{-- 5. ORDER DETAILS & CART SLIDE-OVER DRAWER / POPUP MODAL --}}
        <div id="cartDrawer" class="fixed inset-0 z-50 hidden">
            {{-- Backdrop --}}
            <div onclick="closeCartDrawer()" class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity"></div>

            {{-- Drawer Container --}}
            <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
                <div class="w-screen max-w-md sm:max-w-lg bg-white shadow-2xl flex flex-col h-full border-l border-gray-200 drawer-panel">
                    
                    {{-- Drawer Header --}}
                    <div class="bg-gray-900 text-white px-5 py-4 flex items-center justify-between border-b border-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#C25A2A] flex items-center justify-center text-lg">
                                🛒
                            </div>
                            <div>
                                <h3 class="font-extrabold text-base text-white flex items-center gap-2">
                                    Order Summary & Checkout
                                </h3>
                                <p class="text-xs text-gray-400">Review items and customer details</p>
                            </div>
                        </div>

                        <button type="button" 
                                onclick="closeCartDrawer()"
                                class="text-gray-400 hover:text-white bg-gray-800 hover:bg-gray-700 w-8 h-8 rounded-xl flex items-center justify-center text-base font-bold transition">
                            ✕
                        </button>
                    </div>

                    {{-- Drawer Content (Scrollable) --}}
                    <div class="flex-1 overflow-y-auto p-5 space-y-5 bg-gray-50/50">
                        
                        {{-- Customer & Table Details Box --}}
                        @if($isAddItemsMode)
                        <div class="bg-amber-50/70 rounded-2xl border border-amber-200/80 p-4 shadow-xs space-y-2">
                            <div class="flex items-center justify-between border-b border-amber-200/60 pb-2">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-900 flex items-center gap-1.5">
                                    🧾 Existing Order #{{ $existingOrder->id }}
                                </h4>
                                <span class="bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-md text-[11px] font-bold">
                                    ⏳ Pay Later
                                </span>
                            </div>
                            <div class="text-xs text-gray-700 space-y-1">
                                <div><strong>Customer:</strong> {{ $existingOrder->guest_name ?? $existingOrder->user->name ?? 'Walk-in Guest' }}</div>
                                <div><strong>Table / Address:</strong> {{ $existingOrder->address ?? 'Counter / In-House' }}</div>
                                <div><strong>Existing Items:</strong> {{ $existingOrder->items->sum('quantity') }} items • <strong>Current Total:</strong> £{{ number_format($existingOrder->total_amount, 2) }}</div>
                            </div>
                        </div>
                        @else
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-xs">
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-800 flex items-center gap-1.5">
                                    👤 Customer Details
                                </h4>
                                <span class="bg-amber-50 text-amber-800 border border-amber-200/60 px-2.5 py-0.5 rounded-md text-[11px] font-bold flex items-center gap-1">
                                    🍽️ Dine In Order
                                </span>
                            </div>

                            <input type="hidden" name="order_type" value="dine_in">

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Customer Name *</label>
                                    <input type="text"
                                           name="customer_name"
                                           required
                                           placeholder="Walk-in Guest / Customer Name"
                                           value="Walk-in Guest"
                                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-[#C25A2A] focus:outline-none bg-white">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Table Number</label>
                                        <input type="text"
                                               name="table_number"
                                               placeholder="e.g. Table 4"
                                               class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-[#C25A2A] focus:outline-none bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number (Optional)</label>
                                        <input type="text"
                                               name="customer_phone"
                                               placeholder="e.g. 07123456789"
                                               class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-[#C25A2A] focus:outline-none bg-white">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Selected Items List (Cart) --}}
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-xs flex flex-col">
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-800 flex items-center gap-1.5">
                                    🛒 Selected Items (<span id="itemCount">0</span>)
                                </h4>
                                <button type="button" 
                                        onclick="clearCart()" 
                                        class="text-xs text-red-500 hover:text-red-700 font-bold hover:underline">
                                    Clear All
                                </button>
                            </div>

                            <div id="cartContainer" class="min-h-[120px] max-h-[260px] overflow-y-auto space-y-2.5 pr-1">
                                <div id="emptyCartNotice" class="text-center py-10 text-gray-400 text-xs">
                                    <div class="text-2xl mb-1">🛒</div>
                                    No items added yet. Click "+ Add Item" on menu items.
                                </div>
                                <div id="cartList" class="space-y-2.5"></div>
                            </div>

                            {{-- Subtotal & Total breakdown --}}
                            <div class="mt-4 pt-3 border-t border-gray-100 space-y-1.5 text-xs">
                                <div class="flex justify-between text-gray-600 font-medium">
                                    <span>Subtotal</span>
                                    <span class="font-bold text-gray-900" id="subtotalText">£0.00</span>
                                </div>
                                <div class="flex justify-between text-sm sm:text-base font-extrabold text-gray-900 pt-2 border-t border-gray-200">
                                    <span>Total Amount</span>
                                    <span class="text-[#C25A2A]" id="totalText">£0.00</span>
                                </div>
                            </div>
                        </div>

                        {{-- Payment Method & Options Box --}}
                        @if(!$isAddItemsMode)
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 shadow-xs space-y-3.5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-800 flex items-center gap-1.5 border-b border-gray-100 pb-2">
                                💳 Payment & Notes
                            </h4>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Payment Method</label>
                                <select name="payment_method" id="paymentMethodSelect" class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm focus:ring-2 focus:ring-[#C25A2A] focus:outline-none bg-white font-medium">
                                    <option value="verifone_pos">📲 Hyst POS Machine (Card)</option>
                                    <option value="Cash">💵 Cash</option>
                                    <option value="Card at Counter">💳 Card at Counter / Manual POS</option>
                                    <option value="Pay at Counter">🏬 Pay at Counter</option>
                                    <option value="Offline Payment">🏦 Direct Offline Payment</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Payment Status</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_status" value="paid" checked class="sr-only peer">
                                        <div class="text-center py-2 border rounded-xl text-xs font-bold text-gray-600 peer-checked:bg-green-50 peer-checked:border-green-500 peer-checked:text-green-700 transition">
                                            ✅ Paid Now
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_status" value="pending" class="sr-only peer">
                                        <div class="text-center py-2 border rounded-xl text-xs font-bold text-gray-600 peer-checked:bg-amber-50 peer-checked:border-amber-500 peer-checked:text-amber-700 transition">
                                            ⏳ Pay Later
                                        </div>
                                    </label>
                                </div>
                                <p id="payLaterHint" class="hidden mt-2 text-[11px] font-medium text-amber-700 bg-amber-50 border border-amber-200/70 rounded-lg px-2.5 py-1.5">
                                    Order will be created as <strong>Pending</strong> without charging now. Settle payment later from Order Details.
                                </p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Order Notes (Optional)</label>
                                <textarea name="notes" rows="2" placeholder="e.g. Allergy info, table instructions..." class="w-full border border-gray-300 rounded-xl p-2.5 text-xs focus:ring-2 focus:ring-[#C25A2A] focus:outline-none"></textarea>
                            </div>
                        </div>
                        @endif

                    </div>

                    {{-- Drawer Footer (Submit Order Button) --}}
                    <div class="p-4 bg-white border-t border-gray-200">
                        <button type="submit"
                                id="btnSubmitOrder"
                                disabled
                                class="w-full bg-[#C25A2A] hover:bg-[#A3451E] disabled:bg-gray-300 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition duration-150 text-sm sm:text-base flex items-center justify-center gap-2">
                            <span id="btnSubmitOrderIcon">{{ $isAddItemsMode ? '➕' : '🚀' }}</span>
                            <span id="btnSubmitOrderText">{{ $isAddItemsMode ? 'Add Items to Order #' . $existingOrder->id : 'Place Direct Order' }}</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </form>

</div>

{{-- PRODUCT VARIANTS & ADDONS MODAL --}}
<div id="optionsModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto border border-gray-100">
        <button type="button" onclick="closeOptionsModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-lg font-bold">✕</button>
        
        <h3 id="modalProductName" class="text-lg font-extrabold text-gray-900 mb-0.5">Product Options</h3>
        <p id="modalCategoryName" class="text-xs font-medium text-gray-400 mb-4"></p>

        {{-- Variants --}}
        <div id="modalVariantsSection" class="mb-4">
            <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-2">Select Variant</label>
            <div id="modalVariantsList" class="space-y-2"></div>
        </div>

        {{-- Addons --}}
        <div id="modalAddonsSection" class="mb-5">
            <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-2">Select Addons (Optional)</label>
            <div id="modalAddonsList" class="space-y-2"></div>
        </div>

        {{-- Quantity --}}
        <div class="flex items-center justify-between mb-6 pt-3 border-t border-gray-100">
            <span class="text-xs font-bold text-gray-700">Quantity</span>
            <div class="flex items-center gap-3 bg-gray-100 px-3 py-1.5 rounded-xl border border-gray-200">
                <button type="button" onclick="modalQtyDec()" class="font-bold text-gray-700 px-1 text-base hover:text-black">-</button>
                <span id="modalQtyText" class="font-extrabold text-sm w-6 text-center text-gray-900">1</span>
                <button type="button" onclick="modalQtyInc()" class="font-bold text-gray-700 px-1 text-base hover:text-black">+</button>
            </div>
        </div>

        <button type="button"
                onclick="confirmAddToCart()"
                class="w-full bg-[#C25A2A] hover:bg-[#A3451E] text-white font-bold py-3.5 rounded-xl shadow-md text-sm transition flex items-center justify-center gap-2">
            Add to Order (<span id="modalTotalPrice">£0.00</span>)
        </button>
    </div>
</div>

{{-- MISCELLANEOUS / CUSTOM AMOUNT POPUP MODAL --}}
<div id="miscAmountModal" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto border border-gray-100">
        <button type="button" onclick="closeMiscModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-lg font-bold">✕</button>
        
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl flex-shrink-0">
                ⚡
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-gray-900 leading-tight">Miscellaneous Amount</h3>
                <p class="text-xs text-gray-500">Quick direct charge for walk-in or offline transactions</p>
            </div>
        </div>

        {{-- Dummy Customer Pill Notice --}}
        <div class="bg-amber-50/70 border border-amber-200/60 rounded-xl p-2.5 mb-4 flex items-center justify-between text-[11px] text-amber-900">
            <span class="font-medium">👤 Customer: <strong>Walk-in Guest</strong></span>
            <span class="font-medium">🍽️ Order: <strong>Dine-in / Direct</strong></span>
        </div>

        <div class="space-y-4">
            {{-- Amount Input --}}
            <div>
                <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-1.5">
                    Amount (£) *
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-extrabold text-lg">£</span>
                    <input type="number"
                           id="miscAmountInput"
                           step="0.01"
                           min="0.01"
                           placeholder="0.00"
                           oninput="updateMiscBtnTotal()"
                           class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-2xl text-xl font-black text-gray-900 focus:ring-2 focus:ring-amber-500 focus:bg-white focus:border-amber-500 focus:outline-none transition">
                </div>
                
                {{-- Quick Preset Chips --}}
                <div class="flex items-center gap-2 mt-2">
                    <button type="button" onclick="setMiscAmount(5)" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">+£5</button>
                    <button type="button" onclick="setMiscAmount(10)" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">+£10</button>
                    <button type="button" onclick="setMiscAmount(20)" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">+£20</button>
                    <button type="button" onclick="setMiscAmount(50)" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">+£50</button>
                    <button type="button" onclick="clearMiscAmount()" class="px-2 py-1 text-gray-400 hover:text-red-500 text-xs font-semibold ml-auto">Clear</button>
                </div>
            </div>

            {{-- Description / Reason Input (Optional) --}}
            <div>
                <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-1.5">
                    Reason / Description <span class="text-gray-400 font-normal normal-case">(Optional)</span>
                </label>
                <input type="text"
                       id="miscDescriptionInput"
                       placeholder="e.g. Catering balance, Custom meal request, Special fee..."
                       class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none bg-white">
            </div>

            {{-- Payment Method Selection --}}
            <div>
                <label class="block text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-1.5">
                    Payment Method
                </label>
                <select id="miscPaymentMethodSelect" class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none bg-white font-medium">
                    <option value="verifone_pos" selected>📲 Verifone Cloud POS Machine (Card)</option>
                    <option value="Cash">💵 Cash</option>
                    <option value="Card at Counter">💳 Card at Counter / Manual POS</option>
                    <option value="Pay at Counter">🏬 Pay at Counter</option>
                    <option value="Offline Payment">🏦 Direct Offline Payment</option>
                </select>
            </div>

            {{-- Table / Reference (Optional) --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Customer (Dummy)</label>
                    <input type="text"
                           id="miscCustomerNameInput"
                           value="Walk-in Guest"
                           placeholder="Walk-in Guest"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none bg-gray-50 text-gray-700 font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Table / Ref (Optional)</label>
                    <input type="text"
                           id="miscTableInput"
                           placeholder="e.g. Table 4 / Counter"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none bg-white">
                </div>
            </div>
        </div>

        {{-- Error Alert in Modal --}}
        <div id="miscModalError" class="hidden mt-3 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-xl text-xs font-medium"></div>

        {{-- Action Buttons --}}
        <div class="mt-6 flex flex-col gap-2.5">
            <button type="button"
                    id="btnSubmitMiscOrder"
                    onclick="submitMiscOrder()"
                    class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3.5 rounded-xl shadow-md text-sm transition flex items-center justify-center gap-2">
                <span>🚀</span> Place Direct Order (<span id="miscBtnTotal">£0.00</span>)
            </button>
            <button type="button"
                    onclick="closeMiscModal()"
                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-xs transition">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
    const allProductsMap = @json($products->keyBy('id'));
    let cartItems = [];
    let currentModalProduct = null;
    let modalQty = 1;
    let selectedCategoryId = '';

    // Category Selection via Horizontal Chips
    function selectCategory(catId, chipElement) {
        selectedCategoryId = catId ? String(catId) : '';

        // Reset all category chips styling
        document.querySelectorAll('.cat-chip').forEach(chip => {
            chip.classList.remove('bg-[#C25A2A]', 'text-white', 'shadow-sm', 'active-cat');
            chip.classList.add('bg-gray-50', 'text-gray-700', 'border-gray-200', 'hover:bg-gray-100');
            
            // Adjust count badge inside inactive chips
            const badge = chip.querySelector('span:last-child');
            if (badge) {
                badge.classList.remove('bg-white/20', 'text-white');
                badge.classList.add('bg-gray-200/70', 'text-gray-600');
            }
        });

        // Highlight selected chip
        if (chipElement) {
            chipElement.classList.remove('bg-gray-50', 'text-gray-700', 'border-gray-200', 'hover:bg-gray-100');
            chipElement.classList.add('bg-[#C25A2A]', 'text-white', 'shadow-sm', 'active-cat');

            const badge = chipElement.querySelector('span:last-child');
            if (badge) {
                badge.classList.remove('bg-gray-200/70', 'text-gray-600');
                badge.classList.add('bg-white/20', 'text-white');
            }
        }

        filterProducts();
    }

    // Filter product grid based on Category & Search query
    function filterProducts() {
        const searchInput = document.getElementById('productSearch');
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const btnClear = document.getElementById('btnClearSearch');

        if (btnClear) {
            btnClear.style.display = query.length > 0 ? 'block' : 'none';
        }

        const catId = selectedCategoryId;
        const cards = document.querySelectorAll('.product-card');

        let visibleCount = 0;
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            const category = card.getAttribute('data-category');

            const matchQuery = !query || name.includes(query);
            const matchCat = !catId || category === catId;

            if (matchQuery && matchCat) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const noMatchEl = document.getElementById('noProductsMatch');
        if (noMatchEl) {
            noMatchEl.style.display = (visibleCount === 0) ? 'block' : 'none';
        }

        const countBadge = document.getElementById('productCountBadge');
        if (countBadge) {
            countBadge.innerText = `Showing ${visibleCount} items`;
        }
    }

    function clearSearch() {
        const searchInput = document.getElementById('productSearch');
        if (searchInput) {
            searchInput.value = '';
            filterProducts();
        }
    }

    // Cart Drawer Controls
    function openCartDrawer() {
        const drawer = document.getElementById('cartDrawer');
        if (drawer) {
            drawer.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeCartDrawer() {
        const drawer = document.getElementById('cartDrawer');
        if (drawer) {
            drawer.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    function handleProductClick(productId) {
        const product = allProductsMap[productId];
        if (!product) return;

        const hasVariants = product.variants && product.variants.length > 0;
        const hasAddons = product.addons && product.addons.length > 0;

        if (hasVariants || hasAddons) {
            openOptionsModal(product);
        } else {
            addItemToCart(product.id, product.name, null, null, parseFloat(product.price), [], 1);
        }
    }

    function openOptionsModal(product) {
        currentModalProduct = product;
        modalQty = 1;
        document.getElementById('modalQtyText').innerText = modalQty;
        document.getElementById('modalProductName').innerText = product.name;
        document.getElementById('modalCategoryName').innerText = product.category ? product.category.name : '';

        // Render variants
        const vSection = document.getElementById('modalVariantsSection');
        const vList = document.getElementById('modalVariantsList');
        vList.innerHTML = '';

        if (product.variants && product.variants.length > 0) {
            vSection.style.display = 'block';
            product.variants.forEach((v, idx) => {
                vList.innerHTML += `
                    <label class="flex items-center justify-between p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-orange-50/50 transition text-xs font-medium">
                        <div class="flex items-center gap-2.5">
                            <input type="radio" name="modal_variant" value="${v.id}" data-price="${v.price}" data-name="${v.name}" ${idx === 0 ? 'checked' : ''} onchange="updateModalPrice()" class="text-[#C25A2A] focus:ring-[#C25A2A]">
                            <span class="font-bold text-gray-800">${v.name}</span>
                        </div>
                        <span class="font-extrabold text-[#C25A2A]">£${parseFloat(v.price).toFixed(2)}</span>
                    </label>
                `;
            });
        } else {
            vSection.style.display = 'none';
        }

        // Render addons
        const aSection = document.getElementById('modalAddonsSection');
        const aList = document.getElementById('modalAddonsList');
        aList.innerHTML = '';

        if (product.addons && product.addons.length > 0) {
            aSection.style.display = 'block';
            product.addons.forEach(a => {
                aList.innerHTML += `
                    <label class="flex items-center justify-between p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-orange-50/50 transition text-xs font-medium">
                        <div class="flex items-center gap-2.5">
                            <input type="checkbox" name="modal_addon" value="${a.id}" data-price="${a.price}" data-name="${a.addon_name}" onchange="updateModalPrice()" class="text-[#C25A2A] focus:ring-[#C25A2A] rounded">
                            <span class="text-gray-700">${a.addon_name} <span class="text-gray-400">(${a.category_name || 'Addon'})</span></span>
                        </div>
                        <span class="font-bold text-gray-900">+£${parseFloat(a.price).toFixed(2)}</span>
                    </label>
                `;
            });
        } else {
            aSection.style.display = 'none';
        }

        updateModalPrice();
        document.getElementById('optionsModal').classList.remove('hidden');
    }

    function closeOptionsModal() {
        document.getElementById('optionsModal').classList.add('hidden');
    }

    function modalQtyInc() { modalQty++; document.getElementById('modalQtyText').innerText = modalQty; updateModalPrice(); }
    function modalQtyDec() { if(modalQty > 1) { modalQty--; document.getElementById('modalQtyText').innerText = modalQty; updateModalPrice(); } }

    function updateModalPrice() {
        if (!currentModalProduct) return;
        let basePrice = parseFloat(currentModalProduct.price);

        const checkedVar = document.querySelector('input[name="modal_variant"]:checked');
        if (checkedVar) {
            basePrice = parseFloat(checkedVar.getAttribute('data-price'));
        }

        let addonTotal = 0;
        document.querySelectorAll('input[name="modal_addon"]:checked').forEach(ad => {
            addonTotal += parseFloat(ad.getAttribute('data-price'));
        });

        const singleTotal = basePrice + addonTotal;
        const total = singleTotal * modalQty;
        document.getElementById('modalTotalPrice').innerText = '£' + total.toFixed(2);
    }

    function confirmAddToCart() {
        if (!currentModalProduct) return;

        let basePrice = parseFloat(currentModalProduct.price);
        let variantId = null;
        let variantName = null;

        const checkedVar = document.querySelector('input[name="modal_variant"]:checked');
        if (checkedVar) {
            basePrice = parseFloat(checkedVar.getAttribute('data-price'));
            variantId = checkedVar.value;
            variantName = checkedVar.getAttribute('data-name');
        }

        let selectedAddons = [];
        document.querySelectorAll('input[name="modal_addon"]:checked').forEach(ad => {
            selectedAddons.push({
                id: ad.value,
                name: ad.getAttribute('data-name'),
                price: parseFloat(ad.getAttribute('data-price'))
            });
        });

        addItemToCart(
            currentModalProduct.id,
            currentModalProduct.name,
            variantId,
            variantName,
            basePrice,
            selectedAddons,
            modalQty
        );

        closeOptionsModal();
    }

    function areAddonsEqual(addons1, addons2) {
        if (addons1.length !== addons2.length) return false;
        const ids1 = addons1.map(a => String(a.id)).sort();
        const ids2 = addons2.map(a => String(a.id)).sort();
        return ids1.every((id, idx) => id === ids2[idx]);
    }

    function addItemToCart(productId, name, variantId, variantName, basePrice, addons, qty) {
        const existingIndex = cartItems.findIndex(item =>
            item.product_id === productId &&
            String(item.variant_id) === String(variantId) &&
            areAddonsEqual(item.addons, addons)
        );

        if (existingIndex > -1) {
            cartItems[existingIndex].quantity += qty;
        } else {
            cartItems.push({
                product_id: productId,
                name: name,
                variant_id: variantId,
                variant_name: variantName,
                base_price: basePrice,
                addons: addons,
                quantity: qty
            });
        }

        // Trigger visual pulse on floating cart button
        const floatBtn = document.getElementById('floatingCartBtn');
        if (floatBtn) {
            floatBtn.classList.add('cart-bump');
            setTimeout(() => floatBtn.classList.remove('cart-bump'), 300);
        }

        renderCart();
    }

    function renderCart() {
        const list = document.getElementById('cartList');
        const emptyNotice = document.getElementById('emptyCartNotice');
        const btnSubmit = document.getElementById('btnSubmitOrder');

        // Remove old dynamic hidden inputs
        document.querySelectorAll('.cart-hidden-input').forEach(el => el.remove());

        if (cartItems.length === 0) {
            if (emptyNotice) emptyNotice.style.display = 'block';
            if (list) list.innerHTML = '';
            
            // Sync all badges & total texts
            updateCartDisplays(0, 0);

            if (btnSubmit) btnSubmit.disabled = true;
            return;
        }

        if (emptyNotice) emptyNotice.style.display = 'none';
        if (list) list.innerHTML = '';

        let subtotal = 0;
        let itemCount = 0;

        cartItems.forEach((item, index) => {
            let addonSum = item.addons.reduce((acc, a) => acc + a.price, 0);
            let itemUnitPrice = item.base_price + addonSum;
            let itemTotal = itemUnitPrice * item.quantity;
            subtotal += itemTotal;
            itemCount += item.quantity;

            // Render UI item row
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between p-3 bg-white rounded-xl text-xs border border-gray-200/80 shadow-2xs';

            let detailsHtml = `<div class="font-extrabold text-gray-900">${item.name}</div>`;
            if (item.variant_name) {
                detailsHtml += `<div class="text-amber-800 text-[11px] font-semibold">Option: ${item.variant_name}</div>`;
            }
            if (item.addons.length > 0) {
                detailsHtml += `<div class="text-blue-700 text-[10px] font-medium">Addons: ${item.addons.map(a => a.name).join(', ')}</div>`;
            }

            row.innerHTML = `
                <div class="flex-1 min-w-0 pr-2">
                    ${detailsHtml}
                    <div class="text-gray-500 font-semibold mt-0.5">£${itemUnitPrice.toFixed(2)} × ${item.quantity} = <span class="text-[#C25A2A] font-extrabold">£${itemTotal.toFixed(2)}</span></div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="flex items-center bg-gray-100 border border-gray-200 rounded-lg px-2 py-0.5">
                        <button type="button" onclick="changeCartQty(${index}, -1)" class="px-1 text-gray-700 font-bold hover:text-black text-sm">-</button>
                        <span class="px-1.5 font-extrabold text-gray-900">${item.quantity}</span>
                        <button type="button" onclick="changeCartQty(${index}, 1)" class="px-1 text-gray-700 font-bold hover:text-black text-sm">+</button>
                    </div>
                    <button type="button" onclick="removeCartItem(${index})" class="text-gray-400 hover:text-red-600 font-bold p-1 text-sm transition">✕</button>
                </div>
            `;
            if (list) list.appendChild(row);

            // Inject hidden inputs into form
            const form = document.getElementById('directOrderForm');
            if (form) {
                const inputProd = document.createElement('input');
                inputProd.type = 'hidden';
                inputProd.className = 'cart-hidden-input';
                inputProd.name = `items[${index}][product_id]`;
                inputProd.value = item.product_id;
                form.appendChild(inputProd);

                const inputQty = document.createElement('input');
                inputQty.type = 'hidden';
                inputQty.className = 'cart-hidden-input';
                inputQty.name = `items[${index}][quantity]`;
                inputQty.value = item.quantity;
                form.appendChild(inputQty);

                if (item.variant_id) {
                    const inputVar = document.createElement('input');
                    inputVar.type = 'hidden';
                    inputVar.className = 'cart-hidden-input';
                    inputVar.name = `items[${index}][variant_id]`;
                    inputVar.value = item.variant_id;
                    form.appendChild(inputVar);
                }

                item.addons.forEach((ad, aIdx) => {
                    const inputAd = document.createElement('input');
                    inputAd.type = 'hidden';
                    inputAd.className = 'cart-hidden-input';
                    inputAd.name = `items[${index}][addons][${aIdx}]`;
                    inputAd.value = ad.id;
                    form.appendChild(inputAd);
                });
            }
        });

        updateCartDisplays(itemCount, subtotal);
        if (btnSubmit) btnSubmit.disabled = false;
    }

    function updateCartDisplays(itemCount, subtotal) {
        const formattedTotal = '£' + subtotal.toFixed(2);

        // Drawer elements
        if (document.getElementById('itemCount')) document.getElementById('itemCount').innerText = itemCount;
        if (document.getElementById('subtotalText')) document.getElementById('subtotalText').innerText = formattedTotal;
        if (document.getElementById('totalText')) document.getElementById('totalText').innerText = formattedTotal;

        // Floating icon elements
        if (document.getElementById('floatingCartBadge')) document.getElementById('floatingCartBadge').innerText = itemCount;
        if (document.getElementById('floatingCartTotal')) document.getElementById('floatingCartTotal').innerText = formattedTotal;

        // Header badge
        if (document.getElementById('headerCartBadge')) document.getElementById('headerCartBadge').innerText = itemCount;
    }

    function changeCartQty(index, delta) {
        cartItems[index].quantity += delta;
        if (cartItems[index].quantity <= 0) {
            cartItems.splice(index, 1);
        }
        renderCart();
    }

    function removeCartItem(index) {
        cartItems.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        cartItems = [];
        renderCart();
    }

    let lastPaymentType = 'direct_order';
    let lastMiscPayload = null;
    let miscTimeoutId = null;

    // Keyboard support (Escape closes modals)
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCartDrawer();
            closeOptionsModal();
            closeMiscModal();
        }
    });

    // Miscellaneous Modal Controls
    function openMiscModal() {
        const modal = document.getElementById('miscAmountModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            hideMiscError();
            const input = document.getElementById('miscAmountInput');
            if (input) {
                input.focus();
                updateMiscBtnTotal();
            }
        }
    }

    function closeMiscModal() {
        const modal = document.getElementById('miscAmountModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            hideMiscError();
        }
    }

    function setMiscAmount(addVal) {
        const input = document.getElementById('miscAmountInput');
        if (input) {
            let current = parseFloat(input.value) || 0;
            current += addVal;
            input.value = current.toFixed(2);
            updateMiscBtnTotal();
        }
    }

    function clearMiscAmount() {
        const input = document.getElementById('miscAmountInput');
        if (input) {
            input.value = '';
            updateMiscBtnTotal();
        }
    }

    function updateMiscBtnTotal() {
        const input = document.getElementById('miscAmountInput');
        const val = parseFloat(input ? input.value : 0) || 0;
        const totalEl = document.getElementById('miscBtnTotal');
        if (totalEl) {
            totalEl.innerText = '£' + val.toFixed(2);
        }
        hideMiscError();
    }

    function showMiscError(msg) {
        const errEl = document.getElementById('miscModalError');
        if (errEl) {
            errEl.innerText = msg;
            errEl.classList.remove('hidden');
        }
    }

    function hideMiscError() {
        const errEl = document.getElementById('miscModalError');
        if (errEl) {
            errEl.classList.add('hidden');
            errEl.innerText = '';
        }
    }

    // Submit Miscellaneous Direct Order
    function submitMiscOrder(isRetry = false, overrideMethod = null) {
        let amount, description, paymentMethod, customerName, tableNumber;

        if (isRetry && lastMiscPayload) {
            amount = lastMiscPayload.amount;
            description = lastMiscPayload.description;
            paymentMethod = overrideMethod || lastMiscPayload.payment_method;
            customerName = lastMiscPayload.customer_name;
            tableNumber = lastMiscPayload.table_number;
        } else {
            const amountInput = document.getElementById('miscAmountInput');
            amount = parseFloat(amountInput ? amountInput.value : 0);

            if (isNaN(amount) || amount <= 0) {
                showMiscError('Please enter a valid amount greater than £0.00');
                if (amountInput) amountInput.focus();
                return;
            }

            description = document.getElementById('miscDescriptionInput')?.value?.trim() || '';
            paymentMethod = overrideMethod || document.getElementById('miscPaymentMethodSelect')?.value || 'verifone_pos';
            customerName = document.getElementById('miscCustomerNameInput')?.value?.trim() || 'Walk-in Guest';
            tableNumber = document.getElementById('miscTableInput')?.value?.trim() || '';
        }

        const payload = {
            amount: amount,
            description: description,
            payment_method: paymentMethod,
            payment_status: 'paid',
            customer_name: customerName,
            table_number: tableNumber,
            _token: '{{ csrf_token() }}'
        };

        lastPaymentType = 'misc_order';
        lastMiscPayload = payload;

        closeMiscModal();

        const btnSubmit = document.getElementById('btnSubmitMiscOrder');
        if (btnSubmit) {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span>⏳</span> Processing...';
        }

        // Handle Verifone POS Terminal Payment
        if (paymentMethod === 'verifone_pos') {
            const modal = document.getElementById('verifoneModal');
            if (modal) {
                modal.classList.remove('hidden');
                setVerifoneModalState('waiting', `Sending £${parseFloat(amount).toFixed(2)} request to Verifone terminal...`);
            }

            if (miscTimeoutId) clearTimeout(miscTimeoutId);
            miscTimeoutId = setTimeout(() => {
                setVerifoneModalState('timeout', 'Payment session timed out (60s). Terminal transaction was aborted.');
            }, 60000);

            fetch('{{ route("restaurant.orders.store_miscellaneous") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(res => {
                if (miscTimeoutId) clearTimeout(miscTimeoutId);
                return res.json().then(data => ({ status: res.status, ok: res.ok, data }));
            })
            .then(({ status, ok, data }) => {
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = `<span>🚀</span> Place Direct Order (<span id="miscBtnTotal">£${parseFloat(amount).toFixed(2)}</span>)`;
                }

                if (ok && data.success) {
                    setVerifoneModalState('success', 'Payment Approved! Printing customer receipt...');
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1200);
                } else if (data.message && data.message.toLowerCase().includes('time')) {
                    setVerifoneModalState('timeout', data.message);
                } else {
                    setVerifoneModalState('connection_lost', data.message || 'Payment declined or terminal unavailable.');
                }
            })
            .catch(err => {
                if (miscTimeoutId) clearTimeout(miscTimeoutId);
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = `<span>🚀</span> Place Direct Order (<span id="miscBtnTotal">£${parseFloat(amount).toFixed(2)}</span>)`;
                }
                setVerifoneModalState('connection_lost', 'Connection lost: Unable to reach Verifone Cloud POS. Please check terminal Wi-Fi.');
            });

        } else {
            // Cash, Card at Counter, Pay at Counter, Offline
            fetch('{{ route("restaurant.orders.store_miscellaneous") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = `<span>🚀</span> Place Direct Order (<span id="miscBtnTotal">£${parseFloat(amount).toFixed(2)}</span>)`;
                }
                if (data.success && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message || 'Error creating order.');
                }
            })
            .catch(err => {
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = `<span>🚀</span> Place Direct Order (<span id="miscBtnTotal">£${parseFloat(amount).toFixed(2)}</span>)`;
                }
                alert('An unexpected error occurred while placing miscellaneous order.');
            });
        }
    }

    // Intercept Direct Order Form submission for Verifone POS (ONLY when Paid Now)
    const isAddItemsMode = {{ $isAddItemsMode ? 'true' : 'false' }};
    document.getElementById('directOrderForm')?.addEventListener('submit', function(e) {
        lastPaymentType = 'direct_order';
        const payMethod = document.getElementById('paymentMethodSelect')?.value;
        const payStatus = document.querySelector('input[name="payment_status"]:checked')?.value || 'paid';

        if (!isAddItemsMode && payMethod === 'verifone_pos' && payStatus === 'paid') {
            e.preventDefault();
            const modal = document.getElementById('verifoneModal');
            if (modal) {
                modal.classList.remove('hidden');
                setVerifoneModalState('waiting');
            }

            const formData = new FormData(this);
            
            // 60-second client-side watchdog for terminal timeout
            let timeoutId = setTimeout(() => {
                setVerifoneModalState('timeout', 'Payment session timed out (60s). Transaction was automatically aborted.');
            }, 60000);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => {
                clearTimeout(timeoutId);
                return res.json().then(data => ({ status: res.status, ok: res.ok, data }));
            })
            .then(({ status, ok, data }) => {
                if (ok && data.success) {
                    setVerifoneModalState('success', 'Payment Approved! Printing customer receipt...');
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1200);
                } else if (data.message && data.message.toLowerCase().includes('time')) {
                    setVerifoneModalState('timeout', data.message);
                } else {
                    setVerifoneModalState('connection_lost', data.message || 'Payment declined or terminal unavailable.');
                }
            })
            .catch(err => {
                clearTimeout(timeoutId);
                setVerifoneModalState('connection_lost', 'Connection lost: Unable to reach Verifone POS Cloud CST. Please check terminal Wi-Fi.');
            });
        } else {
            // For Pay Later or non-terminal orders, disable button to prevent double-submission
            const btnSubmit = document.getElementById('btnSubmitOrder');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = `<span>⏳</span> Creating Order...`;
            }
        }
    });

    function updatePayLaterUI() {
        const payStatus = document.querySelector('input[name="payment_status"]:checked')?.value || 'paid';
        const hint = document.getElementById('payLaterHint');
        const icon = document.getElementById('btnSubmitOrderIcon');
        const text = document.getElementById('btnSubmitOrderText');
        const isPayLater = (payStatus === 'pending');

        if (hint) hint.classList.toggle('hidden', !isPayLater);
        if (icon) icon.textContent = isPayLater ? '⏳' : '🚀';
        if (text) text.textContent = isPayLater ? 'Create Pay Later Order' : 'Place Direct Order';
    }

    document.querySelectorAll('input[name="payment_status"]').forEach(radio => {
        radio.addEventListener('change', updatePayLaterUI);
    });

    function setVerifoneModalState(state, message) {
        const modal = document.getElementById('verifoneModal');
        if (!modal) return;
        modal.classList.remove('hidden');

        document.getElementById('verifoneStateWaiting')?.classList.add('hidden');
        document.getElementById('verifoneStateTimeout')?.classList.add('hidden');
        document.getElementById('verifoneStateConnectionLost')?.classList.add('hidden');
        document.getElementById('verifoneStateSuccess')?.classList.add('hidden');

        if (state === 'waiting') {
            document.getElementById('verifoneStateWaiting')?.classList.remove('hidden');
            if (message) document.getElementById('verifoneModalWaitingMsg').innerText = message;
        } else if (state === 'timeout') {
            document.getElementById('verifoneStateTimeout')?.classList.remove('hidden');
            if (message) document.getElementById('verifoneModalTimeoutMsg').innerText = message;
        } else if (state === 'connection_lost') {
            document.getElementById('verifoneStateConnectionLost')?.classList.remove('hidden');
            if (message) document.getElementById('verifoneModalConnLostMsg').innerText = message;
        } else if (state === 'success') {
            document.getElementById('verifoneStateSuccess')?.classList.remove('hidden');
            if (message) document.getElementById('verifoneModalSuccessMsg').innerText = message;
        }
    }

    function retryVerifonePayment() {
        setVerifoneModalState('waiting');
        if (lastPaymentType === 'misc_order' && lastMiscPayload) {
            submitMiscOrder(true);
        } else {
            document.getElementById('directOrderForm')?.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    }

    function switchPaymentToCash() {
        if (lastPaymentType === 'misc_order' && lastMiscPayload) {
            cancelVerifonePayment();
            submitMiscOrder(false, 'Cash');
        } else {
            const sel = document.getElementById('paymentMethodSelect');
            if (sel) sel.value = 'Cash';
            cancelVerifonePayment();
            alert('Payment method switched to Cash. Please submit order when ready.');
        }
    }

    function cancelVerifonePayment() {
        const modal = document.getElementById('verifoneModal');
        if (modal) modal.classList.add('hidden');
    }
</script>

{{-- VERIFONE TERMINAL PAYMENT MULTI-STATE MODAL --}}
<div id="verifoneModal" class="fixed inset-0 bg-black/70 backdrop-blur-xs z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center relative border border-gray-100">

        {{-- STATE 1: WAITING FOR CARD PRESENTATION --}}
        <div id="verifoneStateWaiting">
            <div class="w-16 h-16 bg-amber-50 text-[#C25A2A] rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4 animate-bounce">
                💳
            </div>
            <h3 class="text-lg font-extrabold text-gray-900 mb-1">Verifone Cloud POS</h3>
            <p class="text-xs text-gray-500 mb-4" id="verifoneModalWaitingMsg">Sending payment request to Verifone terminal...</p>
            <div class="flex justify-center mb-5">
                <svg class="animate-spin h-8 w-8 text-[#C25A2A]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <p class="text-[11px] text-gray-400 mb-4">Please present card (Tap / Insert / Swipe) on the Verifone terminal.</p>
            <button type="button" onclick="cancelVerifonePayment()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-xs transition">
                Cancel / Abort Transaction
            </button>
        </div>

        {{-- STATE 2: SESSION TIMEOUT (TEST 1.01) --}}
        <div id="verifoneStateTimeout" class="hidden">
            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                ⏱️
            </div>
            <h3 class="text-lg font-extrabold text-amber-900 mb-1">Terminal Session Timed Out</h3>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 my-3 text-left">
                <p class="text-xs font-semibold text-amber-800" id="verifoneModalTimeoutMsg">
                    The terminal payment session timed out (60s limit). The transaction has been safely aborted. No funds were debited.
                </p>
            </div>
            <p class="text-[11px] text-gray-500 mb-4">Would you like to retry terminal card payment or switch to another payment method?</p>
            <div class="space-y-2">
                <button type="button" onclick="retryVerifonePayment()" class="w-full bg-[#C25A2A] hover:bg-[#a94e24] text-white font-bold py-2.5 rounded-xl text-xs shadow-md transition">
                    🔄 Retry Terminal Payment
                </button>
                <button type="button" onclick="switchPaymentToCash()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs shadow-md transition">
                    💵 Switch to Cash Payment
                </button>
                <button type="button" onclick="cancelVerifonePayment()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-xs transition">
                    Dismiss
                </button>
            </div>
        </div>

        {{-- STATE 3: CONNECTION LOST (TEST 4.1) --}}
        <div id="verifoneStateConnectionLost" class="hidden">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                ⚠️
            </div>
            <h3 class="text-lg font-extrabold text-red-900 mb-1">Terminal Connection Unavailable</h3>
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 my-3 text-left">
                <p class="text-xs font-semibold text-red-800" id="verifoneModalConnLostMsg">
                    Communication with the Verifone Cloud POS is temporarily unavailable. Please verify the terminal's Wi-Fi / Cloud connection.
                </p>
            </div>
            <p class="text-[11px] text-gray-500 mb-4">Ensure the Verifone T650p terminal displays "CONNECTED" to POS Cloud before retrying.</p>
            <div class="space-y-2">
                <button type="button" onclick="retryVerifonePayment()" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-xs shadow-md transition">
                    🔄 Re-test Connection & Retry
                </button>
                <button type="button" onclick="cancelVerifonePayment()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-xl text-xs transition">
                    Dismiss / Close
                </button>
            </div>
        </div>

        {{-- STATE 4: SUCCESS --}}
        <div id="verifoneStateSuccess" class="hidden">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                ✅
            </div>
            <h3 class="text-lg font-extrabold text-emerald-900 mb-1">Payment Approved</h3>
            <p class="text-xs text-gray-600 mb-4" id="verifoneModalSuccessMsg">Printing customer receipt...</p>
        </div>

    </div>
</div>

@endsection
