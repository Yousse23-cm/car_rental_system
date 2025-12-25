document.getElementById("rentForm").addEventListener("submit", function(e){
    e.preventDefault();
    alert("Your car has been reserved successfully!");
});

const brand = document.getElementById("brandFilter");
const type = document.getElementById("typeFilter");
const price = document.getElementById("priceFilter");
const cars = document.querySelectorAll(".car-card");

function filterCars(){
  cars.forEach(car=>{
    const carBrand = car.dataset.brand;
    const carType = car.dataset.type;
    const carPrice = parseInt(car.dataset.price);

    let priceMatch =
      price.value === "all" ||
      (price.value === "low" && carPrice < 100) ||
      (price.value === "mid" && carPrice >=100 && carPrice <=150) ||
      (price.value === "high" && carPrice >150);

    if(
      (brand.value === "all" || brand.value === carBrand) &&
      (type.value === "all" || type.value === carType) &&
      priceMatch
    ){
      car.style.display = "block";
    } else {
      car.style.display = "none";
    }
  });
}

brand.onchange = type.onchange = price.onchange = filterCars;

