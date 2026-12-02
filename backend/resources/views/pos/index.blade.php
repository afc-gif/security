<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS | ARTSCI</title>
    <link rel="icon" href="{{ asset('Artsci Logo REAL 1.webp') }}" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-blue: #03A9F4;
            --brand-blue-strong: #0285C2;
            --brand-dark: #0A1428;
            --brand-ink: #0f172a;
            --brand-soft: #F0F4F9;
            --brand-border: #E0E6EF;
            --brand-muted: #8A95A8;
            --brand-shadow: 0 12px 30px rgba(10,20,40,0.06);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            color: var(--brand-ink);
            background:
                radial-gradient(circle at 14% 18%, rgba(3,169,244,0.1), transparent 28%),
                radial-gradient(circle at 88% 12%, rgba(10,20,40,0.08), transparent 22%),
                var(--brand-soft);
        }
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 18px; background: #fff; border-bottom: 1px solid var(--brand-border);
            position: sticky; top:0; z-index: 10;
            box-shadow: 0 10px 24px rgba(0,0,0,0.05);
        }
        main { padding: 18px; display: grid; gap: 14px; max-width: 1200px; margin: 0 auto; }
        .card { background:#fff; border:1px solid var(--brand-border); border-radius:16px; padding:16px; box-shadow:var(--brand-shadow); }
        h1 { margin:0; font-size:22px; font-family:'Playfair Display', Georgia, serif; }
        .brand-title { font-family:'Playfair Display', Georgia, serif; font-size:18px; margin:0; }
        .brand-tag { color: var(--brand-muted); font-size:13px; margin:2px 0 0; }
        label { font-size:13px; color:var(--brand-muted); display:block; margin-bottom:6px; }
        input, select {
            width:100%; padding:12px; border-radius:12px; border:1px solid var(--brand-border);
            font: inherit; background:#fff;
        }
        button {
            border:none; border-radius:12px; padding:12px 14px; font-weight:700; cursor:pointer;
            transition: transform 0.1s ease;
        }
        button:active { transform: translateY(1px); }
        .btn-primary { background: var(--brand-dark); color:#fff; }
        .btn-ghost { background:#fff; color:var(--brand-dark); border:1px solid var(--brand-border); }
        .grid { display:grid; gap:12px; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .muted { color: var(--brand-muted); font-size:13px; }
        .status { margin-top:6px; }
        .list { display:grid; gap:10px; max-height:360px; overflow:auto; }
        .item { border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff; display:flex; justify-content:space-between; gap:10px; align-items:center; }
        .pill { border:1px solid var(--brand-border); border-radius:999px; padding:6px 10px; font-size:12px; color:rgba(10,20,40,0.7); display:inline-flex; gap:6px; align-items:center; }
        .hidden { display: none; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:6px 4px; text-align:left; font-size:13px; }
        th { border-bottom:1px solid var(--brand-border); }
        .pos-products-header, .pos-modal-heading, .pos-modal-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .pos-products-grid { display:grid; gap:8px; }
        .pos-product-row { display:grid; grid-template-columns:56px minmax(0,1fr) auto; align-items:center; gap:12px; padding:10px; border:1px solid var(--brand-border); border-radius:12px; }
        .pos-product-image { width:56px; height:56px; border-radius:9px; background:var(--brand-soft); object-fit:contain; }
        .pos-product-name { margin:0 0 3px; font-size:14px; font-weight:800; }
        .pos-product-meta { display:flex; align-items:center; flex-wrap:wrap; gap:5px 12px; color:var(--brand-muted); font-size:12px; }
        .pos-product-actions { display:flex; align-items:center; justify-content:flex-end; flex-wrap:wrap; gap:6px; }
        .pos-product-actions button, .pos-product-actions a { padding:8px 10px; border:1px solid var(--brand-border); border-radius:9px; background:#fff; color:var(--brand-dark); text-decoration:none; font-size:12px; white-space:nowrap; }
        .pos-product-actions .pos-danger { color:#b91c1c; background:#fef2f2; border-color:#fee2e2; }
        .pos-product-actions .pos-available { color:#15803d; background:#f0fdf4; border-color:#dcfce7; }
        .pos-modal { position:fixed; inset:0; z-index:1000; display:flex; align-items:center; justify-content:center; padding:16px; background:rgba(10,20,40,.55); }
        .pos-modal.hidden { display:none; }
        .pos-modal-card { width:min(520px,100%); max-height:calc(100vh - 32px); overflow:auto; display:grid; gap:9px; padding:20px; border-radius:16px; background:#fff; box-shadow:0 20px 60px rgba(10,20,40,.25); }
        .pos-modal-heading { margin-bottom:4px; }
        .pos-modal-actions { justify-content:flex-end; margin-top:4px; }
        .pos-form-error { min-height:0; color:#b91c1c; font-size:13px; }
        @media (max-width:760px) {
            .pos-product-row { grid-template-columns:48px minmax(0,1fr); gap:8px; }
            .pos-product-image { width:48px; height:48px; }
            .pos-product-actions { grid-column:1 / -1; justify-content:flex-start; }
            .pos-product-actions button, .pos-product-actions a { padding:8px; font-size:11px; }
        }
    </style>
</head>
<body>
    <header>
        <div style="display:flex; align-items:center; gap:12px;">
            <img src="{{ asset('Artsci Logo REAL 1.webp') }}" alt="ARTSCI" style="width:42px; height:42px; border-radius:12px; object-fit:contain;">
            <div>
                <p class="brand-title">POS · ARTSCI</p>
                <p class="brand-tag">Signed in as {{ auth()->user()->name ?? 'POS User' }}</p>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <!-- Stock Alerts Bell -->
            <div style="position:relative;">
                <button id="posAlertBell" style="background:none; border:none; font-size:24px; cursor:pointer; padding:0; position:relative;" title="Stock Alerts">
                    🔔
                    <span id="posAlertBadge" style="position:absolute; top:-8px; right:-8px; background:#ef4444; color:white; font-size:12px; font-weight:bold; width:24px; height:24px; border-radius:50%; display:flex; align-items:center; justify-content:center; border:2px solid white;" class="hidden">0</span>
                </button>
                <!-- Dropdown -->
                <div id="posAlertDropdown" style="display:none; position:absolute; top:100%; right:0; background:white; border:1px solid var(--brand-border); border-radius:12px; box-shadow:var(--brand-shadow); width:320px; max-height:400px; overflow-y:auto; z-index:100; margin-top:8px;">
                    <div style="padding:12px; font-weight:700; border-bottom:1px solid var(--brand-border); position:sticky; top:0; background:white;">📦 Stock Alerts</div>
                    <div id="posAlertList" style="padding:0;"></div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-ghost">Logout</button>
            </form>
        </div>
    </header>

    <main>
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <div>
                    <h1 style="margin-bottom:4px;">Quick POS</h1>
                    <p class="muted" style="margin:0;">Scan, add, and print in under a second.</p>
                </div>
                <div style="border:1px solid var(--brand-border); border-radius:12px; padding:10px 12px; background:#fff; min-width:180px; text-align:right;">
                    <div class="muted" style="font-size:12px;">Cart total</div>
                    <div style="font-weight:800; color:var(--brand-dark); font-size:20px;" id="posCartTotal">₦0</div>
                </div>
            </div>

            <div class="grid">
                <div style="border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff;">
                    <label>Scan / Enter barcode</label>
                    <input id="posBarcodeInput" placeholder="Focus here and scan">
                    <div id="posScanStatus" class="muted status">Ready to scan.</div>
                    <div id="posSuggestions" style="margin-top:6px;"></div>
                    <div id="posLookupResult" style="margin-top:10px;"></div>
                    <div id="posSavedCustomers" style="margin-top:10px; display:flex; gap:6px; flex-wrap:wrap;"></div>
                </div>
                <div style="border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff;">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                        <h2 style="margin:0; font-size:18px;">Cart</h2>
                        <span class="pill">Fast print</span>
                    </div>
                    <div id="posCartList" class="list" style="margin-top:8px;"></div>
                    <div style="margin-top:10px; border-top:1px dashed var(--brand-border); padding-top:10px; display:grid; gap:6px;">
                        <div style="display:flex; justify-content:space-between;"><span class="muted">Subtotal</span><strong id="posSubtotal">₦0</strong></div>
                        <div style="display:flex; gap:8px; align-items:center; justify-content:space-between;">
                            <span class="muted">Discount</span>
                            <input id="posDiscount" type="number" min="0" step="1" value="0" style="width:120px; padding:8px; border-radius:10px; border:1px solid var(--brand-border);" />
                        </div>
                        <div style="display:flex; gap:8px; align-items:center; justify-content:space-between;">
                            <span class="muted">Tax / Fee</span>
                            <input id="posTax" type="number" min="0" step="1" value="0" style="width:120px; padding:8px; border-radius:10px; border:1px solid var(--brand-border);" />
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-weight:700;">
                            <span>Total</span><span id="posGrandTotal">₦0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid" style="margin-top:12px;">
                <div style="border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff;">
                    <label>Customer name (optional)</label>
                    <input id="posCustomerName" placeholder="Walk-in">
                </div>
                <div style="border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff;">
                    <label>Customer phone</label>
                    <input id="posCustomerPhone" placeholder="080...">
                </div>
                <div style="border:1px solid var(--brand-border); border-radius:14px; padding:12px; background:#fff;">
                    <label>Payment method</label>
                    <select id="posPaymentMethod">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="transfer">Transfer</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <button class="btn-primary" id="posCheckoutBtn">Complete Sale & Print Receipt</button>
                <div class="muted">Saves order with seller info and prints a receipt.</div>
                <button class="btn-ghost" id="posParkBtn">Park ticket</button>
            </div>

            <div style="margin-top:12px; border:1px solid var(--brand-border); border-radius:12px; padding:10px; background:#fff;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                    <strong>Parked tickets</strong>
                    <small class="muted">Hold & resume orders</small>
                </div>
                <div id="posParkedList" class="list" style="margin-top:8px;"></div>
            </div>
        </div>

        <section class="card" id="posProductManagement">
            <div class="pos-products-header">
                <div>
                    <h2 style="margin:0; font-size:18px;">Products</h2>
                    <p class="muted" style="margin:4px 0 0;">View products and manage prices, stock, barcodes, and availability.</p>
                </div>
                <span id="posProductsCount" class="pill">Loading…</span>
            </div>
            <input id="posProductsSearch" type="search" placeholder="Search by product name or barcode" aria-label="Search products" style="margin:12px 0;">
            <div id="posProductsMessage" class="muted" role="status" style="margin-bottom:8px;"></div>
            <div id="posProductsGrid" class="pos-products-grid"></div>
        </section>
    </main>

    <div id="posProductEditModal" class="pos-modal hidden" role="dialog" aria-modal="true" aria-labelledby="posProductEditTitle">
        <form id="posProductEditForm" class="pos-modal-card">
            <div class="pos-modal-heading">
                <div>
                    <h2 id="posProductEditTitle" style="margin:0; font-size:19px;">Edit product</h2>
                    <p class="muted" style="margin:4px 0 0;">Changes are saved to the product catalog.</p>
                </div>
                <button type="button" class="btn-ghost" data-close-product-editor aria-label="Close editor">✕</button>
            </div>
            <input type="hidden" id="posEditProductId">
            <label for="posEditProductName">Product name</label>
            <input id="posEditProductName" required maxlength="255">
            <label for="posEditProductPrice">Price</label>
            <input id="posEditProductPrice" type="number" min="0" step="0.01" required>
            <label for="posEditProductStock">Stock</label>
            <input id="posEditProductStock" type="number" min="0" step="1" required>
            <label for="posEditProductBarcode">Barcode</label>
            <input id="posEditProductBarcode" maxlength="64">
            <label for="posEditProductDescription">Description</label>
            <textarea id="posEditProductDescription" rows="3" style="width:100%; padding:12px; border:1px solid var(--brand-border); border-radius:12px; font:inherit; resize:vertical;"></textarea>
            <div id="posProductEditError" class="pos-form-error" role="alert"></div>
            <div class="pos-modal-actions">
                <button type="button" class="btn-ghost" data-close-product-editor>Cancel</button>
                <button type="submit" class="btn-primary" id="posProductSaveButton">Save changes</button>
            </div>
        </form>
    </div>

    <script>
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

        // Stock Alerts for POS
        const posAlertBell = document.getElementById('posAlertBell');
        const posAlertDropdown = document.getElementById('posAlertDropdown');
        const posAlertBadge = document.getElementById('posAlertBadge');
        const posAlertList = document.getElementById('posAlertList');

        posAlertBell.addEventListener('click', () => {
            posAlertDropdown.style.display = posAlertDropdown.style.display === 'none' ? 'block' : 'none';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!posAlertBell.contains(e.target) && !posAlertDropdown.contains(e.target)) {
                posAlertDropdown.style.display = 'none';
            }
        });

        function loadPOSAlerts() {
            fetch('/api/stock-alerts', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                }
            })
            .then(r => r.json())
            .then(alerts => {
                // Show only unacknowledged alerts to POS
                const unacknowledged = alerts.filter(a => !a.acknowledged_at);
                
                if (unacknowledged.length === 0) {
                    posAlertBadge.classList.add('hidden');
                    posAlertList.innerHTML = '<div style="padding:12px; color:var(--brand-muted); font-size:13px;">✅ No active alerts</div>';
                    return;
                }
                
                posAlertBadge.classList.remove('hidden');
                posAlertBadge.textContent = unacknowledged.length;
                
                posAlertList.innerHTML = unacknowledged.map(alert => {
                    const isOutOfStock = alert.alert_type === 'out_of_stock';
                    const icon = isOutOfStock ? '🔴' : '🟡';
                    const bgColor = isOutOfStock ? '#fef2f2' : '#fffbeb';
                    
                    return `
                        <div style="padding:12px; border-bottom:1px solid var(--brand-border); background:${bgColor};">
                            <div style="display:flex; align-items:start; gap:8px;">
                                <span style="font-size:18px;">${icon}</span>
                                <div style="flex:1; min-width:0;">
                                    <div style="font-weight:600; color:var(--brand-ink); font-size:13px; word-break:break-word;">${alert.product_name}</div>
                                    <div style="color:var(--brand-muted); font-size:12px; margin-top:4px;">
                                        ${isOutOfStock ? 'OUT OF STOCK - DO NOT SELL' : `LOW STOCK: ${alert.current_stock} units remaining`}
                                    </div>
                                    <div style="color:var(--brand-muted); font-size:11px; margin-top:2px; font-family:monospace;">${alert.barcode}</div>
                                </div>
                                <button data-ack-alert="${alert.id}" style="border:none; background:transparent; color:#2563eb; font-weight:700; font-size:12px; cursor:pointer; white-space:nowrap;">Mark as read</button>
                            </div>
                        </div>
                    `;
                }).join('');
            })
            .catch(err => console.error('Error loading POS alerts:', err));
        }

        function acknowledgePosAlert(alertId) {
            fetch(`/api/stock-alerts/${alertId}/acknowledge`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                }
            })
            .then(r => r.json())
            .then(result => {
                if (result && result.success) {
                    loadPOSAlerts();
                }
            })
            .catch(err => console.error('Error acknowledging POS alert:', err));
        }

        if (posAlertList) {
            posAlertList.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-ack-alert]');
                if (!btn) return;
                const alertId = btn.getAttribute('data-ack-alert');
                if (!alertId) return;
                acknowledgePosAlert(alertId);
            });
        }

        // Load alerts on page load and every 20 seconds
        document.addEventListener('DOMContentLoaded', loadPOSAlerts);
        setInterval(loadPOSAlerts, 20000);

        const posBarcodeInput = document.getElementById('posBarcodeInput');
        const posLookupResult = document.getElementById('posLookupResult');
        const posScanStatus = document.getElementById('posScanStatus');
        const posSuggestions = document.getElementById('posSuggestions');
        const posCartList = document.getElementById('posCartList');
        const posCartTotal = document.getElementById('posCartTotal');
        const posSubtotal = document.getElementById('posSubtotal');
        const posGrandTotal = document.getElementById('posGrandTotal');
        const posCustomerName = document.getElementById('posCustomerName');
        const posCustomerPhone = document.getElementById('posCustomerPhone');
        const posPaymentMethod = document.getElementById('posPaymentMethod');
        const posCheckoutBtn = document.getElementById('posCheckoutBtn');
        const posDiscount = document.getElementById('posDiscount');
        const posTax = document.getElementById('posTax');
        const posParkBtn = document.getElementById('posParkBtn');
        const posParkedList = document.getElementById('posParkedList');
        const posSavedCustomers = document.getElementById('posSavedCustomers');
        const posProductsGrid = document.getElementById('posProductsGrid');
        const posProductsSearch = document.getElementById('posProductsSearch');
        const posProductsCount = document.getElementById('posProductsCount');
        const posProductsMessage = document.getElementById('posProductsMessage');
        const posProductEditModal = document.getElementById('posProductEditModal');
        const posProductEditForm = document.getElementById('posProductEditForm');
        let posProducts = [];
        const barcodeCache = {};
        let menuCacheReady = false;
        let menuCache = [];
        let menuCachePromise = null;

        let posCart = [];
        let lastLookup = null;
        let scanDebounce = null;
        let lookupInFlight = false;
        let ordersPoller = null;
        let posOrders = [];
        const REQUEST_TIMEOUT_MS = 20000;

        const apiFetch = (url, options = {}) => {
            const { timeoutMs = REQUEST_TIMEOUT_MS, ...restOptions } = options;
            const headers = {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                ...(restOptions.headers || {}),
            };
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), timeoutMs);
            return fetch(url, {
                credentials: 'same-origin',
                cache: restOptions.cache ?? 'no-store',
                ...restOptions,
                signal: restOptions.signal || controller.signal,
                headers,
            }).finally(() => clearTimeout(timeout));
        };

        const safeRequest = async (url, options = {}) => {
            let res;
            try {
                res = await apiFetch(url, options);
            } catch (e) {
                if (e && e.name === 'AbortError') {
                    throw new Error('Request timed out. Please try again.');
                }
                throw e;
            }
            if (!res.ok) {
                let message = `Request failed (${res.status})`;
                try {
                    const data = await res.clone().json();
                    if (data && data.message) message = data.message;
                } catch (err) {
                    const text = await res.text().catch(() => '');
                    const lowerText = String(text || '').toLowerCase();
                    if (res.status === 502 || lowerText.includes('bad gateway')) {
                        message = 'Server temporarily unavailable (502). Please retry in a few seconds.';
                    } else if (res.status === 503) {
                        message = 'Service unavailable (503). Please retry shortly.';
                    } else if (res.status === 504 || lowerText.includes('gateway timeout')) {
                        message = 'Server timeout (504). Please retry.';
                    } else if (lowerText.includes('<html') || lowerText.includes('<!doctype')) {
                        message = `Server error (${res.status}). Please retry.`;
                    } else if (text) {
                        message = text;
                    }
                }
                throw new Error(message);
            }
            return res;
        };

        const createPoller = (task, intervalMs, options = {}) => {
            const { immediate = true, runWhileHidden = false, onError = null } = options;
            let timer = null;
            let running = false;

            const shouldRun = () => {
                if (runWhileHidden) return true;
                if (document.visibilityState === 'hidden') return false;
                return true;
            };

            const tick = async () => {
                if (running || !shouldRun()) return;
                running = true;
                try {
                    await task();
                } catch (err) {
                    if (onError) onError(err);
                    else console.warn('Poller task failed', err);
                } finally {
                    running = false;
                }
            };

            const start = () => {
                if (timer) return;
                if (immediate) tick();
                timer = setInterval(tick, intervalMs);
            };
            document.addEventListener('visibilitychange', () => {
                if (timer && shouldRun()) tick();
            });
            return { start };
        };

        function setPosStatus(message, tone = 'muted') {
            if (!posScanStatus) return;
            posScanStatus.textContent = message;
            posScanStatus.style.color = tone === 'error' ? '#b91c1c' : 'rgba(0,0,0,0.7)';
        }

        const loadPosOrders = async () => {
            try {
                const res = await apiFetch('/api/orders?all=1');
                if (!res.ok) return;
                const data = await res.json();
                posOrders = Array.isArray(data) ? data : (data.data || []);
            } catch (e) {
                console.warn('Could not load orders', e);
            }
        };

        const normalizePrice = (value, fallback = 0) => {
            if (typeof value === 'string') {
                value = value.replace(/[^0-9.-]/g, '');
            }
            const parsed = Number(value);
            return Number.isFinite(parsed) ? parsed : fallback;
        };

        const formatCurrency = (value) => `₦${normalizePrice(value).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        })}`;

        const normalizePosItem = (item = {}) => {
            const price = normalizePrice(item.price ?? item.selling_price ?? item.unit_price ?? item.amount ?? item.sale_price, 0);
            const qty = Math.max(1, normalizePrice(item.qty ?? item.quantity, 1));

            return {
                ...item,
                id: item.id ?? item.menu_item_id ?? item.solution_item_id,
                name: item.name || item.title || 'Unnamed item',
                barcode: item.barcode || item.sku || '',
                price,
                qty,
            };
        };

        const getMissingPriceMessage = (item) => `${item?.name || 'This product'} price is missing. Please check product setup.`;

        const escapeHtml = (value = '') => String(value).replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
        }[character]));

        const renderPosProducts = () => {
            if (!posProductsGrid) return;
            const search = (posProductsSearch?.value || '').trim().toLowerCase();
            const filtered = posProducts.filter((product) =>
                `${product.name || ''} ${product.barcode || ''} ${product.solution?.name || ''}`.toLowerCase().includes(search)
            );

            if (posProductsCount) posProductsCount.textContent = `${filtered.length} product${filtered.length === 1 ? '' : 's'}`;
            if (!filtered.length) {
                posProductsGrid.innerHTML = '<div class="muted" style="padding:14px 4px;">No products match your search.</div>';
                return;
            }

            posProductsGrid.innerHTML = filtered.map((product) => {
                const soldOut = Boolean(product.is_sold_out) || Number(product.stock) <= 0;
                let image = product.image || '';
                if (image && !/^https?:\/\//i.test(image) && !image.startsWith('/')) image = `/storage/${image}`;
                const stockLabel = soldOut ? 'Sold out' : `${Number(product.stock) || 0} in stock`;
                const barcode = product.barcode || '';
                return `
                    <article class="pos-product-row" data-pos-product-id="${Number(product.id)}">
                        ${image
                            ? `<img class="pos-product-image" src="${escapeHtml(image)}" alt="${escapeHtml(product.name)}" loading="lazy">`
                            : '<div class="pos-product-image" aria-hidden="true"></div>'}
                        <div style="min-width:0;">
                            <h3 class="pos-product-name">${escapeHtml(product.name)}</h3>
                            ${product.description ? `<div class="muted" style="margin-bottom:3px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(product.description)}</div>` : ''}
                            <div class="pos-product-meta">
                                <span>${escapeHtml(product.solution?.name || 'Product')}</span>
                                <span>${escapeHtml(stockLabel)}</span>
                                <span>${escapeHtml(barcode ? `Barcode: ${barcode}` : 'No barcode')}</span>
                                <strong style="color:var(--brand-dark);">${formatCurrency(product.price)}</strong>
                            </div>
                        </div>
                        <div class="pos-product-actions">
                            <button type="button" data-pos-action="edit">Edit</button>
                            <button type="button" data-pos-action="sold-out" class="${soldOut ? 'pos-available' : 'pos-danger'}">${soldOut ? 'Mark available' : 'Mark sold out'}</button>
                            <button type="button" data-pos-action="copy" ${barcode ? '' : 'disabled'}>Copy barcode</button>
                            <a href="/barcode/${Number(product.id)}/print" target="_blank" rel="noopener">Print barcode</a>
                        </div>
                    </article>
                `;
            }).join('');
        };

        const loadPosProducts = async () => {
            if (!posProductsGrid) return;
            try {
                const response = await safeRequest('/api/pos/products');
                const data = await response.json();
                posProducts = (Array.isArray(data) ? data : []).map((item) => normalizePosItem(item));
                renderPosProducts();
            } catch (error) {
                if (posProductsMessage) posProductsMessage.textContent = error.message || 'Could not load products.';
                if (posProductsCount) posProductsCount.textContent = 'Unavailable';
            }
        };

        const openPosProductEditor = (product) => {
            document.getElementById('posEditProductId').value = product.id;
            document.getElementById('posEditProductName').value = product.name || '';
            document.getElementById('posEditProductPrice').value = product.price ?? 0;
            document.getElementById('posEditProductStock').value = product.stock ?? 0;
            document.getElementById('posEditProductBarcode').value = product.barcode || '';
            document.getElementById('posEditProductDescription').value = product.description || '';
            document.getElementById('posProductEditError').textContent = '';
            posProductEditModal.classList.remove('hidden');
        };

        posProductsSearch?.addEventListener('input', renderPosProducts);
        posProductsGrid?.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-pos-action]');
            if (!button) return;
            const row = button.closest('[data-pos-product-id]');
            const product = posProducts.find((item) => Number(item.id) === Number(row?.dataset.posProductId));
            if (!product) return;

            if (button.dataset.posAction === 'edit') {
                openPosProductEditor(product);
                return;
            }

            if (button.dataset.posAction === 'copy') {
                if (!product.barcode) return;
                try {
                    await navigator.clipboard.writeText(product.barcode);
                    showPosToast('Barcode copied.');
                } catch {
                    const field = document.createElement('textarea');
                    field.value = product.barcode;
                    document.body.appendChild(field);
                    field.select();
                    document.execCommand('copy');
                    field.remove();
                    showPosToast('Barcode copied.');
                }
                return;
            }

            if (button.dataset.posAction === 'sold-out') {
                button.disabled = true;
                try {
                    const response = await safeRequest(`/api/pos/products/${product.id}/toggle-sold-out`, { method: 'POST' });
                    const result = await response.json();
                    product.is_sold_out = result.is_sold_out;
                    if (result.stock !== undefined) product.stock = result.stock;
                    renderPosProducts();
                    showPosToast(product.is_sold_out ? `${product.name} marked sold out.` : `${product.name} marked available.`);
                } catch (error) {
                    button.disabled = false;
                    alert(error.message || 'Could not update product availability.');
                }
            }
        });

        document.querySelectorAll('[data-close-product-editor]').forEach((button) => {
            button.addEventListener('click', () => posProductEditModal.classList.add('hidden'));
        });

        posProductEditModal?.addEventListener('click', (event) => {
            if (event.target === posProductEditModal) posProductEditModal.classList.add('hidden');
        });

        posProductEditForm?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const productId = document.getElementById('posEditProductId').value;
            const product = posProducts.find((item) => Number(item.id) === Number(productId));
            const saveButton = document.getElementById('posProductSaveButton');
            const errorMessage = document.getElementById('posProductEditError');
            if (!product) return;

            saveButton.disabled = true;
            errorMessage.textContent = '';
            try {
                const response = await safeRequest(`/api/pos/products/${productId}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        name: document.getElementById('posEditProductName').value.trim(),
                        price: document.getElementById('posEditProductPrice').value,
                        stock: document.getElementById('posEditProductStock').value,
                        barcode: document.getElementById('posEditProductBarcode').value.trim(),
                        description: document.getElementById('posEditProductDescription').value.trim(),
                    }),
                });
                const updated = await response.json();
                Object.assign(product, updated);
                posCart.forEach((cartItem) => {
                    if (Number(cartItem.id) === Number(product.id)) {
                        cartItem.name = product.name;
                        cartItem.price = normalizePrice(product.price, cartItem.price);
                    }
                });
                renderPosCart();
                menuCache = menuCache.map((item) => Number(item.id) === Number(product.id) ? { ...item, ...updated } : item);
                localStorage.setItem('pos_menu_cache', JSON.stringify(menuCache.slice(0, 200)));
                Object.keys(barcodeCache).forEach((key) => delete barcodeCache[key]);
                menuCache.forEach((item) => { if (item.barcode) barcodeCache[item.barcode] = normalizePosItem(item); });
                renderPosProducts();
                posProductEditModal.classList.add('hidden');
                showPosToast('Product updated.');
            } catch (error) {
                errorMessage.textContent = error.message || 'Could not save product changes.';
            } finally {
                saveButton.disabled = false;
            }
        });

        const renderSuggestions = (items) => {
            if (!posSuggestions) return;
            if (!items.length) {
                posSuggestions.innerHTML = '';
                return;
            }
            posSuggestions.innerHTML = items.map((rawItem) => {
                const item = normalizePosItem(rawItem);
                return `
                <button class="btn-ghost" data-suggest-id="${item.id}" data-suggest-item='${JSON.stringify(item)}' style="display:block; width:100%; text-align:left; padding:8px 10px; margin-top:4px;">
                    <div style="display:flex; justify-content:space-between; gap:10px; align-items:center;">
                        <span>${item.name} <span class="muted">(${item.barcode || 'no barcode'})</span></span>
                        <strong>${formatCurrency(item.price)}</strong>
                    </div>
                </button>
            `;
            }).join('');
        };

        const loadMenuCacheFromStorage = () => {
            try {
                const cached = JSON.parse(localStorage.getItem('pos_menu_cache') || '[]');
                if (Array.isArray(cached) && cached.length) {
                    menuCache = cached.map(item => normalizePosItem(item));
                    menuCacheReady = true;
                    Object.keys(barcodeCache).forEach(k => delete barcodeCache[k]);
                    menuCache.forEach(item => {
                        if (item.barcode) barcodeCache[item.barcode] = item;
                    });
                }
            } catch { /* ignore */ }
        };

        const findNameMatches = async (term) => {
            if (!term || term.length < 2) return [];
            try {
                const res = await apiFetch(`/api/menu-items/search?q=${encodeURIComponent(term)}`);
                if (!res.ok) return [];
                const items = await res.json();
                return Array.isArray(items) ? items.slice(0, 5) : [];
            } catch (e) {
                console.warn('Name search failed', e);
                return [];
            }
        };

        const ensureMenuCache = async () => {
            if (menuCacheReady) return menuCache;
            if (!menuCachePromise) {
                menuCachePromise = prefetchMenuCache().catch(() => []);
            }
            return menuCachePromise;
        };

        if (posSuggestions) {
            posSuggestions.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-suggest-id]');
                if (!btn) return;
                const itemData = btn.getAttribute('data-suggest-item');
                let item;
                try {
                    item = JSON.parse(itemData);
                } catch {
                    return;
                }
                renderSuggestions([]);
                showLookupResult(item);
                if (addToPosCart(item)) {
                    setPosStatus(`Added ${item.name}. Ready for next scan.`);
                    if (posBarcodeInput) {
                        posBarcodeInput.value = '';
                        posBarcodeInput.focus();
                    }
                }
            });
        }

        function computePosTotal() {
            return posCart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        }

        function computeGrandTotal() {
            const subtotal = computePosTotal();
            const discount = Number(posDiscount ? posDiscount.value : 0) || 0;
            const tax = Number(posTax ? posTax.value : 0) || 0;
            return Math.max(0, subtotal - discount + tax);
        }

        function renderTotals() {
            const subtotal = computePosTotal();
            const grand = computeGrandTotal();
            if (posSubtotal) posSubtotal.textContent = formatCurrency(subtotal);
            if (posGrandTotal) posGrandTotal.textContent = formatCurrency(grand);
            if (posCartTotal) posCartTotal.textContent = formatCurrency(grand);
        }

        function renderPosCart() {
            if (!posCartList || !posCartTotal) return;
            if (!posCart.length) {
                posCartList.innerHTML = '<div class="item">Cart is empty.</div>';
                posCartTotal.textContent = formatCurrency(0);
                if (posSubtotal) posSubtotal.textContent = formatCurrency(0);
                if (posGrandTotal) posGrandTotal.textContent = formatCurrency(0);
                return;
            }
            const total = computePosTotal();
            posCartList.innerHTML = posCart.map((item, index) => {
                const line = item.price * item.qty;
                return `
                    <div class="item">
                        <div>
                            <strong>${item.name}</strong>
                            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                <span class="pill">Barcode: ${item.barcode || 'n/a'}</span>
                                <span class="pill">${formatCurrency(item.price)} × ${item.qty}</span>
                                <span class="pill">Line: ${formatCurrency(line)}</span>
                            </div>
                        </div>
                        <div style="display:flex; gap:6px;">
                            <button class="btn-ghost" onclick="updatePosQty(${index}, 'dec')">-</button>
                            <button class="btn-ghost" onclick="updatePosQty(${index}, 'inc')">+</button>
                            <button class="btn-ghost" onclick="updatePosQty(${index}, 'remove')">Remove</button>
                        </div>
                    </div>
                `;
            }).join('');
            posCartTotal.textContent = formatCurrency(total);
            renderTotals();
        }

        function addToPosCart(rawItem) {
            const item = normalizePosItem(rawItem);
            if (item.price <= 0) {
                const message = getMissingPriceMessage(item);
                showLookupError(message);
                setPosStatus(message, 'error');
                alert(message);
                return false;
            }
            const existing = posCart.find((i) => i.id === item.id);
            if (existing) {
                existing.qty += 1;
                existing.price = normalizePrice(item.price, existing.price);
            } else {
                posCart.push(item);
            }
            renderPosCart();
            return true;
        }

        window.addLastLookupToPosCart = () => {
            if (!lastLookup) return;
            if (addToPosCart(lastLookup)) {
                setPosStatus(`Added ${lastLookup.name}. Ready for next scan.`);
                if (posBarcodeInput) {
                    posBarcodeInput.value = '';
                    posBarcodeInput.focus();
                }
                if (posLookupResult) posLookupResult.style.display = 'none';
            }
        };

        window.updatePosQty = (index, action) => {
            const item = posCart[index];
            if (!item) return;
            if (action === 'inc') item.qty += 1;
            if (action === 'dec') item.qty = Math.max(1, item.qty - 1);
            if (action === 'remove') posCart.splice(index, 1);
            renderPosCart();
        };

        function showLookupResult(item) {
            if (!posLookupResult) return;
            const normalizedItem = normalizePosItem(item);
            lastLookup = normalizedItem;
            posLookupResult.style.display = 'block';
            posLookupResult.innerHTML = `
                <div class="item" style="flex-direction:column; align-items:flex-start;">
                    <strong>${normalizedItem.name}</strong>
                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                        <span class="pill">Price: ${normalizedItem.price > 0 ? formatCurrency(normalizedItem.price) : 'Missing'}</span>
                        <span class="pill">Barcode: ${normalizedItem.barcode || 'n/a'}</span>
                        <span class="pill">${normalizedItem.category && normalizedItem.category.name ? normalizedItem.category.name : 'Uncategorized'}</span>
                    </div>
                    <button class="btn-primary" type="button" onclick="addLastLookupToPosCart()" style="margin-top:10px;">Add to cart</button>
                </div>
            `;
        }

        function showLookupError(message) {
            if (!posLookupResult) return;
            lastLookup = null;
            posLookupResult.style.display = 'block';
            posLookupResult.innerHTML = `<div class="muted">${message}</div>`;
        }

        async function prefetchMenuCache() {
            try {
                const res = await safeRequest('/api/menu-items');
                const data = await res.json();
                menuCache = Array.isArray(data) ? data : [];
                Object.keys(barcodeCache).forEach(k => delete barcodeCache[k]);
                menuCache.forEach(item => {
                    const normalizedItem = normalizePosItem(item);
                    if (normalizedItem.barcode) barcodeCache[normalizedItem.barcode] = normalizedItem;
                });
                localStorage.setItem('pos_menu_cache', JSON.stringify(menuCache.slice(0, 200)));
                menuCacheReady = true;
                menuCachePromise = null;
            } catch (e) {
                console.warn('Menu prefetch failed; will fall back to live lookup.', e);
            }
        }

        async function lookupBarcode(barcode, { addToCartOnSuccess = false } = {}) {
            if (!barcode) return;

            // Generated product barcodes can contain letters only. A scanner
            // submits with Enter, so treat submitted values as exact barcodes
            // before falling back to the name-search flow.
            const isName = !addToCartOnSuccess && /^[a-zA-Z\s]+$/.test(barcode);

            if (isName) {
                const matches = await findNameMatches(barcode);
                renderSuggestions(matches);
                if (!matches.length) {
                    showLookupError('No item matches that name.');
                    setPosStatus('No match found.', 'error');
                    return;
                }
                const item = matches[0];
                showLookupResult(item);
                if (addToCartOnSuccess) {
                    if (addToPosCart(item)) {
                        setPosStatus(`Added ${item.name}. Ready for next scan.`);
                        if (posBarcodeInput) {
                            posBarcodeInput.value = '';
                            posSuggestions.innerHTML = '';
                            posBarcodeInput.focus();
                        }
                    }
                } else {
                    setPosStatus('Found. Add to cart or scan next.');
                }
                return;
            }

            if (barcodeCache[barcode]) {
                const item = barcodeCache[barcode];
                showLookupResult(item);
                if (addToCartOnSuccess) {
                    if (addToPosCart(item)) {
                        setPosStatus(`Added ${item.name}. Ready for next scan.`);
                        if (posBarcodeInput) {
                            posBarcodeInput.value = '';
                            posBarcodeInput.focus();
                        }
                    }
                } else {
                    setPosStatus('Found. Price pulled live; add to cart.');
                }
                return;
            }

            if (lookupInFlight) return;
            lookupInFlight = true;
            setPosStatus('Looking up barcode...');
            try {
                const res = await apiFetch(`/api/menu-items/lookup?barcode=${encodeURIComponent(barcode)}`);
                if (!res.ok) {
                    const msg = res.status === 404
                        ? 'No item found for this barcode.'
                        : 'Could not look up this barcode.';
                    showLookupError(msg);
                    setPosStatus(msg, 'error');
                    return;
                }
                const item = await res.json();
                const normalizedItem = normalizePosItem(item);
                if (normalizedItem.barcode) barcodeCache[normalizedItem.barcode] = normalizedItem;
                showLookupResult(normalizedItem);
                if (addToCartOnSuccess) {
                    if (addToPosCart(normalizedItem)) {
                        setPosStatus(`Added ${normalizedItem.name}. Ready for next scan.`);
                        if (posBarcodeInput) {
                            posBarcodeInput.value = '';
                            posBarcodeInput.focus();
                        }
                    }
                } else {
                    setPosStatus('Found. Price pulled live; add to cart.');
                }
            } catch (e) {
                showLookupError('Lookup failed. Check connection.');
                setPosStatus('Lookup failed.', 'error');
            } finally {
                lookupInFlight = false;
                if (posBarcodeInput) posBarcodeInput.select();
            }
        }

        if (posBarcodeInput) posBarcodeInput.addEventListener('keydown', async (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const code = e.target.value.trim();
                if (!code) return;
                await lookupBarcode(code, { addToCartOnSuccess: true });
            }
        });

        if (posBarcodeInput) posBarcodeInput.addEventListener('input', async (e) => {
            const code = e.target.value.trim();
            clearTimeout(scanDebounce);
            if (!code) {
                setPosStatus('Ready to scan.');
                renderSuggestions([]);
                if (posLookupResult) posLookupResult.style.display = 'none';
                return;
            }
            const isName = /^[a-zA-Z\s]+$/.test(code);
            if (isName) {
                const matches = await findNameMatches(code);
                renderSuggestions(matches);
                setPosStatus(matches.length ? 'Select an item or press Enter to add.' : 'No match found.');
                return;
            }
            if (code.length < 3) {
                setPosStatus('Keep typing or scan the barcode.');
                return;
            }
            scanDebounce = setTimeout(() => lookupBarcode(code, { addToCartOnSuccess: false }), 200);
        });

        if (posCheckoutBtn) posCheckoutBtn.addEventListener('click', async () => {
            if (!posCart.length) {
                alert('Cart is empty. Scan an item first.');
                return;
            }
            const payload = {
                channel: 'pos',
                customer_name: posCustomerName ? posCustomerName.value : null,
                customer_phone: posCustomerPhone ? posCustomerPhone.value : null,
                items: posCart.map(item => ({
                    menu_item_id: item.id,
                    quantity: item.qty,
                    price: item.price,
                })),
                payment: {
                    amount: computeGrandTotal(),
                    method: posPaymentMethod ? posPaymentMethod.value : 'cash',
                    reference: `POS-${Date.now()}`,
                },
                discount: Number(posDiscount ? posDiscount.value : 0) || 0,
                tax: Number(posTax ? posTax.value : 0) || 0,
            };

            const resetBtn = () => {
                if (!posCheckoutBtn) return;
                posCheckoutBtn.disabled = false;
                posCheckoutBtn.textContent = 'Complete Sale & Print Receipt';
            };

            try {
                if (posCheckoutBtn) {
                    posCheckoutBtn.disabled = true;
                    posCheckoutBtn.textContent = 'Saving...';
                }
                const res = await safeRequest('/api/orders', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                    timeoutMs: 60000,
                });
                const order = await res.json();
                alert(`Sale recorded. Order code: ${order.code || 'pending'}.`);
                openPosReceipt(order);
                posCart = [];
                renderPosCart();
                loadPosProducts();
                saveRecentCustomer(payload.customer_name, payload.customer_phone);
                if (posBarcodeInput) {
                    posBarcodeInput.value = '';
                    posBarcodeInput.focus();
                }
            } catch (e) {
                alert(e.message || 'Could not save sale.');
            } finally {
                resetBtn();
            }
        });

        if (posDiscount) posDiscount.addEventListener('input', renderTotals);
        if (posTax) posTax.addEventListener('input', renderTotals);

        const loadSavedCustomers = () => {
            try {
                const data = JSON.parse(localStorage.getItem('pos_saved_customers') || '[]');
                return Array.isArray(data) ? data.slice(0, 6) : [];
            } catch { return []; }
        };
        const persistSavedCustomers = (list) => {
            localStorage.setItem('pos_saved_customers', JSON.stringify(list.slice(0, 6)));
        };
        const saveRecentCustomer = (name, phone) => {
            if (!name && !phone) return;
            const list = loadSavedCustomers();
            const existingIndex = list.findIndex(c => c.name === name && c.phone === phone);
            if (existingIndex >= 0) list.splice(existingIndex, 1);
            list.unshift({ name: name || 'Walk-in', phone: phone || '' });
            persistSavedCustomers(list);
            renderSavedCustomers();
        };
        const renderSavedCustomers = () => {
            if (!posSavedCustomers) return;
            const list = loadSavedCustomers();
            if (!list.length) {
                posSavedCustomers.innerHTML = '';
                return;
            }
            posSavedCustomers.innerHTML = list.map(c => `
                <button class="btn-ghost" data-fill-name="${c.name || ''}" data-fill-phone="${c.phone || ''}" style="font-size:12px; padding:6px 10px; border-radius:999px;">
                    ${c.name || 'Walk-in'}${c.phone ? ' · ' + c.phone : ''}
                </button>
            `).join('');
        };
        if (posSavedCustomers) posSavedCustomers.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-fill-name]');
            if (!btn) return;
            if (posCustomerName) posCustomerName.value = btn.getAttribute('data-fill-name') || '';
            if (posCustomerPhone) posCustomerPhone.value = btn.getAttribute('data-fill-phone') || '';
        });

        const loadParkedTickets = () => {
            try {
                const data = JSON.parse(localStorage.getItem('pos_parked_tickets') || '[]');
                return Array.isArray(data) ? data : [];
            } catch { return []; }
        };
        const persistParkedTickets = (list) => {
            localStorage.setItem('pos_parked_tickets', JSON.stringify(list.slice(0, 10)));
        };
        const renderParkedTickets = () => {
            if (!posParkedList) return;
            const list = loadParkedTickets();
            if (!list.length) {
                posParkedList.innerHTML = '<div class="item">No parked tickets.</div>';
                return;
            }
            posParkedList.innerHTML = list.map((t, idx) => `
                <div class="item" style="align-items:center;">
                    <div>
                        <strong>${t.name || 'Walk-in'}</strong>
                        <div class="muted" style="font-size:12px;">${new Date(t.created_at).toLocaleTimeString()}</div>
                        <div class="muted" style="font-size:12px;">Items: ${t.cart.length}</div>
                        <div class="muted" style="font-size:12px;">Total: ${formatCurrency((t.cart || []).reduce((sum, item) => {
                            const normalizedItem = normalizePosItem(item);
                            return sum + (normalizedItem.price * normalizedItem.qty);
                        }, 0))}</div>
                    </div>
                    <div style="display:flex; gap:6px;">
                        <button class="btn-ghost" data-resume="${idx}">Resume</button>
                        <button class="btn-ghost" data-drop="${idx}">Delete</button>
                    </div>
                </div>
            `).join('');
        };
        const parkCurrentTicket = () => {
            if (!posCart.length) {
                alert('Nothing to park.');
                return;
            }
            const list = loadParkedTickets();
            list.unshift({
                created_at: Date.now(),
                cart: posCart.map(i => normalizePosItem(i)),
                name: posCustomerName ? posCustomerName.value : '',
                phone: posCustomerPhone ? posCustomerPhone.value : '',
                method: posPaymentMethod ? posPaymentMethod.value : 'cash',
                discount: Number(posDiscount ? posDiscount.value : 0) || 0,
                tax: Number(posTax ? posTax.value : 0) || 0,
            });
            persistParkedTickets(list);
            posCart = [];
            renderPosCart();
            if (posBarcodeInput) posBarcodeInput.value = '';
            renderParkedTickets();
        };
        if (posParkBtn) posParkBtn.addEventListener('click', parkCurrentTicket);
        if (posParkedList) posParkedList.addEventListener('click', (e) => {
            const resume = e.target.closest('[data-resume]');
            const drop = e.target.closest('[data-drop]');
            const list = loadParkedTickets();
            if (resume) {
                const idx = Number(resume.getAttribute('data-resume'));
                const ticket = list[idx];
                if (ticket) {
                    posCart = Array.isArray(ticket.cart) ? ticket.cart.map(item => normalizePosItem(item)) : [];
                    if (posCustomerName) posCustomerName.value = ticket.name || '';
                    if (posCustomerPhone) posCustomerPhone.value = ticket.phone || '';
                    if (posPaymentMethod) posPaymentMethod.value = ticket.method || 'cash';
                    if (posDiscount) posDiscount.value = ticket.discount || 0;
                    if (posTax) posTax.value = ticket.tax || 0;
                    renderPosCart();
                    renderTotals();
                    if (posBarcodeInput) posBarcodeInput.focus();
                }
            }
            if (drop) {
                const idx = Number(drop.getAttribute('data-drop'));
                if (!Number.isNaN(idx)) {
                    list.splice(idx, 1);
                    persistParkedTickets(list);
                    renderParkedTickets();
                }
            }
        });

        function openPosReceipt(order) {
            try {
                const receiptWindow = window.open('', 'pos-receipt');
                if (!receiptWindow) {
                    alert('Could not open print window. Please allow pop-ups for this site.');
                    return;
                }
                const itemsHtml = (order.items || []).map(item => `
                    <div class="item-row">
                        <span class="item-name">${item.name || 'Product #' + item.product_id}</span>
                        <span class="item-qty">${item.quantity}</span>
                        <span class="item-price">${formatCurrency((item.total ?? ((item.unit_price || item.price || 0) * (item.quantity || 1))))}</span>
                    </div>
                `).join('');
                const totalAmount = Number(order.total_amount || order.total || 0);
                const orderDate = new Date().toLocaleString('en-US', { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                
                receiptWindow.document.write(`
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Receipt - Order #${order.id}</title>
                        <style>
                            * {
                                margin: 0;
                                padding: 0;
                                box-sizing: border-box;
                            }
                            body {
                                font-family: "Courier New", monospace;
                                background: #f5f5f5;
                                padding: 20px;
                                color: #000;
                                line-height: 1.35;
                                -webkit-print-color-adjust: exact;
                                print-color-adjust: exact;
                            }
                            .receipt-container {
                                width: 80mm;
                                background: white;
                                margin: 0 auto;
                                padding: 22px 20px;
                                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                                position: relative;
                                overflow: hidden;
                            }
                            .receipt-watermark {
                                position: absolute;
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%);
                                width: 74mm;
                                max-width: 94%;
                                max-height: 72%;
                                height: auto;
                                object-fit: contain;
                                opacity: 0.13;
                                filter: grayscale(1) contrast(260%) brightness(0.2);
                                z-index: 1;
                                pointer-events: none;
                            }
                            .receipt-container > :not(.receipt-watermark) {
                                position: relative;
                                z-index: 2;
                            }
                            .receipt-header {
                                text-align: center;
                                border-bottom: 2.5px solid #000;
                                padding-bottom: 12px;
                                margin-bottom: 16px;
                            }
                            .receipt-title {
                                width: 58mm;
                                max-width: 96%;
                                height: auto;
                                object-fit: contain;
                                margin: 0 auto 8px;
                                display: block;
                                filter: grayscale(1) contrast(280%) brightness(0);
                                image-rendering: -webkit-optimize-contrast;
                            }
                            .receipt-header p {
                                font-size: 12px;
                                color: #000;
                                font-weight: 600;
                            }
                            .receipt-company {
                                font-size: 11px;
                                color: #000;
                                margin-top: 6px;
                                line-height: 1.45;
                            }
                            .receipt-info {
                                font-size: 12px;
                                margin-bottom: 15px;
                                border-bottom: 1.5px dotted #000;
                                padding-bottom: 11px;
                            }
                            .receipt-info div {
                                display: flex;
                                justify-content: space-between;
                                margin-bottom: 5px;
                            }
                            .receipt-info label {
                                font-weight: bold;
                            }
                            .receipt-salesperson {
                                background: #fff;
                                border: 1.5px solid #000;
                                padding: 10px;
                                border-radius: 4px;
                                margin-bottom: 15px;
                                font-size: 12px;
                                text-align: center;
                            }
                            .receipt-salesperson strong {
                                display: block;
                                margin-bottom: 3px;
                                font-size: 13px;
                            }
                            .receipt-items {
                                font-size: 12px;
                                margin-bottom: 15px;
                                border-bottom: 1.5px dotted #000;
                                padding-bottom: 11px;
                            }
                            .item-header {
                                display: flex;
                                justify-content: space-between;
                                border-bottom: 1.5px solid #000;
                                padding-bottom: 5px;
                                margin-bottom: 5px;
                                font-weight: bold;
                            }
                            .item-row {
                                display: flex;
                                justify-content: space-between;
                                margin-bottom: 6px;
                            }
                            .item-name {
                                flex: 1;
                                word-break: break-word;
                                padding-right: 6px;
                            }
                            .item-qty {
                                width: 34px;
                                text-align: center;
                                font-weight: 700;
                            }
                            .item-price {
                                width: 58px;
                                text-align: right;
                                font-weight: 700;
                            }
                            .receipt-totals {
                                font-size: 13px;
                                margin-bottom: 15px;
                                border-bottom: 2.5px solid #000;
                                padding-bottom: 10px;
                            }
                            .total-row {
                                display: flex;
                                justify-content: space-between;
                                margin-bottom: 6px;
                            }
                            .total-row.grand-total {
                                font-weight: bold;
                                font-size: 15px;
                                margin-top: 5px;
                            }
                            .receipt-footer {
                                text-align: center;
                                font-size: 11px;
                                color: #000;
                                font-weight: 600;
                                margin-bottom: 15px;
                            }
                            .receipt-divider {
                                border-top: 1.5px dashed #000;
                                margin: 10px 0;
                            }
                            @media print {
                                body {
                                    background: white;
                                    padding: 0;
                                }
                                .receipt-container {
                                    width: 100%;
                                    box-shadow: none;
                                    padding: 2mm 1.8mm;
                                }
                                .receipt-watermark {
                                    opacity: 0.16 !important;
                                    filter: grayscale(1) contrast(280%) brightness(0.18) !important;
                                }
                                .receipt-title {
                                    width: 60mm;
                                    max-width: 98%;
                                    filter: grayscale(1) contrast(320%) brightness(0) !important;
                                }
                                * {
                                    color: #000 !important;
                                    -webkit-print-color-adjust: exact;
                                    print-color-adjust: exact;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="receipt-container">
                            <img src="{{ asset('head.png') }}" alt="" class="receipt-watermark">
                            <!-- Header -->
                            <div class="receipt-header">
                                <img src="{{ asset('head.png') }}" alt="ARTSCI" class="receipt-title">
                                <p>Receipt</p>
                                <div class="receipt-company">
                                    Beside Anti-cultism Sars Road, PortHarcourt, Rivers State, Nigeria<br>
                                    Phone: 090160450776 · Email: support@artsci.com.ng<br>
                                    Instagram: @artsci_official
                                </div>
                                <p>Order #${order.id}</p>
                            </div>

                            <!-- Order Info -->
                            <div class="receipt-info">
                                <div>
                                    <label>Date:</label>
                                    <span>${orderDate}</span>
                                </div>
                                <div>
                                    <label>Order:</label>
                                    <span>#${order.id}</span>
                                </div>
                                <div>
                                    <label>Payment:</label>
                                    <span>${(order.payment_method || 'CASH').toUpperCase()}</span>
                                </div>
                            </div>

                            <!-- Salesperson Info -->
                            <div class="receipt-salesperson">
                                <strong>Sold By:</strong>
                                {{ auth()->user()->name ?? 'POS user' }}
                            </div>

                            <!-- Items -->
                            <div class="receipt-items">
                                <div class="item-header">
                                    <span class="item-name">Item</span>
                                    <span class="item-qty">Qty</span>
                                    <span class="item-price">Total</span>
                                </div>
                                ${itemsHtml}
                            </div>

                            <!-- Totals -->
                            <div class="receipt-totals">
                                <div class="total-row grand-total">
                                    <span>TOTAL:</span>
                                    <span>₦${totalAmount.toLocaleString()}</span>
                                </div>
                            </div>

                            <div class="receipt-divider"></div>

                            <!-- Footer -->
                            <div class="receipt-footer">
                                <p>Thank you for your purchase!</p>
                                <p>${new Date().toLocaleString()}</p>
                            </div>
                        </div>
                        <script>
                            window.onload = function(){ 
                                setTimeout(() => window.print(), 800); 
                            };
                        <\/script>
                    </body>
                    </html>
                `);
                receiptWindow.document.close();
            } catch (e) {
                console.error('Could not open receipt', e);
            }
        }

        renderPosCart();
        renderSavedCustomers();
        renderParkedTickets();
        loadMenuCacheFromStorage();
        if (posBarcodeInput) posBarcodeInput.focus();
        prefetchMenuCache().catch(() => {});
        loadPosProducts();
        ordersPoller = createPoller(loadPosOrders, 5000, {
            onError: (err) => console.warn('Orders refresh failed', err),
        });
        ordersPoller.start();

        const showPosToast = (message, duration = 4000) => {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                left: 20px;
                background: #0A1428;
                color: white;
                padding: 12px 16px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 100;
                font-size: 14px;
                font-weight: 600;
                animation: slideInUp 0.3s ease;
            `;
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.animation = 'slideOutDown 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        };

        if (!document.querySelector('style[data-toast-animations]')) {
            const style = document.createElement('style');
            style.setAttribute('data-toast-animations', 'true');
            style.textContent = `
                @keyframes slideInUp {
                    from { transform: translateY(100px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
                @keyframes slideOutDown {
                    from { transform: translateY(0); opacity: 1; }
                    to { transform: translateY(100px); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }

        window.addEventListener('order:eta-assigned', (event) => {
            const data = event.detail;
            if (!data) return;
            const order = posOrders.find(o => o.id === data.id);
            if (order) {
                const eta = data.kitchen_eta_minutes ? `${data.kitchen_eta_minutes}m` : 'ETA set';
                showPosToast(`Order ${data.code}: ${eta}`);
            }
        });
    </script>
</body>
</html>
