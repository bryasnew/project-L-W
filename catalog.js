// Replace or extend this sample array with products from your database/API.
// date is used for Newest/Oldest sorting. image can be a local path or URL.
const products = [
  { id: 1, brand: "Khadlaj", name: "Island Dreams Extrait de Parfum 100 ml", price: 430000, date: "2026-10-15", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume" },
  { id: 2, brand: "Khadlaj", name: "Island Extrait de Parfum 100 ml", price: 430000, date: "2026-10-10", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume" },
  { id: 3, brand: "Khadlaj", name: "Aura Crisp Flower EDP 100 ml", price: 300000, date: "2026-10-08", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume" },
  { id: 4, brand: "Women'secret", name: "Intimate EDP 100 ml Free Miniature 1 ml + vial 2 pcs", price: 850000, date: "2026-10-04", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume+Set" },
  { id: 5, brand: "Marjaj", name: "Red Force 100 ml", price: 420000, date: "2026-09-28", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume" },
  { id: 6, brand: "Yves Saint Laurent", name: "MYSLF Gift Set EDP 100 ml + 10 ml", price: 2450000, date: "2026-09-20", image: "https://placehold.co/500x500/f7f7f7/999999?text=Gift+Set" },
  { id: 7, brand: "Mauboussin", name: "Star Cherie EDP 90 ml + Free 20 ml Miniature", price: 2250000, date: "2026-09-12", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume+Set" },
  { id: 8, brand: "Giorgio Armani", name: "Stronger With You Powerfully EDP 100 ml", price: 1970000, date: "2026-09-01", image: "https://placehold.co/500x500/f7f7f7/999999?text=Perfume" }
];
// search.
const searchInput = document.getElementById("searchInput");
const brandFilter = document.getElementById("brandFilter");
const sortFilter = document.getElementById("sortFilter");
const applyButton = document.getElementById("applyFilters");
const productGrid = document.getElementById("productGrid");
const resultCount = document.getElementById("resultCount");
const emptyState = document.getElementById("emptyState");

const formatPrice = (price) => new Intl.NumberFormat("id-ID", {
  style: "currency", currency: "IDR", maximumFractionDigits: 0
}).format(price).replace("IDR", "Rp").trim();

// Populate brand dropdown from product data.
[...new Set(products.map(product => product.brand))]
  .sort((a, b) => a.localeCompare(b))
  .forEach(brand => {
    const option = document.createElement("option");
    option.value = brand;
    option.textContent = brand;
    brandFilter.appendChild(option);
  });

function getFilteredProducts() {
  const query = searchInput.value.trim().toLowerCase();
  const brand = brandFilter.value;
  const sort = sortFilter.value;

  const filtered = products.filter(product => {
    const matchesSearch = `${product.brand} ${product.name}`.toLowerCase().includes(query);
    const matchesBrand = !brand || product.brand === brand;
    return matchesSearch && matchesBrand;
  });

  filtered.sort((a, b) => {
    if (sort === "high") return b.price - a.price;
    if (sort === "low") return a.price - b.price;
    if (sort === "oldest") return new Date(a.date) - new Date(b.date);
    return new Date(b.date) - new Date(a.date); // newest
  });
  return filtered;
}

function renderProducts() {
  const visibleProducts = getFilteredProducts();
  productGrid.innerHTML = "";

  visibleProducts.forEach(product => {
    const card = document.createElement("a");
    card.className = "product-card";
    card.href = `Product Detail.html?id=${encodeURIComponent(product.id)}`;
    card.setAttribute("aria-label", `${product.brand}: ${product.name}, ${formatPrice(product.price)}`);

    const imageWrap = document.createElement("div");
    imageWrap.className = "product-image-wrap";
    const image = document.createElement("img");
    image.className = "product-image";
    image.src = product.image;
    image.alt = product.name;
    image.loading = "lazy";
    imageWrap.appendChild(image);

    const brand = document.createElement("p");
    brand.className = "product-brand";
    brand.textContent = product.brand;

    const name = document.createElement("p");
    name.className = "product-name";
    name.textContent = product.name;

    const price = document.createElement("p");
    price.className = "product-price";
    price.textContent = formatPrice(product.price);

    card.append(imageWrap, brand, name, price);
    productGrid.appendChild(card);
  });

  resultCount.textContent = `Results: ${visibleProducts.length} product${visibleProducts.length === 1 ? "" : "s"}`;
  emptyState.hidden = visibleProducts.length !== 0;
}

// Apply button, plus live search/filter interactions.
applyButton.addEventListener("click", renderProducts);
searchInput.addEventListener("input", renderProducts);
brandFilter.addEventListener("change", renderProducts);
sortFilter.addEventListener("change", renderProducts);

renderProducts();
