function filterCars() {
    const searchValue = document
        .getElementById("searchInput")
        .value
        .toLowerCase();

    const cars = document.querySelectorAll(".car-card");

    cars.forEach(car => {
        const brand = car.getAttribute("data-brand").toLowerCase();
        const title = car.querySelector("h3").innerText.toLowerCase();

        if (
            brand.includes(searchValue) ||
            title.includes(searchValue)
        ) {
            car.style.display = "flex";
        } else {
            car.style.display = "none";
        }
    });
}
