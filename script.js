const filterButtons = [...document.querySelectorAll(".filter-chip")];
const destinationCards = [...document.querySelectorAll(".destination-card")];
const searchInput = document.querySelector("#destination-search");
const emptyState = document.querySelector("#empty-state");
const resultsStatus = document.querySelector("#results-status");

let activeFilter = "semua";

function updateDestinations() {
  const query = searchInput.value.trim().toLocaleLowerCase("id");
  let visibleCount = 0;

  for (const card of destinationCards) {
    const matchesCategory = activeFilter === "semua" || card.dataset.category === activeFilter;
    const searchableText = `${card.dataset.search} ${card.textContent}`.toLocaleLowerCase("id");
    const matchesSearch = !query || searchableText.includes(query);
    const isVisible = matchesCategory && matchesSearch;

    card.hidden = !isVisible;
    if (isVisible) visibleCount += 1;
  }

  emptyState.hidden = visibleCount > 0;
  resultsStatus.textContent = query || activeFilter !== "semua"
    ? `${visibleCount} destinasi ditemukan`
    : "";
}

for (const button of filterButtons) {
  button.addEventListener("click", () => {
    activeFilter = button.dataset.filter;
    for (const filterButton of filterButtons) {
      const isActive = filterButton === button;
      filterButton.classList.toggle("is-active", isActive);
      filterButton.setAttribute("aria-pressed", String(isActive));
    }
    updateDestinations();
  });
}

searchInput.addEventListener("input", updateDestinations);

const menuToggle = document.querySelector(".menu-toggle");
const siteNav = document.querySelector("#site-nav");

menuToggle.addEventListener("click", () => {
  const isExpanded = menuToggle.getAttribute("aria-expanded") === "true";
  menuToggle.setAttribute("aria-expanded", String(!isExpanded));
  menuToggle.querySelector(".visually-hidden").textContent = isExpanded
    ? "Buka navigasi"
    : "Tutup navigasi";
  siteNav.classList.toggle("is-open", !isExpanded);
});

siteNav.addEventListener("click", (event) => {
  if (event.target.closest("a")) {
    menuToggle.setAttribute("aria-expanded", "false");
    menuToggle.querySelector(".visually-hidden").textContent = "Buka navigasi";
    siteNav.classList.remove("is-open");
  }
});
