document.addEventListener('DOMContentLoaded', () => {
  const grid = document.getElementById('productsGrid');
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const categoryButtons = document.querySelectorAll('.category-btn');

  if (!grid || !searchInput || !categoryFilter) return;

  const whatsapp = grid.dataset.whatsapp || '923024315152';
  let debounceTimer = null;

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
  }

  function formatPrice(value) {
    const num = Number(value) || 0;
    return num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function renderProducts(products) {
    if (!products.length) {
      grid.innerHTML = `
        <div class="col-12">
          <div class="alert alert-secondary text-center py-5 mb-0">
            <i class="bi bi-search display-5 d-block mb-2 text-muted"></i>
            <h5 class="fw-bold">No matching products found</h5>
            <p class="text-muted mb-0">Try a different keyword or select another category.</p>
          </div>
        </div>`;
      return;
    }

    grid.innerHTML = products.map((p) => {
      const name = escapeHtml(p.product_name);
      const cat = escapeHtml(p.category_name);
      const desc = escapeHtml(p.description);
      const price = formatPrice(p.price);
      const msg = encodeURIComponent(`Hello Shafi Plywood & Hardware, I am interested in: ${p.product_name} (Rs. ${price}).`);

      return `
        <div class="col-sm-6 col-lg-4 col-xl-3">
          <div class="card h-100 border-0 shadow-sm">
            <div class="bg-white border-bottom d-flex align-items-center justify-content-center p-2" style="height: 220px;">
              <img src="/api/image.php?id=${Number(p.id)}"
                   class="mw-100 mh-100 object-fit-contain"
                   alt="${name}"
                   loading="lazy">
            </div>
            <div class="card-body d-flex flex-column">
              <div class="mb-2">
                <span class="badge bg-warning text-dark">${cat}</span>
              </div>
              <h5 class="card-title fw-bold mb-1">${name}</h5>
              <p class="fw-bold text-dark fs-5 mb-2">Rs. ${price}</p>
              <p class="card-text text-muted small flex-grow-1">${desc}</p>
              <a href="https://wa.me/${whatsapp}?text=${msg}"
                 target="_blank" rel="noopener noreferrer"
                 class="btn btn-success btn-sm w-100 fw-semibold mt-2">
                <i class="bi bi-whatsapp me-1"></i>Contact for Purchasing
              </a>
            </div>
          </div>
        </div>`;
    }).join('');
  }

  async function fetchProducts() {
    const params = new URLSearchParams();
    if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
    if (categoryFilter.value) params.set('category', categoryFilter.value);

    try {
      const res = await fetch(`/actions/get-products.php?${params.toString()}`);
      if (!res.ok) throw new Error('Network error');
      const data = await res.json();
      renderProducts(data.products || []);
    } catch (err) {
      grid.innerHTML = `<div class="col-12"><div class="alert alert-danger mb-0">Failed to load products. Please refresh the page.</div></div>`;
    }
  }

  function syncCategoryButtons(selectedId) {
    categoryButtons.forEach((btn) => {
      const active = btn.dataset.category === selectedId;
      btn.classList.toggle('btn-dark', active);
      btn.classList.toggle('btn-outline-dark', !active);
      btn.classList.toggle('active', active);
    });
  }

  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchProducts, 250);
  });

  categoryFilter.addEventListener('change', () => {
    syncCategoryButtons(categoryFilter.value);
    fetchProducts();
  });

  categoryButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.category;
      categoryFilter.value = cat;
      syncCategoryButtons(cat);
      fetchProducts();
      document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
    });
  });
});
