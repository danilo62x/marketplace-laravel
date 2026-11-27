import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const MK = window.MK || {};

function discountPercent(price, priceOld) {
  if (!priceOld || priceOld <= price) return 0;
  return Math.round(((priceOld - price) / priceOld) * 100);
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: mk-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('mk-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('mk-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: mk-auth (demo vendedor@market.com/demo123) ────────────
const DEMO_CREDENTIALS = { email: 'vendedor@market.com', password: 'demo123' };
Alpine.store('auth', {
  user: load('mk-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (MK.user && !this.user) {
      this.user = MK.user;
    }
    Alpine.effect(() => {
      this.user;
      save('mk-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
  get demoCredentials() {
    return DEMO_CREDENTIALS;
  },
});

// ─── Cart store — key: mk-cart (multi-store, grouped by store) ───────────────
Alpine.store('cart', {
  items: load('mk-cart', { items: [] }).items ?? [],

  init() {
    Alpine.effect(() => {
      this.items.map((i) => i.qty);
      save('mk-cart', { items: this.items });
    });
  },

  addItem(item, qty = 1) {
    const existing = this.items.find((i) => i.productId === item.productId);
    if (existing) {
      existing.qty = Math.min(existing.stock, existing.qty + qty);
    } else {
      this.items.push({ ...item, id: item.productId, qty: Math.min(item.stock, qty) });
    }
  },
  removeItem(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(id, qty) {
    const item = this.items.find((i) => i.id === id);
    if (item) item.qty = Math.max(1, Math.min(item.stock, qty));
  },
  increment(id) {
    const item = this.items.find((i) => i.id === id);
    if (item) this.setQty(id, item.qty + 1);
  },
  decrement(id) {
    const item = this.items.find((i) => i.id === id);
    if (item) this.setQty(id, item.qty - 1);
  },
  clear() {
    this.items = [];
  },
  clearStore(storeId) {
    this.items = this.items.filter((i) => i.storeId !== storeId);
  },
  get count() {
    return this.items.reduce((sum, i) => sum + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((sum, i) => sum + i.price * i.qty, 0);
  },
  /** Items grouped by store with a subtotal + count per store. */
  get groups() {
    const map = new Map();
    for (const item of this.items) {
      const group =
        map.get(item.storeId) ??
        { storeId: item.storeId, storeName: item.storeName, items: [], subtotal: 0, count: 0 };
      group.items.push(item);
      group.subtotal += item.price * item.qty;
      group.count += item.qty;
      map.set(item.storeId, group);
    }
    return [...map.values()];
  },
  get storeCount() {
    return new Set(this.items.map((i) => i.storeId)).size;
  },
});

// ─── Shop store — key: mk-shop (stores/products/orders/reviews/payouts) ──────
// Mirrors marketplace/react stores/shop.ts with the same mutation logic.
let seq = 5000;
const nextId = () => ++seq;
const ORDER_FLOW = ['pago', 'enviado', 'entregue'];

function slugify(s) {
  return (s || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

const savedShop = load('mk-shop', {});
Alpine.store('shop', {
  stores: savedShop.stores ?? (MK.stores || []),
  categories: savedShop.categories ?? (MK.categories || []),
  products: savedShop.products ?? (MK.products || []),
  orders: savedShop.orders ?? (MK.orders || []),
  reviews: savedShop.reviews ?? (MK.reviews || []),
  payouts: savedShop.payouts ?? (MK.payouts || []),

  init() {
    Alpine.effect(() => {
      this.products.length;
      this.orders.length;
      this.reviews.length;
      this.stores.length;
      // touch nested mutable props so persistence runs on change
      this.orders.map((o) => o.status);
      this.stores.map((s) => s.status + ':' + s.commission);
      this.reviews.map((r) => r.reply);
      save('mk-shop', {
        stores: this.stores,
        categories: this.categories,
        products: this.products,
        orders: this.orders,
        reviews: this.reviews,
        payouts: this.payouts,
      });
    });
  },

  // ── Products (seller) ──
  addProduct(p) {
    const id = nextId();
    const product = {
      ...p,
      id,
      slug: `${slugify(p.name)}-${id}`,
      rating: 0,
      reviewsCount: 0,
      sales: 0,
    };
    this.products.unshift(product);
    return product;
  },
  updateProduct(id, patch) {
    const p = this.products.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },
  removeProduct(id) {
    const i = this.products.findIndex((p) => p.id === id);
    if (i !== -1) this.products.splice(i, 1);
  },

  // ── Orders ──
  advanceOrderStatus(id) {
    const o = this.orders.find((x) => x.id === id);
    if (!o) return;
    const idx = ORDER_FLOW.indexOf(o.status);
    o.status = ORDER_FLOW[Math.min(idx + 1, ORDER_FLOW.length - 1)];
  },

  // ── Sellers (admin) ──
  approveSeller(storeId) {
    const s = this.stores.find((x) => x.id === storeId);
    if (s) s.status = 'ativo';
  },
  suspendSeller(storeId) {
    const s = this.stores.find((x) => x.id === storeId);
    if (s) s.status = 'suspenso';
  },
  setCommission(storeId, commission) {
    const s = this.stores.find((x) => x.id === storeId);
    if (s) s.commission = commission;
  },

  // ── Reviews ──
  replyReview(reviewId, reply) {
    const r = this.reviews.find((x) => x.id === reviewId);
    if (r) r.reply = reply;
  },

  // ── Lookups ──
  storeName(id) {
    return this.stores.find((s) => s.id === id)?.name ?? '—';
  },
  storeById(id) {
    return this.stores.find((s) => s.id === id) ?? null;
  },
  categoryName(id) {
    return this.categories.find((c) => c.id === id)?.name ?? '—';
  },
});

// ─── Shared helpers — ported from query.ts + format.ts ───────────────────────
function searchProducts(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  const shop = Alpine.store('shop');
  return list.filter(
    (p) =>
      p.name.toLowerCase().includes(q) ||
      (p.description || '').toLowerCase().includes(q) ||
      shop.storeName(p.storeId).toLowerCase().includes(q)
  );
}

function filterProducts(list, f) {
  let out = list;
  if (f.query) out = searchProducts(out, f.query);
  if (f.categoryId) out = out.filter((p) => p.categoryId === f.categoryId);
  if (f.storeId) out = out.filter((p) => p.storeId === f.storeId);
  if (f.minPrice != null) out = out.filter((p) => p.price >= f.minPrice);
  if (f.maxPrice != null) out = out.filter((p) => p.price <= f.maxPrice);
  if (f.minRating != null) out = out.filter((p) => p.rating >= f.minRating);
  return out;
}

function sortProducts(list, sort) {
  const out = [...list];
  switch (sort) {
    case 'price-asc':
      return out.sort((a, b) => a.price - b.price);
    case 'price-desc':
      return out.sort((a, b) => b.price - a.price);
    case 'rating':
      return out.sort((a, b) => b.rating - a.rating);
    case 'sales':
      return out.sort((a, b) => b.sales - a.sales);
    case 'newest':
      return out.sort((a, b) => Number(b.isNew) - Number(a.isNew) || b.id - a.id);
    default:
      return out;
  }
}

function paginate(list, page, pageSize) {
  const start = (page - 1) * pageSize;
  return list.slice(start, start + pageSize);
}

function filterOrders(list, f) {
  let out = list;
  if (f.query) {
    const q = f.query.trim().toLowerCase();
    out = out.filter((o) => o.id.toLowerCase().includes(q) || o.buyer.toLowerCase().includes(q));
  }
  if (f.status) out = out.filter((o) => o.status === f.status);
  if (f.from) out = out.filter((o) => o.date >= f.from);
  if (f.to) out = out.filter((o) => o.date <= f.to);
  return out;
}

function computeMetrics(orders, payouts) {
  return {
    sales: orders.reduce((s, o) => s + o.total, 0),
    commission: orders.reduce((s, o) => s + o.commission, 0),
    orders: orders.length,
    toPayout: payouts.filter((p) => p.status === 'pendente').reduce((s, p) => s + p.amount, 0),
  };
}

function topStores(orders, limit = 5) {
  const map = new Map();
  for (const o of orders) {
    for (const it of o.items) {
      const cur = map.get(it.storeId) ?? { revenue: 0, units: 0 };
      cur.revenue += it.price * it.qty;
      cur.units += it.qty;
      map.set(it.storeId, cur);
    }
  }
  const shop = Alpine.store('shop');
  return [...map.entries()]
    .map(([storeId, v]) => ({ store: shop.storeById(storeId), revenue: v.revenue, units: v.units }))
    .filter((r) => r.store)
    .sort((a, b) => b.revenue - a.revenue)
    .slice(0, limit);
}

function topProducts(orders, limit = 5) {
  const map = new Map();
  for (const o of orders) {
    for (const it of o.items) {
      const cur = map.get(it.productId) ?? { productId: it.productId, name: it.name, revenue: 0, units: 0 };
      cur.revenue += it.price * it.qty;
      cur.units += it.qty;
      map.set(it.productId, cur);
    }
  }
  return [...map.values()].sort((a, b) => b.revenue - a.revenue).slice(0, limit);
}

function payoutsBySeller(payouts) {
  return [...payouts].sort((a, b) => b.amount - a.amount);
}

function storeBySlug(slug) {
  return (Alpine.store('shop').stores || []).find((s) => s.slug === slug) || null;
}

function productsByStore(list, storeId) {
  return list.filter((p) => p.storeId === storeId);
}

window.mkHelpers = {
  filterProducts,
  sortProducts,
  paginate,
  filterOrders,
  computeMetrics,
  topStores,
  topProducts,
  payoutsBySeller,
  storeBySlug,
  productsByStore,
  discountPercent,
  productImage: (slug, i = 0) => {
    const ids = ['1523275335684-37898b6baf30','1491553895911-0055eca6402d','1542291026-7eec264c27ff','1585386959984-a4155224a1ad','1560769629-975ec94e6a86','1608231387042-66d1773070a5','1441986300917-64674bd600d8','1526170375885-4d8ecf77b99f','1572635196237-14b3f281503f','1503341504253-dff4815485f1','1504204267155-aaad8e81290d'];
    const s = `${slug}-${i}`; let h = 0; for (let k = 0; k < s.length; k++) h = (h * 31 + s.charCodeAt(k)) >>> 0;
    return `https://images.unsplash.com/photo-${ids[h % ids.length]}?w=800&h=800&fit=crop&q=70&auto=format`;
  },
  salesSeries: () => MK.salesSeries || { categories: [], sales: [], commission: [], orders: [] },
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
