const carSelect = document.getElementById('carSelect');
const pickupDate = document.getElementById('pickupDate');
const returnDate = document.getElementById('returnDate');
const daysSpan = document.getElementById('days');
const totalPriceSpan = document.getElementById('totalPrice');
const extrasPriceSpan = document.getElementById('extrasPrice');
const pricePerDaySpan = document.getElementById('pricePerDay');
const carName = document.getElementById('carName');
const extras = document.querySelectorAll('.extra');
 
window.addEventListener('DOMContentLoaded', () => {
  const savedCarName = localStorage.getItem('selectedCarName');
  const savedCarPrice = localStorage.getItem('selectedCarPrice');

  if (savedCarName && savedCarPrice) {
     
    carName.textContent = savedCarName;
    pricePerDaySpan.textContent = savedCarPrice;

     
    for (let option of carSelect.options) {
      if (option.text.trim() === savedCarName.trim()) {
        option.selected = true;
        break;
      }
    }
  }

  calculate();
});

 
function calculate() {
  const pricePerDay = parseInt(carSelect.value) || 0;
  const start = new Date(pickupDate.value);
  const end = new Date(returnDate.value);

  pricePerDaySpan.textContent = pricePerDay;
  carName.textContent =
    carSelect.options[carSelect.selectedIndex]?.text || 'Choose a car';

  let days = 0;
  if (pickupDate.value && returnDate.value && end > start) {
    days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
  }

  let extrasTotal = 0;
  extras.forEach(extra => {
    if (extra.checked) {
      extrasTotal += parseInt(extra.value) * days;
    }
  });

  daysSpan.textContent = days;
  extrasPriceSpan.textContent = extrasTotal;
  totalPriceSpan.textContent = (days * pricePerDay) + extrasTotal;
}

[carSelect, pickupDate, returnDate].forEach(el => {
  el.addEventListener('change', calculate);
});

extras.forEach(extra => {
  extra.addEventListener('change', calculate);
});


document.getElementById('rentForm').addEventListener('submit', e => {
  e.preventDefault();
  document.getElementById('successMsg').textContent =
    "✅ Reservation sent successfully! We will contact you soon.";
});
